<div>
    @include('livewire.partials.tool-uploader', [
        'model' => 'image',
        'accept' => 'image/*',
        'label' => 'Drop an image to optimize',
        'formats' => ['JPG', 'PNG', 'WebP', 'GIF', 'BMP', 'TIFF', 'SVG'],
        'helperText' => 'Images are compressed for crisp web delivery with zero visible quality loss.',
        'buttonText' => 'Upload and Optimize',
        'successHeading' => 'Image processed successfully!',
        'downloadLabel' => 'Download Optimized Image',
        'downloadUrl' => $downloadUrl,
    ])
</div>