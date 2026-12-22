<div>
    @include('livewire.partials.tool-uploader', [
        'model' => 'file',
        'label' => 'Drop a file to pack as ZIP',
        'formats' => ['ZIP', 'Any file format'],
        'helperText' => 'Package documents, images, or project assets into a portable ZIP archive.',
        'buttonText' => 'Upload and Compress',
        'successHeading' => 'File compressed successfully!',
        'downloadLabel' => 'Download Compressed File',
        'downloadUrl' => $downloadUrl,
    ])
</div>