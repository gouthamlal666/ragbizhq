{{-- The post editor: rich text, link and image tools, heading levels and the SEO score. --}}
@once
<script>
window.postEditor = function (cfg) {
    let range = null;              // the last selection inside the article
    const original = new WeakMap(); // heading element -> the level it had when the page opened
    const HEADINGS = 'h1, h2, h3, h4, h5, h6';

    return {
        tab: 'content', htmlMode: false, html: '', heads: [],
        bar: null, barUrl: '', barAlt: '', barError: '',
        picker: null,
        seo: null, busy: false, failed: '', showAll: false,

        init() {
            this.html = this.$wire.body || '';
            this.$refs.editor.innerHTML = this.html;
            this.$refs.editor.querySelectorAll(HEADINGS).forEach((el) => original.set(el, Number(el.tagName[1])));
            this.readHeads();
            document.execCommand('defaultParagraphSeparator', false, 'p');
            if (cfg.path) this.check();
        },

        // ----- article -----
        sync() {
            this.html = this.$refs.editor.innerHTML;
            this.$wire.body = this.html;
            this.readHeads();
        },
        toggleHtml() {
            if (this.htmlMode) {
                this.$refs.editor.innerHTML = this.html;
                this.$refs.editor.querySelectorAll(HEADINGS).forEach((el) => original.has(el) || original.set(el, Number(el.tagName[1])));
                this.readHeads();
            } else {
                this.html = this.$refs.editor.innerHTML;
            }
            this.htmlMode = !this.htmlMode;
        },
        fromHtml() { this.$wire.body = this.html; },
        keep() {
            const selection = window.getSelection();
            if (selection.rangeCount && this.$refs.editor.contains(selection.anchorNode)) range = selection.getRangeAt(0).cloneRange();
        },
        restore() {
            this.$refs.editor.focus();
            if (range) { const selection = window.getSelection(); selection.removeAllRanges(); selection.addRange(range); }
        },
        cmd(name, value) {
            this.$refs.editor.focus();
            document.execCommand(name, false, value || null);
            this.sync();
        },
        block(tag) { this.cmd('formatBlock', '<' + tag + '>'); },
        clearFormat() { this.cmd('removeFormat'); this.cmd('formatBlock', '<p>'); },
        openBar(kind) {
            this.keep();
            this.bar = this.bar === kind ? null : kind;
            this.barUrl = ''; this.barAlt = ''; this.barError = '';
            if (this.bar) this.$nextTick(() => this.$refs.barUrl.focus());
        },
        applyBar() {
            const url = this.barUrl.trim();
            if (this.bar === 'link' ? !/^(https?:\/\/|\/|#|mailto:|tel:)/i.test(url) : !/^(https:\/\/|\/)/i.test(url)) {
                this.barError = this.bar === 'link' ? 'Start the link with https://, / or mailto:' : 'Start the image address with https:// or /';
                return;
            }
            if (this.bar === 'link') {
                this.restore();
                if (window.getSelection().isCollapsed) {
                    const a = document.createElement('a'); a.href = url; a.textContent = url;
                    range ? range.insertNode(a) : this.$refs.editor.appendChild(a);
                } else {
                    document.execCommand('createLink', false, url);
                }
                this.sync();
            } else {
                this.insertImage(url, this.barAlt);
            }
            this.bar = null;
        },
        insertImage(url, alt) {
            const img = document.createElement('img');
            img.src = url; img.alt = alt || ''; img.loading = 'lazy';
            if (range && this.$refs.editor.contains(range.commonAncestorContainer)) { range.collapse(false); range.insertNode(img); }
            else this.$refs.editor.appendChild(img);
            this.sync();
        },
        upload(target, event) {
            const file = event.target.files[0];
            if (!file) return;
            if (target === 'inline') this.keep();
            this.$wire.set('uploadTarget', target, false);
            this.$wire.upload('upload', file);
            event.target.value = '';
        },

        // ----- image library -----
        openPicker(target) { if (target === 'inline') this.keep(); this.picker = target; },
        choose(url) {
            if (this.picker === 'inline') this.insertImage(url, '');
            else this.$wire.pick(this.picker, url);
            this.picker = null;
        },

        // ----- headings -----
        readHeads() {
            this.heads = [...this.$refs.editor.querySelectorAll(HEADINGS)]
                .map((el, i) => ({ i, level: Number(el.tagName[1]), text: el.textContent.replace(/\s+/g, ' ').trim(), was: original.get(el) }))
                .filter((h) => h.text);
        },
        setLevel(i, level) {
            const el = this.$refs.editor.querySelectorAll(HEADINGS)[i];
            if (!el || Number(el.tagName[1]) === Number(level)) return;
            const next = document.createElement('h' + level);
            next.innerHTML = el.innerHTML;
            [...el.attributes].forEach((a) => next.setAttribute(a.name, a.value));
            original.set(next, original.get(el) || Number(el.tagName[1]));
            el.replaceWith(next);
            this.sync();
        },
        resetLevels() { this.heads.filter((h) => h.was && h.was !== h.level).forEach((h) => this.setLevel(h.i, h.was)); },
        oneH1() { return !this.heads.some((h) => h.level === 1); },
        noSkips() { let last = 1; for (const h of this.heads) { if (h.level > last + 1) return false; last = h.level; } return true; },

        // ----- SEO -----
        keyword() { return (this.$wire.focus_keyword || '').split(',')[0].trim(); },
        robots() {
            const s = this.$wire.seo;
            const parts = [s.index ? 'index' : 'noindex', s.follow ? 'follow' : 'nofollow'];
            ['noarchive', 'nosnippet', 'noimageindex'].forEach((flag) => s[flag] && parts.push(flag));
            if (!s.nosnippet && s.max_snippet !== '' && s.max_snippet !== null) parts.push('max-snippet:' + s.max_snippet);
            if (s.max_video_preview !== '' && s.max_video_preview !== null) parts.push('max-video-preview:' + s.max_video_preview);
            parts.push('max-image-preview:' + s.max_image_preview);
            return parts.join(', ');
        },
        async check() {
            if (!cfg.path) return;
            this.busy = true; this.failed = '';
            try {
                this.seo = await window.seoFetch({ path: cfg.path + '?preview=1', keyword: this.keyword() });
                this.$wire.storeScore(this.seo.score, this.seo.checks.filter((c) => !c.ok));
            } catch (e) { this.failed = e.message; }
            this.busy = false;
        },
    };
};
</script>
@endonce
