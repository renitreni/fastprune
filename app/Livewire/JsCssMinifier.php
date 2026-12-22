<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use MatthiasMullie\Minify;

#[Layout('components.layouts.tool')]
class JsCssMinifier extends Component
{
    use WithFileUploads;

    public $file;

    public $downloadUrl;

    public $error;

    public function updatedFile()
    {
        $this->error = null;

        $this->validate([
            'file' => 'required|file|mimes:js,css|max:204800', // 200MB Max
        ]);
    }

    public function layoutData()
    {
        return [
            'title' => 'JS/CSS Minifier Tool - Minify Your Code Online',
            'metaDescription' => 'Minify your JavaScript and CSS files online for free. Reduce file size and improve website performance. Fast, secure, and no registration required.',
            'metaKeywords' => 'js minifier, css minifier, minify javascript, minify css, code minification, online minifier, free minifier',
            'ogTitle' => 'JS/CSS Minifier Tool - Minify Your Code Online',
            'ogDescription' => 'Minify your JavaScript and CSS files online for free. Reduce file size and improve website performance.',
            'twitterTitle' => 'JS/CSS Minifier Tool - Minify Your Code Online',
            'twitterDescription' => 'Minify your JavaScript and CSS files online for free. Reduce file size and improve website performance.',
            'canonical' => '/minify',
            'robots' => 'index, follow',
        ];
    }

    public function render()
    {
        return view('livewire.js-css-minifier');
    }

    public function save()
    {
        try {
            $this->error = null;

            $this->validate([
                'file' => 'required|file|mimes:js,css|max:204800', // 200MB Max
            ]);

            $content = file_get_contents($this->file->getRealPath());
            $extension = $this->file->getClientOriginalExtension();

            // Determine file type and minify accordingly
            if (strtolower($extension) === 'css') {
                $minifier = new Minify\CSS($content);
            } elseif (strtolower($extension) === 'js') {
                $minifier = new Minify\JS($content);
            } else {
                throw new \Exception('Unsupported file type');
            }

            $minifiedContent = $minifier->minify();

            // Generate filename with original name prefix
            $originalName = pathinfo($this->file->getClientOriginalName(), PATHINFO_FILENAME);
            $fileName = $originalName.'_minified_'.time().'.'.$extension;

            Storage::disk('public')->put($fileName, $minifiedContent);

            $this->downloadUrl = Storage::disk('public')->url($fileName);

            $this->reset('file');

            session()->flash('success', 'File minified successfully!');

        } catch (\Exception $e) {
            $this->error = 'Error minifying file: '.$e->getMessage();
        }
    }

    public function clearDownload()
    {
        $this->downloadUrl = null;
    }
}
