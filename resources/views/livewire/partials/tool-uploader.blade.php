@php
    $modelName = $model ?? 'file';
    $inputId = 'fp-upload-' . $modelName;
    $acceptAttr = $accept ?? null;
    $formatsList = $formats ?? [];
    $errorMsg = $customError ?? null;
@endphp

<div
    x-data="{
        dragging: false,
        uploading: false,
        progress: 0,
        fileName: '',
        fileSize: '',
        formatSize(bytes) {
            if (!bytes) return '';
            const units = ['B', 'KB', 'MB', 'GB'];
            let i = 0;
            let size = bytes;
            while (size >= 1024 && i < units.length - 1) {
                size /= 1024;
                i++;
            }
            return (i === 0 ? size : size.toFixed(size >= 100 ? 0 : 1)) + ' ' + units[i];
        },
        syncFile(files) {
            if (!files || !files.length) {
                this.fileName = '';
                this.fileSize = '';
                return;
            }
            this.fileName = files[0].name;
            this.fileSize = this.formatSize(files[0].size);
        },
        handleDrop(event) {
            this.dragging = false;
            const files = event.dataTransfer && event.dataTransfer.files;
            if (!files || !files.length) return;
            const input = this.$refs.fileInput;
            const dt = new DataTransfer();
            dt.items.add(files[0]);
            input.files = dt.files;
            this.syncFile(input.files);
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
            x-bind:class="[dragging ? 'fp-drop--drag' : '', fileName ? 'has-file' : '']"
            class="fp-drop"
        >
            <input
                x-ref="fileInput"
                id="{{ $inputId }}"
                type="file"
                wire:model="{{ $modelName }}"
                aria-label="{{ $label }}"
                @if ($acceptAttr) accept="{{ $acceptAttr }}" @endif
                x-on:change="syncFile($event.target.files)"
                class="sr-only"
            >

            <label for="{{ $inputId }}" class="fp-drop__label">
                <span class="fp-drop__icon">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="17 8 12 3 7 8" />
                        <line x1="12" x2="12" y1="3" y2="15" />
                    </svg>
                </span>

                <span class="fp-drop__title">{{ $label }}</span>

                <span class="fp-drop__hint">
                    Drag &amp; drop your file here, or
                    <span class="fp-drop__browse">browse from device</span>
                </span>

                @if (! empty($formatsList))
                    <span class="fp-formats">
                        @foreach ($formatsList as $fmt)
                            <span class="fp-format-chip">{{ $fmt }}</span>
                        @endforeach
                        <span class="fp-format-chip fp-format-chip--max">Max 200MB</span>
                    </span>
                @endif
            </label>

            <div x-show="fileName" x-cloak class="fp-filepill">
                <span class="fp-filepill__icon">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z" />
                        <path d="M14 2v4a2 2 0 0 0 2 2h4" />
                    </svg>
                </span>
                <span class="fp-filepill__id">
                    <span class="fp-filepill__name" x-text="fileName"></span>
                    <span class="fp-filepill__size" x-text="fileSize"></span>
                </span>
                <label for="{{ $inputId }}" class="fp-filepill__change">Change</label>
            </div>

            <div x-show="uploading" x-cloak class="fp-upload-progress" role="status">
                <div class="fp-upload-progress__row">
                    <span>Uploading file...</span>
                    <span x-text="progress + '%'"></span>
                </div>
                <div class="fp-upload-progress__track">
                    <div class="fp-upload-progress__fill" x-bind:style="'transform: scaleX(' + (progress / 100) + ')'"></div>
                </div>
            </div>
        </div>

        @error($modelName)
            <div role="alert" class="fp-error">
                <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" x2="12" y1="8" y2="12" />
                    <line x1="12" x2="12.01" y1="16" y2="16" />
                </svg>
                <span>{{ $message }}</span>
            </div>
        @enderror

        @if ($errorMsg)
            <div role="alert" class="fp-error">
                <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" x2="12" y1="8" y2="12" />
                    <line x1="12" x2="12.01" y1="16" y2="16" />
                </svg>
                <span>{{ $errorMsg }}</span>
            </div>
        @endif

        <div class="fp-uploader__row">
            <p class="fp-uploader__helper">
                {{ $helperText ?? 'Select a file above, then click the button to optimize instantly.' }}
            </p>

            <button
                type="submit"
                wire:loading.attr="disabled"
                wire:target="{{ $modelName }},save"
                class="fp-btn fp-btn--primary"
            >
                <span wire:loading.remove wire:target="{{ $modelName }},save" class="inline-flex items-center gap-2">
                    <span>{{ $buttonText }}</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </span>
                <span wire:loading wire:target="{{ $modelName }}" class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <span>Uploading...</span>
                </span>
                <span wire:loading wire:target="save" class="inline-flex items-center gap-2">
                    <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                    <span>Processing...</span>
                </span>
            </button>
        </div>

        @if ($downloadUrl)
            <div class="fp-result">
                <div class="flex items-start gap-3">
                    <span class="fp-result__icon">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="20 6 9 17 4 12" />
                        </svg>
                    </span>
                    <div>
                        <h3>{{ $successHeading }}</h3>
                        <p>Your lighter file is ready. It will be automatically deleted after 24 hours.</p>
                    </div>
                </div>

                <a href="{{ $downloadUrl }}" target="_blank" rel="noopener" class="fp-btn fp-btn--primary">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="7 10 12 15 17 10" />
                        <line x1="12" x2="12" y1="15" y2="3" />
                    </svg>
                    <span>{{ $downloadLabel }}</span>
                </a>
            </div>
        @endif
    </form>
</div>
