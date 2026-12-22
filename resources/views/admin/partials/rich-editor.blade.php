@php
    $editorId = $id ?? 'editor_' . uniqid();
    $fieldName = $name ?? 'content';
    $fieldValue = $value ?? '';
    $rows = $rows ?? 10;
    $placeholder = $placeholder ?? 'Enter content...';
    $defaultMode = $defaultMode ?? 'visual';
@endphp

<div class="sd-rich-editor" data-editor-id="{{ $editorId }}" style="border: 1px solid var(--border); border-radius: 6px; overflow: hidden; background: #fff;">
    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 6px; padding: 8px 10px; background: #f8fafc; border-bottom: 1px solid var(--border);">
        <div class="sd-re-toolbar" style="display: flex; flex-wrap: wrap; gap: 4px;">
            <button type="button" class="btn btn-outline btn-sm" data-cmd="bold" title="Bold"><b>B</b></button>
            <button type="button" class="btn btn-outline btn-sm" data-cmd="italic" title="Italic"><i>I</i></button>
            <button type="button" class="btn btn-outline btn-sm" data-cmd="underline" title="Underline"><u>U</u></button>
            <button type="button" class="btn btn-outline btn-sm" data-block="H2" title="Heading 2">H2</button>
            <button type="button" class="btn btn-outline btn-sm" data-block="H3" title="Heading 3">H3</button>
            <button type="button" class="btn btn-outline btn-sm" data-block="P" title="Paragraph">P</button>
            <button type="button" class="btn btn-outline btn-sm" data-cmd="insertUnorderedList" title="Bullet List">• List</button>
            <button type="button" class="btn btn-outline btn-sm" data-cmd="insertOrderedList" title="Numbered List">1. List</button>
            <button type="button" class="btn btn-outline btn-sm" data-action="link" title="Insert Link">🔗 Link</button>
            <button type="button" class="btn btn-outline btn-sm" data-action="image" title="Insert Image URL">🖼 Image</button>
        </div>
        <div style="display: flex; gap: 4px;">
            <button type="button" class="btn btn-sm sd-re-mode-visual {{ $defaultMode === 'visual' ? 'btn-primary' : 'btn-outline' }}">Visual</button>
            <button type="button" class="btn btn-sm sd-re-mode-html {{ $defaultMode === 'html' ? 'btn-primary' : 'btn-outline' }}">HTML</button>
        </div>
    </div>

    <div id="{{ $editorId }}_visual"
         class="sd-re-visual"
         contenteditable="true"
         style="min-height: {{ max(160, $rows * 22) }}px; max-height: 520px; overflow-y: auto; padding: 12px 14px; font-size: 14px; line-height: 1.65; outline: none; {{ $defaultMode === 'html' ? 'display:none;' : '' }}">{!! $fieldValue !!}</div>

    <textarea id="{{ $editorId }}"
              name="{{ $fieldName }}"
              rows="{{ $rows }}"
              placeholder="{{ $placeholder }}"
              class="sd-re-source"
              style="width: 100%; border: none; padding: 12px 14px; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 13px; line-height: 1.5; outline: none; resize: vertical; {{ $defaultMode === 'visual' ? 'display:none;' : '' }}">{{ $fieldValue }}</textarea>
</div>

@once
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.sd-rich-editor').forEach(function(wrap) {
        var visual = wrap.querySelector('.sd-re-visual');
        var source = wrap.querySelector('.sd-re-source');
        var btnVis = wrap.querySelector('.sd-re-mode-visual');
        var btnHtml = wrap.querySelector('.sd-re-mode-html');
        var toolbar = wrap.querySelector('.sd-re-toolbar');
        var mode = source.style.display === 'none' ? 'visual' : 'html';

        function syncToSource() {
            if (mode === 'visual') {
                source.value = visual.innerHTML;
            }
        }
        function syncToVisual() {
            visual.innerHTML = source.value;
        }

        btnVis.addEventListener('click', function() {
            if (mode === 'visual') return;
            syncToVisual();
            mode = 'visual';
            source.style.display = 'none';
            visual.style.display = 'block';
            toolbar.style.visibility = 'visible';
            btnVis.className = 'btn btn-sm sd-re-mode-visual btn-primary';
            btnHtml.className = 'btn btn-sm sd-re-mode-html btn-outline';
        });

        btnHtml.addEventListener('click', function() {
            if (mode === 'html') return;
            syncToSource();
            mode = 'html';
            visual.style.display = 'none';
            source.style.display = 'block';
            toolbar.style.visibility = 'hidden';
            btnVis.className = 'btn btn-sm sd-re-mode-visual btn-outline';
            btnHtml.className = 'btn btn-sm sd-re-mode-html btn-primary';
        });

        visual.addEventListener('input', syncToSource);

        var form = wrap.closest('form');
        if (form) {
            form.addEventListener('submit', syncToSource);
        }

        wrap.querySelectorAll('[data-cmd]').forEach(function(btn) {
            btn.addEventListener('click', function() {
                visual.focus();
                document.execCommand(btn.getAttribute('data-cmd'), false, null);
                syncToSource();
            });
        });

        wrap.querySelectorAll('[data-block]').forEach(function(btn) {
            btn.addEventListener('click', function() {
                visual.focus();
                document.execCommand('formatBlock', false, '<' + btn.getAttribute('data-block') + '>');
                syncToSource();
            });
        });

        wrap.querySelector('[data-action="link"]').addEventListener('click', function() {
            var url = prompt('Enter URL (e.g. /vat-dyes/ or https://...):', 'https://');
            if (url) {
                visual.focus();
                document.execCommand('createLink', false, url);
                syncToSource();
            }
        });

        wrap.querySelector('[data-action="image"]').addEventListener('click', function() {
            var url = prompt('Enter Image URL (e.g. /uploads/...):', '/uploads/');
            if (url) {
                visual.focus();
                document.execCommand('insertImage', false, url);
                syncToSource();
            }
        });
    });
});
</script>
@endpush
@endonce
