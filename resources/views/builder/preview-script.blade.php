{{-- Added to a page only when an admin opens it inside the page builder. --}}
<style>
    .reveal, .rise { opacity: 1 !important; transform: none !important; animation: none !important; }
    .call-float, .wa-pulse, .back-to-top, .scroll-progress { display: none !important; }
    [data-bhidden] { opacity: .28; filter: grayscale(1); }
    .b-hover { outline: 2px solid #2f7df6; outline-offset: -2px; }
    .b-selected { outline: 3px solid #2f7df6 !important; outline-offset: -3px; }
    #main :is(h1, h2, h3, h4, p, li, span, a, blockquote, figcaption, img):hover { cursor: text; }
    #main img:hover { cursor: pointer; }
    .b-editing { outline: 2px dashed #c9a257 !important; outline-offset: 4px; cursor: text !important; border-radius: 2px; }
    .b-tool { position: fixed; z-index: 2147483000; display: none; align-items: center; gap: 1px; padding: 3px; border-radius: 8px 8px 0 0; background: #2f7df6; color: #fff; font: 600 11px/1 system-ui, sans-serif; box-shadow: 0 4px 14px rgba(0, 0, 0, .25); transform: translateX(-50%); }
    .b-tool span { padding: 0 8px 0 6px; max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .b-tool button { all: unset; display: grid; place-items: center; width: 24px; height: 24px; border-radius: 5px; cursor: pointer; font-size: 14px; }
    .b-tool button:hover { background: rgba(255, 255, 255, .22); }
</style>
<script>
(() => {
    const custom = @json($custom);
    const send = (message) => parent.postMessage({ src: 'page-builder', ...message }, location.origin);
    const main = document.getElementById('main');
    if (!main || parent === window) return;

    const blockOf = (el) => { const b = el?.closest?.('[data-bsec], [data-bn]'); return b && main.contains(b) ? b : null; };
    const keyOf = (b) => (b.dataset.bsec ? 's:' + b.dataset.bsec : 'b:' + b.dataset.bn);
    const titleOf = (b) => (b.querySelector('h1, h2, h3')?.textContent || b.getAttribute('aria-label') || 'Section').trim().replace(/\s+/g, ' ').slice(0, 60);
    const clean = (text) => text.replace(/\s+/g, ' ').trim();
    const report = () => send({
        type: 'ready',
        builtin: [...main.querySelectorAll(':scope > [data-bn]')].map((el) => ({ n: Number(el.dataset.bn), title: titleOf(el), cta: el.hasAttribute('data-bcta') })).sort((a, b) => a.n - b.n),
    });

    const scrollKey = 'builder-scroll:' + location.pathname;
    const saved = sessionStorage.getItem(scrollKey);
    if (saved) window.scrollTo(0, parseInt(saved, 10));
    window.addEventListener('scroll', () => { sessionStorage.setItem(scrollKey, String(window.scrollY)); place(); }, { passive: true });
    report();

    // ----- the handle shown on the section under the pointer -----
    const tool = document.createElement('div');
    tool.className = 'b-tool';
    tool.innerHTML = '<span></span><button data-act="up" title="Move up">&uarr;</button><button data-act="down" title="Move down">&darr;</button><button data-act="add" title="Add a section below">+</button><button data-act="duplicate" title="Duplicate">&#10697;</button><button data-act="remove" title="Remove">&times;</button>';
    document.body.appendChild(tool);
    let hovered = null;
    const place = () => {
        if (!hovered || !hovered.isConnected) { tool.style.display = 'none'; return; }
        const r = hovered.getBoundingClientRect();
        tool.style.display = 'flex';
        tool.style.left = (r.left + r.width / 2) + 'px';
        tool.style.top = Math.max(96, Math.min(r.top, window.innerHeight - 40)) + 'px';
        tool.firstChild.textContent = titleOf(hovered);
        tool.querySelector('[data-act="duplicate"]').style.display = hovered.dataset.bsec ? '' : 'none';
    };
    document.addEventListener('mousemove', (event) => {
        if (tool.contains(event.target)) return;
        const block = blockOf(event.target);
        if (block === hovered) return;
        hovered?.classList.remove('b-hover');
        hovered = block;
        hovered?.classList.add('b-hover');
        place();
    });

    // ----- typing straight onto the page -----
    let editing = null;
    const edit = (el, commit) => {
        if (editing) return;
        const before = el.textContent;
        editing = el;
        el.setAttribute('contenteditable', 'plaintext-only');
        if (el.contentEditable !== 'plaintext-only') el.setAttribute('contenteditable', 'true');
        el.classList.add('b-editing');
        el.focus();
        const finish = (keep) => {
            el.removeEventListener('blur', onBlur);
            el.removeEventListener('keydown', onKey);
            el.removeAttribute('contenteditable');
            el.classList.remove('b-editing');
            editing = null;
            const after = clean(el.textContent);
            if (!keep || !after || after === clean(before)) { el.textContent = before; return; }
            el.textContent = after;
            commit(clean(before), after);
        };
        const onBlur = () => finish(true);
        const onKey = (event) => {
            if (event.key === 'Enter' && !event.shiftKey) { event.preventDefault(); el.blur(); }
            if (event.key === 'Escape') { event.preventDefault(); finish(false); }
        };
        el.addEventListener('blur', onBlur);
        el.addEventListener('keydown', onKey);
    };

    document.addEventListener('click', (event) => {
        const target = event.target;
        if (editing && editing.contains(target)) return;
        event.preventDefault();
        event.stopPropagation();

        const act = target.closest('.b-tool button');
        if (act) { if (hovered) send({ type: 'action', action: act.dataset.act, key: keyOf(hovered) }); return; }
        if (tool.contains(target) || !main.contains(target)) return;

        const block = blockOf(target);
        if (block) send({ type: 'select', key: keyOf(block) });

        // A section added in the builder: its marked texts are edited in place.
        if (block?.dataset.bsec) {
            const field = target.closest('[data-bf]');
            if (field) edit(field, (from, to) => send({ type: 'field', id: block.dataset.bsec, field: field.dataset.bf, value: to }));
            return;
        }
        if (custom || target.closest('[wire\\:id], [x-text], form')) return;
        if (target.tagName === 'IMG') return send({ type: 'image', from: target.getAttribute('src') });

        // Built-in text: simple elements are edited in place, mixed ones in the side panel.
        if (target.children.length === 0 && clean(target.textContent) && !target.closest('button, select, svg')) {
            return edit(target, (from, to) => send({ type: 'textEdit', from, to }));
        }
        let node = null;
        const range = document.caretRangeFromPoint ? document.caretRangeFromPoint(event.clientX, event.clientY) : null;
        if (range && range.startContainer.nodeType === 3) node = range.startContainer;
        if (!node || !node.data.trim()) node = [...target.childNodes].find((n) => n.nodeType === 3 && n.data.trim());
        if (node && node.data.trim()) return send({ type: 'text', from: clean(node.data) });

        const photo = target.closest('section')?.querySelector(':scope > img');
        if (photo) send({ type: 'image', from: photo.getAttribute('src') });
    }, true);

    window.addEventListener('message', (event) => {
        if (event.origin !== location.origin || event.data?.src !== 'page-builder-host') return;
        if (event.data.type === 'hello') return report();
        document.querySelectorAll('.b-selected').forEach((el) => el.classList.remove('b-selected'));
        const key = String(event.data.key || '');
        const el = key.startsWith('s:') ? document.querySelector('[data-bsec="' + key.slice(2) + '"]') : main.querySelector(':scope > [data-bn="' + key.slice(2) + '"]');
        if (el) {
            el.classList.add('b-selected');
            if (event.data.scroll !== false) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
})();
</script>
