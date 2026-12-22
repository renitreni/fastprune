@php
    $dialogItems = config('navigation_popups', []);
    $contactEmail = config('mail.from.address', 'support@example.com');

    foreach ($dialogItems as $key => &$dialogItem) {
        $dialogItem['href'] = route($dialogItem['route']);
        unset($dialogItem['route']);

        foreach ($dialogItem['facts'] as &$fact) {
            $fact['value'] = str_replace(':contact_email', $contactEmail, $fact['value']);
        }
        unset($fact);
    }
    unset($dialogItem);

    $firstDialogItem = $dialogItems['image'] ?? [];
@endphp

<dialog
    id="fp-nav-dialog"
    class="fp-navdialog"
    aria-labelledby="fp-nav-dialog-title"
    aria-describedby="fp-nav-dialog-description"
>
    <div class="fp-navdialog__sheet fp-sheet-grid" data-fp-dialog-sheet>
        <div class="fp-navdialog__rail" aria-hidden="true">
            <span class="fp-navdialog__index" data-fp-dialog-index>{{ $firstDialogItem['index'] ?? '01' }}</span>
            <span class="fp-navdialog__railrule"></span>
            <span class="fp-navdialog__raillabel">FP / NAV</span>
        </div>

        <div class="fp-navdialog__content">
            <header class="fp-navdialog__top">
                <p class="fp-navdialog__eyebrow">
                    <span class="fp-navdialog__signal" aria-hidden="true"></span>
                    <span data-fp-dialog-eyebrow>{{ $firstDialogItem['eyebrow'] ?? 'Image compressor' }}</span>
                </p>
                <button
                    type="button"
                    class="fp-iconbtn fp-navdialog__close"
                    data-fp-dialog-close
                    aria-label="Close navigation preview"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M18 6 6 18" /><path d="m6 6 12 12" />
                    </svg>
                </button>
            </header>

            <div class="fp-navdialog__main">
                <div class="fp-navdialog__copy">
                    <h2 id="fp-nav-dialog-title" class="fp-navdialog__title">
                        <span data-fp-dialog-title>{{ $firstDialogItem['title'] ?? 'Compress images.' }}</span>
                        <span class="fp-navdialog__accent" data-fp-dialog-accent>{{ $firstDialogItem['accent'] ?? 'Keep every pixel crisp.' }}</span>
                    </h2>
                    <p id="fp-nav-dialog-description" class="fp-navdialog__lead" data-fp-dialog-description>
                        {{ $firstDialogItem['description'] ?? '' }}
                    </p>
                </div>

                <dl class="fp-navdialog__facts" data-fp-dialog-facts aria-label="At a glance">
                    @foreach (($firstDialogItem['facts'] ?? []) as $fact)
                        <div class="fp-navdialog__fact">
                            <dt>{{ $fact['label'] }}</dt>
                            <dd>{{ $fact['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            <p class="fp-navdialog__note">
                <span class="fp-navdialog__signal" aria-hidden="true"></span>
                <span data-fp-dialog-note>{{ $firstDialogItem['note'] ?? '' }}</span>
            </p>

            <footer class="fp-navdialog__footer">
                <p class="fp-navdialog__hint">
                    <kbd>Esc</kbd>
                    <span>Close and return</span>
                </p>
                <a
                    class="fp-btn fp-btn--primary fp-navdialog__action"
                    data-fp-dialog-action
                    href="{{ $firstDialogItem['href'] ?? route('image') }}"
                >
                    <span data-fp-dialog-action-label>{{ $firstDialogItem['action'] ?? 'Open image compressor' }}</span>
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14" /><path d="m12 5 7 7-7 7" />
                    </svg>
                </a>
            </footer>
        </div>
    </div>
</dialog>

<script type="application/json" id="fp-nav-dialog-data">{!! json_encode($dialogItems, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
<script>
    (function () {
        var dialog = document.getElementById('fp-nav-dialog');
        var dataElement = document.getElementById('fp-nav-dialog-data');
        if (!dialog || !dataElement) return;

        var items = JSON.parse(dataElement.textContent);
        var sheet = dialog.querySelector('[data-fp-dialog-sheet]');
        var facts = dialog.querySelector('[data-fp-dialog-facts]');
        var action = dialog.querySelector('[data-fp-dialog-action]');
        var lastTrigger = null;
        var lastDialogKey = null;
        var pointerDownOnBackdrop = false;

        function setText(selector, value) {
            var element = dialog.querySelector(selector);
            if (element) element.textContent = value || '';
        }

        function renderFacts(itemFacts) {
            facts.replaceChildren();
            (itemFacts || []).forEach(function (fact) {
                var row = document.createElement('div');
                row.className = 'fp-navdialog__fact';

                var label = document.createElement('dt');
                label.textContent = fact.label;

                var value = document.createElement('dd');
                value.textContent = fact.value;

                row.append(label, value);
                facts.append(row);
            });
        }

        function fillDialog(item) {
            setText('[data-fp-dialog-index]', item.index);
            setText('[data-fp-dialog-eyebrow]', item.eyebrow);
            setText('[data-fp-dialog-title]', item.title);
            setText('[data-fp-dialog-accent]', item.accent);
            setText('[data-fp-dialog-description]', item.description);
            setText('[data-fp-dialog-note]', item.note);
            setText('[data-fp-dialog-action-label]', item.action);
            renderFacts(item.facts);
            action.setAttribute('href', item.href);
            sheet.setAttribute('data-index', item.index || '');
        }

        function openDialog(key, trigger) {
            var item = items[key];
            if (!item) return;

            lastTrigger = trigger;
            lastDialogKey = key;
            fillDialog(item);
            dialog.showModal();
            dialog.scrollTop = 0;
            document.documentElement.classList.add('fp-dialog-open');
            window.dispatchEvent(new CustomEvent('fp:nav-dialog-open', { detail: { key: key } }));
        }

        function finishClose() {
            if (dialog.open) return;

            document.documentElement.classList.remove('fp-dialog-open');
            pointerDownOnBackdrop = false;

            var focusTarget = lastTrigger && document.contains(lastTrigger) && lastTrigger.getClientRects().length
                ? lastTrigger
                : null;

            if (!focusTarget && lastDialogKey) {
                focusTarget = Array.from(document.querySelectorAll('[data-nav-dialog="' + lastDialogKey + '"]'))
                    .find(function (element) { return element.getClientRects().length > 0; }) || null;
            }

            if (!focusTarget) {
                var menuToggle = document.querySelector('.fp-navtoggle');
                if (menuToggle && menuToggle.getClientRects().length) focusTarget = menuToggle;
            }

            if (focusTarget) {
                focusTarget.focus({ preventScroll: true });
            }
            lastTrigger = null;
            lastDialogKey = null;
        }

        function closeDialog() {
            if (!dialog.open) return;
            dialog.close();
            finishClose();
        }

        dialog.addEventListener('click', function (event) {
            if (event.target === dialog && pointerDownOnBackdrop) closeDialog();
            pointerDownOnBackdrop = false;
        });

        dialog.addEventListener('pointerdown', function (event) {
            pointerDownOnBackdrop = event.target === dialog;
        });

        dialog.querySelector('[data-fp-dialog-close]').addEventListener('click', function () {
            closeDialog();
        });

        dialog.addEventListener('close', finishClose);

        window.addEventListener('fp:open-nav-dialog', function (event) {
            var detail = event.detail || {};
            if (!items[detail.key]) return;
            openDialog(detail.key, detail.trigger || null);
        });

        document.addEventListener('click', function (event) {
            if (
                event.defaultPrevented ||
                event.button !== 0 ||
                event.metaKey ||
                event.ctrlKey ||
                event.shiftKey ||
                event.altKey
            ) return;

            var trigger = event.target.closest ? event.target.closest('[data-nav-dialog]') : null;
            if (!trigger || dialog.contains(trigger)) return;

            var key = trigger.getAttribute('data-nav-dialog');
            if (!items[key]) return;

            event.preventDefault();
            openDialog(key, trigger);
        });
    })();
</script>
