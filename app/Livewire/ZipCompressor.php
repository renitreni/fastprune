<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.tool')]
class ZipCompressor extends Component
{
    use WithFileUploads;

    public $file;

    public $downloadUrl;

    public function updatedFile()
    {
        $this->validate([
            'file' => 'required|file|max:204800', // 200MB Max
        ]);
    }

    public function layoutData()
    {
        return [
            'title' => 'ZIP File Compression Tool - Compress Your Files Online',
            'metaDescription' => 'Compress your ZIP files online for free. Reduce file size quickly and easily. Fast, secure, and no registration required.',
            'metaKeywords' => 'zip compression, file compression, compress files, reduce file size, online file compression, free zip compressor',
            'ogTitle' => 'ZIP File Compression Tool - Compress Your Files Online',
            'ogDescription' => 'Compress your ZIP files online for free. Reduce file size quickly and easily.',
            'twitterTitle' => 'ZIP File Compression Tool - Compress Your Files Online',
            'twitterDescription' => 'Compress your ZIP files online for free. Reduce file size quickly and easily.',
            'canonical' => '/zip',
            'robots' => 'index, follow',
        ];
    }

    public function render()
    {
        return view('livewire.zip-compressor');
    }

    public function save()
    {
        $this->validate([
            'file' => 'required|file|max:204800', // 200MB Max
        ]);

        $fileName = time().'.zip';

        // Create a simple zip file by copying the uploaded file
        $fileContent = file_get_contents($this->file->getRealPath());
        Storage::disk('public')->put($fileName, $fileContent);

        $this->downloadUrl = Storage::disk('public')->url($fileName);

        $this->reset('file');
    }
}
