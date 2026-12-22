<div>
    @include('livewire.partials.tool-uploader', [
        'model' => 'file',
        'accept' => '.js,.css',
        'label' => 'Drop a JS or CSS file to minify',
        'formats' => ['JS', 'CSS'],
        'helperText' => 'Removes whitespace and comments safely for faster production load times.',
        'buttonText' => 'Upload and Minify',
        'successHeading' => 'File minified successfully!',
        'downloadLabel' => 'Download Minified File',
        'downloadUrl' => $downloadUrl,
        'customError' => $error,
    ])
</div>