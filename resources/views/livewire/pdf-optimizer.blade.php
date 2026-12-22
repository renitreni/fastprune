<div>
    @include('livewire.partials.tool-uploader', [
        'model' => 'file',
        'accept' => 'application/pdf',
        'label' => 'Drop a PDF to optimize',
        'formats' => ['PDF'],
        'helperText' => 'Vector text stays crisp while embedded media and bloat are pruned.',
        'buttonText' => 'Upload and Optimize',
        'successHeading' => 'PDF optimized successfully!',
        'downloadLabel' => 'Download Optimized PDF',
        'downloadUrl' => $downloadUrl,
    ])
</div>