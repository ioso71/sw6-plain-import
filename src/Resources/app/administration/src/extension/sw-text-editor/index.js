import { removeBlockedButtons } from './restrict-toolbar';

const { Component } = Shopware;

/**
 * Fängt Paste-Events im sw-text-editor ab und bereinigt Magento-HTML:
 * - Entfernt style- und class-Attribute
 * - Entfernt <font>, <div>, <span> und andere unerlaubte Tags (Inhalt bleibt erhalten)
 * - h1–h6 werden zu <strong> konvertiert
 * - Erlaubte Tags: <p>, <strong>, <em>, <ul>, <ol>, <li>, <a>, <br>
 * - Bei <a>: href-Schema wird geprüft (kein javascript:/data:), target="_blank" bekommt rel="noopener noreferrer"
 *
 * Zusätzlich: Die Toolbar enthält keine Buttons für Farbe, Schriftart und Schriftgröße (restrict-toolbar.js).
 */
Component.override('sw-text-editor', {
    created() {
        removeBlockedButtons(this.buttonConfig);
    },

    mounted() {
        // Liststyles im Editor wiederherstellen (werden vom Admin-CSS zurückgesetzt)
        if (!document.getElementById('plain-import-editor-styles')) {
            const style = document.createElement('style');
            style.id = 'plain-import-editor-styles';
            style.textContent = `
                .sw-text-editor [contenteditable] ul,
                .sw-text-editor [contenteditable] ol {
                    padding-left: 1.5em;
                    margin: 0.5em 0;
                }
                .sw-text-editor [contenteditable] ul { list-style: disc; }
                .sw-text-editor [contenteditable] ol { list-style: decimal; }
                .sw-text-editor [contenteditable] li { display: list-item; }
            `;
            document.head.appendChild(style);
        }

        this.$nextTick(() => {
            const editorEl = this.$el.querySelector('[contenteditable="true"]');
            if (!editorEl) return;

            this._plainImportPasteHandler = (event) => this._handleMagentoPaste(event);
            editorEl.addEventListener('paste', this._plainImportPasteHandler, true);
        });
    },

    beforeUnmount() {
        const editorEl = this.$el.querySelector('[contenteditable="true"]');
        if (editorEl && this._plainImportPasteHandler) {
            editorEl.removeEventListener('paste', this._plainImportPasteHandler, true);
        }
    },

    methods: {
        _handleMagentoPaste(event) {
            const clipboard = event.clipboardData || window.clipboardData;
            if (!clipboard) return;

            const html = clipboard.getData('text/html');
            if (!html) return;

            // Nur eingreifen wenn Dirty-HTML erkannt wird
            if (!/style\s*=|class\s*=|<font|<div/i.test(html)) return;

            event.preventDefault();
            event.stopImmediatePropagation();

            const cleaned = this._cleanMagentoHtml(html);

            // TipTap-2-API bevorzugen (SW 6.7), Fallback auf execCommand
            if (this.editor && typeof this.editor.chain === 'function') {
                this.editor.chain().focus().insertContent(cleaned).run();
            } else {
                document.execCommand('insertHTML', false, cleaned);
            }
        },

        // Nur http(s)/mailto/tel sowie relative/anker-Links durchlassen (kein javascript:/data: etc.)
        _isSafeHref(href) {
            const trimmed = href.trim();
            if (/^(https?:|mailto:|tel:)/i.test(trimmed)) return true;
            if (/^(\/|#|\.\/|\.\.\/)/.test(trimmed)) return true;
            // Kein Schema (reiner relativer Pfad, z.B. "seite.html") ebenfalls erlauben,
            // sofern kein "wort:"-Präfix vorhanden ist (das wäre ein Schema wie javascript:)
            return !/^[a-z][a-z0-9+.-]*:/i.test(trimmed);
        },

        _cleanMagentoHtml(html) {
            const ALLOWED = new Set(['p', 'strong', 'em', 'ul', 'ol', 'li', 'a', 'br']);
            const HEADINGS = new Set(['h1', 'h2', 'h3', 'h4', 'h5', 'h6']);

            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            const cleanNode = (node) => {
                // Textknoten direkt übernehmen
                if (node.nodeType === Node.TEXT_NODE) {
                    return document.createTextNode(node.textContent);
                }
                if (node.nodeType !== Node.ELEMENT_NODE) return null;

                // Kinder rekursiv bereinigen
                const frag = document.createDocumentFragment();
                for (const child of Array.from(node.childNodes)) {
                    const cleaned = cleanNode(child);
                    if (cleaned) frag.appendChild(cleaned);
                }

                const tag = node.tagName.toLowerCase();

                // h1–h6 → <strong>
                if (HEADINGS.has(tag)) {
                    const el = document.createElement('strong');
                    el.appendChild(frag);
                    return el;
                }

                // Nicht erlaubte Tags: Inhalt behalten, Tag entfernen
                if (!ALLOWED.has(tag)) return frag;

                const el = document.createElement(tag);

                // Bei <a> nur href und target übernehmen, href-Schema prüfen (kein javascript:/data: etc.)
                if (tag === 'a') {
                    const href = node.getAttribute('href');
                    if (href && this._isSafeHref(href)) {
                        el.setAttribute('href', href);
                    }

                    const target = node.getAttribute('target');
                    if (target) {
                        el.setAttribute('target', target);
                        if (target === '_blank') {
                            el.setAttribute('rel', 'noopener noreferrer');
                        }
                    }
                }

                el.appendChild(frag);
                return el;
            };

            const wrapper = document.createElement('div');
            for (const child of Array.from(doc.body.childNodes)) {
                const cleaned = cleanNode(child);
                if (cleaned) wrapper.appendChild(cleaned);
            }

            return wrapper.innerHTML;
        },
    },
});
