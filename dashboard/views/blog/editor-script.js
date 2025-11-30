document.addEventListener('DOMContentLoaded', function() {
    const editorContainer = document.getElementById('advanced-editor-container');
    if (!editorContainer) return;

    const toggleModeBtn = document.getElementById('toggle-mode-btn');
    const editorVisual = document.getElementById('editor-visual');
    const editorHtml = document.getElementById('editor-html');
    const contentField = document.querySelector('textarea[name="content"]');
    const paragraphSelector = document.getElementById('paragraph-type-selector');

    if (!editorVisual || !editorHtml || !contentField) {
        console.error('Editor components not found');
        return;
    }

    let currentMode = 'visual';

    function getVisualContent() {
        return editorVisual.innerHTML;
    }

    function getHtmlContent() {
        return editorHtml.value;
    }

    function setVisualContent(content) {
        editorVisual.innerHTML = content;
    }

    function setHtmlContent(content) {
        editorHtml.value = content;
    }

    function updateContentField() {
        if (currentMode === 'visual') {
            contentField.value = getVisualContent();
        } else {
            contentField.value = getHtmlContent();
        }
    }

    function syncFromVisualToHtml() {
        setHtmlContent(getVisualContent());
    }

    function syncFromHtmlToVisual() {
        setVisualContent(getHtmlContent());
    }

    function switchMode(mode) {
        if (mode === 'visual' && currentMode === 'html') {
            syncFromHtmlToVisual();
        } else if (mode === 'html' && currentMode === 'visual') {
            syncFromVisualToHtml();
        }

        currentMode = mode;
        if (mode === 'visual') {
            editorVisual.style.display = 'block';
            editorHtml.style.display = 'none';
            toggleModeBtn.textContent = 'Visual / HTML';
            toggleModeBtn.classList.remove('bg-gray-100');
            editorVisual.focus();
        } else {
            editorVisual.style.display = 'none';
            editorHtml.style.display = 'block';
            toggleModeBtn.textContent = 'Visual / HTML';
            toggleModeBtn.classList.add('bg-gray-100');
            editorHtml.focus();
        }
    }

    toggleModeBtn.addEventListener('click', function(e) {
        e.preventDefault();
        switchMode(currentMode === 'visual' ? 'html' : 'visual');
    });

    function execCommand(command, value = null) {
        editorVisual.focus();
        
        if (command === 'createLink') {
            const url = prompt('Ingresa la URL:');
            if (url) {
                const selection = window.getSelection();
                if (selection.toString()) {
                    document.execCommand('createLink', false, url);
                } else {
                    const linkText = prompt('Texto del enlace:') || url;
                    document.execCommand('insertHTML', false, `<a href="${url}" target="_blank">${linkText}</a>`);
                }
            }
        } else {
            document.execCommand(command, false, value);
        }
        
        updateContentField();
    }

    function applyParagraphFormat(format) {
        editorVisual.focus();
        
        if (format === 'p') {
            document.execCommand('formatBlock', false, '<p>');
        } else if (format === 'h1') {
            document.execCommand('formatBlock', false, '<h1>');
        } else if (format === 'h2') {
            document.execCommand('formatBlock', false, '<h2>');
        } else if (format === 'h3') {
            document.execCommand('formatBlock', false, '<h3>');
        } else if (format === 'blockquote') {
            document.execCommand('formatBlock', false, '<blockquote>');
        } else if (format === 'pre') {
            document.execCommand('formatBlock', false, '<pre>');
        }
        
        updateContentField();
    }

    function insertImage() {
        const url = prompt('Ingresa la URL de la imagen:');
        if (url) {
            editorVisual.focus();
            const img = `<img src="${url}" alt="imagen" style="max-width: 100%; height: auto;">`;
            document.execCommand('insertHTML', false, img);
            updateContentField();
        }
    }

    function clearFormatting() {
        editorVisual.focus();
        const selection = window.getSelection();
        if (!selection.rangeCount) return;

        const range = selection.getRangeAt(0);
        const selectedText = range.toString();
        if (selectedText) {
            const span = document.createElement('span');
            span.textContent = selectedText;
            range.deleteContents();
            range.insertNode(span);
            updateContentField();
        }
    }

    function insertHorizontalRule() {
        editorVisual.focus();
        document.execCommand('insertHorizontalRule', false, null);
        updateContentField();
    }

    document.querySelectorAll('[data-editor-command]').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const command = this.getAttribute('data-editor-command');

            if (command === 'insertImage') {
                insertImage();
            } else if (command === 'clearFormatting') {
                clearFormatting();
            } else if (command === 'insertHorizontalRule') {
                insertHorizontalRule();
            } else {
                execCommand(command);
            }
        });
    });

    if (paragraphSelector) {
        paragraphSelector.addEventListener('change', function() {
            applyParagraphFormat(this.value);
            this.value = 'p';
        });
    }

    editorVisual.addEventListener('input', function() {
        updateContentField();
    });

    editorHtml.addEventListener('input', function() {
        updateContentField();
    });

    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            if (currentMode === 'html') {
                syncFromHtmlToVisual();
            }
            updateContentField();
        });
    }

    if (contentField.value) {
        setVisualContent(contentField.value);
        setHtmlContent(contentField.value);
    }
});
