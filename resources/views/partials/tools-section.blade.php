<!-- Tools Section -->
<section id="tools" class="tools section">
    <div class="container" data-aos="fade-up">
        <div class="section-header text-center mb-5">
            <h2>Compression Tools</h2>
            <p>Choose the tool that fits your needs. All tools are free, require no registration, and process files securely on our servers.</p>
        </div>

        <div class="row gy-4">
            <!-- Image Compressor -->
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="tool-card h-100">
                    <div class="tool-icon">
                        <i class="bi bi-image"></i>
                    </div>
                    <h3>Image Compressor</h3>
                    <p>Compress JPG, PNG, WebP, GIF, and other image formats. Reduce file size by up to 80% while preserving visual quality.</p>
                    <ul class="tool-features">
                        <li><i class="bi bi-check"></i> Up to 200MB per file</li>
                        <li><i class="bi bi-check"></i> Multiple format support</li>
                        <li><i class="bi bi-check"></i> Quality preservation</li>
                    </ul>
                    <a href="{{ route('image') }}" class="btn btn-primary w-100 mt-3">Compress Images</a>
                </div>
            </div>

            <!-- PDF Compressor -->
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="tool-card h-100">
                    <div class="tool-icon">
                        <i class="bi bi-file-earmark-pdf"></i>
                    </div>
                    <h3>PDF Compressor</h3>
                    <p>Optimize PDF documents for web and email. Reduce file size while keeping text sharp and images clear.</p>
                    <ul class="tool-features">
                        <li><i class="bi bi-check"></i> Up to 200MB per file</li>
                        <li><i class="bi bi-check"></i> Lossless optimization</li>
                        <li><i class="bi bi-check"></i> Batch processing ready</li>
                    </ul>
                    <a href="{{ route('pdf') }}" class="btn btn-primary w-100 mt-3">Compress PDFs</a>
                </div>
            </div>

            <!-- ZIP Compressor -->
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="tool-card h-100">
                    <div class="tool-icon">
                        <i class="bi bi-file-earmark-zip"></i>
                    </div>
                    <h3>File Compressor (ZIP)</h3>
                    <p>Compress any files into ZIP archives. Combine multiple files and reduce total size for easier sharing.</p>
                    <ul class="tool-features">
                        <li><i class="bi bi-check"></i> Up to 200MB per file</li>
                        <li><i class="bi bi-check"></i> Any file type</li>
                        <li><i class="bi bi-check"></i> Fast compression</li>
                    </ul>
                    <a href="{{ route('zip') }}" class="btn btn-primary w-100 mt-3">Compress Files</a>
                </div>
            </div>

            <!-- JS/CSS Minifier -->
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
                <div class="tool-card h-100">
                    <div class="tool-icon">
                        <i class="bi bi-code"></i>
                    </div>
                    <h3>JS/CSS Minifier</h3>
                    <p>Minify JavaScript and CSS code to reduce file size and improve website loading performance.</p>
                    <ul class="tool-features">
                        <li><i class="bi bi-check"></i> Up to 200MB per file</li>
                        <li><i class="bi bi-check"></i> ES6+ and modern CSS</li>
                        <li><i class="bi bi-check"></i> Syntax preservation</li>
                    </ul>
                    <a href="{{ route('minify') }}" class="btn btn-primary w-100 mt-3">Minify Code</a>
                </div>
            </div>
        </div>
    </div>
</section><!-- /Tools Section -->
