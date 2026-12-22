<div
    x-data="{
        dragging: false,
        uploading: false,
        progress: 0,
        syncCount(files) { this.fileCount = files ? files.length : 0; },
        handleDrop(event) {
            this.dragging = false;
            const files = event.dataTransfer && event.dataTransfer.files;
            if (!files || !files.length) return;
            const input = this.$refs.fileInput;
            const dt = new DataTransfer();
            for (const file of files) dt.items.add(file);
            input.files = dt.files;
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }"
    x-on:livewire-upload-start="uploading = true; progress = 5"
    x-on:livewire-upload-finish="uploading = false; progress = 100"
    x-on:livewire-upload-cancel="uploading = false; progress = 0"
    x-on:livewire-upload-error="uploading = false; progress = 0"
    x-on:livewire-upload-progress="progress = $event.detail.progress"
>
    <form wire:submit.prevent="save" class="fp-uploader">
        <div
            x-on:dragover.prevent="dragging = true"
            x-on:dragleave.prevent="dragging = false"
            x-on:drop.prevent="handleDrop($event)"
            x-bind:class="dragging ? 'fp-drop--drag' : ''"
            class="fp-drop"
        >
            <input
                x-ref="fileInput"
                id="fp-upload-images"
                type="file"
                wire:model="images"
                accept="image/*"
                multiple
                aria-label="Choose images to optimize"
                x-on:change="syncCount($event.target.files)"
                class="sr-only"
            >

            <label for="fp-upload-images" class="fp-drop__label">
                <span class="fp-drop__icon">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="17 8 12 3 7 8" />
                        <line x1="12" x2="12" y1="3" y2="15" />
                    </svg>
                </span>

                <span class="fp-drop__title">Drop images to optimize</span>
                <span class="fp-drop__hint">
                    Drag &amp; drop your file here, or
                    <span class="fp-drop__browse">browse from device</span>
                </span>

                <span class="fp-formats">
                    @foreach (['JPG', 'PNG', 'WebP', 'GIF', 'BMP', 'TIFF', 'SVG'] as $fmt)
                        <span class="fp-format-chip">{{ $fmt }}</span>
                    @endforeach
                    <span class="fp-format-chip fp-format-chip--max">Max 200MB each</span>
                </span>
            </label>

            @if (! empty($images))
                <ul class="fp-batch-list" aria-label="Images ready to optimize">
                    @foreach ($images as $file)
                        <li>
                            <span class="fp-batch-list__name">{{ $file->getClientOriginalName() }}</span>
                            <span class="fp-batch-list__state">ready</span>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div x-show="uploading" x-cloak class="fp-upload-progress" role="status">
                <div class="fp-upload-progress__row">
                    <span>Uploading images...</span>
                    <span x-text="progress + '%'"></span>
                </div>
                <div class="fp-upload-progress__track">
                    <div class="fp-upload-progress__fill" x-bind:style="'transform: scaleX(' + (progress / 100) + ')'"></div>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div role="alert" class="fp-error">
                <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" x2="12" y1="8" y2="12" />
                    <line x1="12" x2="12.01" y1="16" y2="16" />
                </svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <div class="fp-uploader__row">
            <p class="fp-uploader__helper">
                Choose one image or a whole batch. Each file is compressed separately and keeps its before and after preview.
            </p>

            <button
                type="submit"
                wire:loading.attr="disabled"
                wire:target="images,save"
                class="fp-btn fp-btn--primary"
            >
                <span wire:loading.remove wire:target="images,save" class="inline-flex items-center gap-2">
                    <span>Upload and Optimize</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </span>
                <span wire:loading wire:target="images" class="inline-flex items-center gap-2">
                    <span>Uploading...</span>
                </span>
                <span wire:loading wire:target="save" class="inline-flex items-center gap-2">
                    <span>Processing...</span>
                </span>
            </button>
        </div>
    </form>
</div>
