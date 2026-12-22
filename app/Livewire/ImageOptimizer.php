<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.tool')]
class ImageOptimizer extends Component
{
    use WithFileUploads;

    /**
     * Images waiting to be optimized. Accepts several files at once.
     *
     * @var array<int, \Livewire\Features\SupportFileUploads\TemporaryUploadedFile>
     */
    public $images = [];

    /**
     * One entry per optimized image, with the before/after URLs and sizes.
     *
     * @var array<int, array<string, mixed>>
     */
    public $results = [];

    public $downloadUrl;

    public function updatedImages()
    {
        $this->validate($this->rules(), $this->messages());
    }

    public function layoutData()
    {
        return [
            'title' => 'Image Compression Tool - Optimize Your Images Online',
            'metaDescription' => 'Compress your images online for free. Reduce image file size by up to 80% without losing quality. Fast, secure, and no registration required.',
            'metaKeywords' => 'image compression, image optimizer, compress images, reduce image size, online image compression, free image compressor',
            'ogTitle' => 'Image Compression Tool - Optimize Your Images Online',
            'ogDescription' => 'Compress your images online for free. Reduce image file size by up to 80% without losing quality.',
            'twitterTitle' => 'Image Compression Tool - Optimize Your Images Online',
            'twitterDescription' => 'Compress your images online for free. Reduce image file size by up to 80% without losing quality.',
            'canonical' => '/image',
            'robots' => 'index, follow',
        ];
    }

    public function render()
    {
        return view('livewire.image-optimizer');
    }

    public function save()
    {
        $this->validate($this->rules(), $this->messages());

        $this->results = [];
        $failed = [];

        foreach ($this->images as $image) {
            try {
                $this->results[] = $this->optimizeOne($image);
            } catch (\Throwable $e) {
                Log::error('Image optimization failed: '.$e->getMessage());
                $failed[] = $image->getClientOriginalName();
            }
        }

        $this->downloadUrl = $this->results[0]['afterUrl'] ?? null;

        if ($failed !== []) {
            $this->addError('images', "Couldn't process ".implode(', ', $failed).'. Try another image or a smaller file.');
        }

        $this->reset('images');
    }

    /**
     * Validate every image in the batch, not just the first one.
     */
    private function rules(): array
    {
        return [
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['required', 'image', 'max:204800'],
        ];
    }

    private function messages(): array
    {
        return [
            'images.required' => 'Choose one or more images to optimize.',
            'images.*.image' => 'Every file needs to be an image: JPG, PNG, WebP, GIF, BMP, TIFF, or SVG.',
            'images.*.max' => 'Each image can be up to 200MB.',
        ];
    }

    /**
     * Optimize one image and keep both versions for the before/after preview.
     */
    private function optimizeOne($image): array
    {
        $originalSize = (int) $image->getSize();
        $originalName = $image->getClientOriginalName();
        $filePath = $image->getRealPath();

        // Imagick first when it is available; GD keeps the local flow working.
        $manager = extension_loaded('imagick') ? ImageManager::imagick() : ImageManager::gd();
        $picture = $manager->read($filePath);

        $targetSize = $originalSize * 0.8;
        $quality = 90;
        $encoded = $picture->encodeByExtension('jpg', $quality);

        while (strlen($encoded) > $targetSize && $quality > 10) {
            $quality -= 5;
            $encoded = $picture->encodeByExtension('jpg', $quality);
        }

        // Keep the original beside the result so the page can show the before frame.
        $extension = strtolower($image->getClientOriginalExtension()) ?: 'img';
        $beforePath = $image->storeAs('originals', (string) Str::uuid().'.'.$extension, 'public');
        $beforeUrl = Storage::disk('public')->url($beforePath);

        $afterSize = strlen($encoded);

        // Flat graphics or already-tiny PNGs can re-encode larger than the original.
        // In that case the original is the best result: show and download that instead.
        if ($afterSize >= $originalSize) {
            $afterUrl = $beforeUrl;
            $afterSize = $originalSize;
            $improved = false;
        } else {
            $this->cleanupStorage();
            $fileName = (string) Str::uuid().'.jpg';
            Storage::disk('public')->put($fileName, $encoded);
            $afterUrl = Storage::disk('public')->url($fileName);
            $improved = true;
        }

        $savedPercent = $improved
            ? (int) round((1 - $afterSize / $originalSize) * 100)
            : 0;

        return [
            'name' => $originalName,
            'downloadName' => $improved ? pathinfo($originalName, PATHINFO_FILENAME).'.jpg' : $originalName,
            'beforeUrl' => $beforeUrl,
            'afterUrl' => $afterUrl,
            'beforeSize' => $this->formatBytes($originalSize),
            'afterSize' => $this->formatBytes($afterSize),
            'savedPct' => $savedPercent,
            'improved' => $improved,
        ];
    }

    /**
     * Clean up storage to keep it under 1GB
     */
    private function cleanupStorage()
    {
        $disk = Storage::disk('public');
        $maxSizeBytes = 1024 * 1024 * 1024; // 1GB in bytes

        $files = collect($disk->allFiles())
            ->filter(function ($file) {
                return in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'tiff', 'svg']);
            })
            ->map(function ($file) use ($disk) {
                return [
                    'path' => $file,
                    'size' => $disk->size($file),
                    'timestamp' => $disk->lastModified($file),
                ];
            })
            ->sortBy('timestamp');

        $totalSize = $files->sum('size');

        if ($totalSize < $maxSizeBytes) {
            return;
        }

        $sizeToRemove = $totalSize - $maxSizeBytes;
        $removedSize = 0;

        foreach ($files as $file) {
            if ($removedSize >= $sizeToRemove) {
                break;
            }

            try {
                $disk->delete($file['path']);
                $removedSize += $file['size'];
                Log::info("Deleted old file: {$file['path']} ({$this->formatBytes($file['size'])})");
            } catch (\Exception $e) {
                Log::error("Failed to delete file: {$file['path']} - ".$e->getMessage());
            }
        }

        Log::info("Storage cleanup completed. Removed {$this->formatBytes($removedSize)} of data.");
    }

    /**
     * Format bytes into human readable format
     */
    private function formatBytes($bytes, $precision = 1)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes >= 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision).' '.$units[$i];
    }
}
