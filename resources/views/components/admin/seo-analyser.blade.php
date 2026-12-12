{{-- Reads a page the way Google would and scores it. Runs in the admin's browser so it sees the finished page. --}}
@once
<script>
window.seoAnalyse = function (html, page) {
    const doc = new DOMParser().parseFromString(html, 'text/html');
    const main = doc.querySelector('#main') || doc.body;
    const meta = (selector) => (doc.querySelector(selector)?.getAttribute('content') || '').trim();
    const title = (doc.querySelector('title')?.textContent || '').trim();
    const description = meta('meta[name="description"]');
    const robots = meta('meta[name="robots"]');
    const text = (main.textContent || '').replace(/\s+/g, ' ').trim();
    const words = text ? text.split(' ').length : 0;
    const headings = [...main.querySelectorAll('h1, h2, h3')].map((h) => ({ level: Number(h.tagName[1]), text: h.textContent.replace(/\s+/g, ' ').trim() })).filter((h) => h.text);
    const h1 = headings.filter((h) => h.level === 1);
    const images = [...main.querySelectorAll('img')];
    const noAlt = images.filter((img) => !img.hasAttribute('alt')).length;
    const internal = [...main.querySelectorAll('a[href^="/"]')].filter((a) => !a.getAttribute('href').startsWith('//')).length;
    const keyword = (page.keyword || '').trim().toLowerCase();
    const has = (value) => keyword && String(value).toLowerCase().includes(keyword);
    const checks = [];
    const add = (ok, level, good, bad) => checks.push({ ok, level: ok ? 'pass' : level, text: ok ? good : bad });

    add(title.length > 0, 'error', 'The page has an SEO title.', 'The page has no SEO title.');
    if (title) add(title.length >= 30 && title.length <= 65, 'warning', 'The title length is good (' + title.length + ' characters).', 'The title is ' + title.length + ' characters. Aim for 30 to 65.');
    add(description.length > 0, 'error', 'The page has a meta description.', 'The page has no meta description.');
    if (description) add(description.length >= 70 && description.length <= 160, 'warning', 'The description length is good (' + description.length + ' characters).', 'The description is ' + description.length + ' characters. Aim for 70 to 160.');
    add(h1.length === 1, 'error', 'The page has exactly one H1 heading.', h1.length ? 'The page has ' + h1.length + ' H1 headings. Use one.' : 'The page has no H1 heading.');
    add(words >= 300, 'warning', 'The page has enough text (' + words + ' words).', 'The page has only ' + words + ' words. Aim for 300 or more.');
    add(noAlt === 0, 'warning', 'Every image has alt text set.', noAlt + ' image' + (noAlt === 1 ? ' has' : 's have') + ' no alt text.');
    add(!!doc.querySelector('link[rel="canonical"]'), 'warning', 'A canonical URL is set.', 'No canonical URL is set.');
    add(!/noindex/i.test(robots), 'warning', 'Search engines may index this page.', 'This page is set to noindex, so Google will not list it.');
    add(!!meta('meta[property="og:image"]'), 'warning', 'A social sharing image is set.', 'No social sharing image is set.');
    add(internal >= 2, 'warning', 'The page links to other pages on the site.', 'Add at least two links to other pages on the site.');
    add(!!doc.querySelector('script[type="application/ld+json"]'), 'warning', 'Structured data is present.', 'No structured data found.');
    if (!keyword) {
        add(false, 'warning', '', 'No focus keyword yet. Add one to check how well the page targets it.');
    } else {
        add(has(title), 'warning', 'The focus keyword is in the title.', 'The focus keyword is not in the title.');
        add(has(description), 'warning', 'The focus keyword is in the description.', 'The focus keyword is not in the description.');
        add(h1.some((h) => has(h.text)), 'warning', 'The focus keyword is in the H1.', 'The focus keyword is not in the H1.');
        add(has(text.split(' ').slice(0, 150).join(' ')), 'warning', 'The focus keyword appears early in the text.', 'The focus keyword does not appear in the first 150 words.');
        if (page.path !== '/') add(String(page.path).toLowerCase().includes(keyword.replace(/\s+/g, '-')), 'warning', 'The focus keyword is in the URL.', 'The focus keyword is not in the URL.');
    }

    const errors = checks.filter((c) => c.level === 'error').length;
    const warnings = checks.filter((c) => c.level === 'warning').length;

    return { score: Math.max(0, 100 - errors * 15 - warnings * 3), errors, warnings, checks, headings, words, title, description };
};
window.seoFetch = async function (page) {
    const response = await fetch(page.path + (page.path.includes('?') ? '&' : '?') + 'seo_check=' + Date.now(), { headers: { Accept: 'text/html' } });
    if (!response.ok) throw new Error('The page answered with status ' + response.status + '.');

    return window.seoAnalyse(await response.text(), page);
};
</script>
@endonce
