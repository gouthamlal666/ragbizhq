<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * The section types the page builder offers, and the helpers that put builder content into a page.
 *
 * A field is [label, kind]. Kinds: text, textarea, html, image, url, select:a|b|c, items (a repeatable group).
 */
class PageBuilder
{
    public const TYPES = [
        'hero' => [
            'label' => 'Banner', 'icon' => 'home', 'hint' => 'Photo banner with the page heading',
            'fields' => ['eyebrow' => ['Small label', 'text'], 'title' => ['Heading', 'text'], 'text' => ['Text', 'textarea'], 'image' => ['Background photo', 'image'], 'button' => ['Button text', 'text'], 'link' => ['Button link (empty opens the enquiry popup)', 'url']],
            'defaults' => ['eyebrow' => 'RAG Biz HQ', 'title' => 'Your page heading', 'text' => 'A short line that says what this page is about.', 'image' => '/images/space/corridor.jpg', 'button' => 'Book a free tour', 'link' => ''],
        ],
        'text' => [
            'label' => 'Text', 'icon' => 'doc', 'hint' => 'Heading with paragraphs',
            'fields' => ['eyebrow' => ['Small label', 'text'], 'heading' => ['Heading', 'text'], 'body' => ['Text (HTML allowed)', 'html'], 'tone' => ['Background', 'select:white|grey|navy'], 'align' => ['Alignment', 'select:left|center']],
            'defaults' => ['eyebrow' => '', 'heading' => 'A clear heading', 'body' => '<p>Write your text here. You can use <strong>bold</strong>, links and lists.</p>', 'tone' => 'white', 'align' => 'left'],
        ],
        'split' => [
            'label' => 'Photo and text', 'icon' => 'building', 'hint' => 'Photo on one side, text on the other',
            'fields' => ['eyebrow' => ['Small label', 'text'], 'heading' => ['Heading', 'text'], 'body' => ['Text (HTML allowed)', 'html'], 'image' => ['Photo', 'image'], 'side' => ['Photo side', 'select:right|left'], 'button' => ['Button text', 'text'], 'link' => ['Button link (empty opens the enquiry popup)', 'url']],
            'defaults' => ['eyebrow' => 'About', 'heading' => 'Tell your story', 'body' => '<p>Describe the space, the service or the offer.</p>', 'image' => '/images/space/lounge.jpg', 'side' => 'right', 'button' => '', 'link' => ''],
        ],
        'cards' => [
            'label' => 'Cards', 'icon' => 'star', 'hint' => 'A grid of short cards',
            'fields' => ['eyebrow' => ['Small label', 'text'], 'heading' => ['Heading', 'text'], 'intro' => ['Intro text', 'textarea'], 'tone' => ['Background', 'select:white|grey|navy'], 'items' => ['Cards', 'items', ['title' => ['Title', 'text'], 'text' => ['Text', 'textarea']]]],
            'defaults' => ['eyebrow' => 'Why us', 'heading' => 'Three good reasons', 'intro' => '', 'tone' => 'grey', 'items' => [['title' => 'First reason', 'text' => 'Say it in a sentence.'], ['title' => 'Second reason', 'text' => 'Say it in a sentence.'], ['title' => 'Third reason', 'text' => 'Say it in a sentence.']]],
        ],
        'features' => [
            'label' => 'Feature list', 'icon' => 'sparkle', 'hint' => 'List with icons beside a photo',
            'fields' => ['eyebrow' => ['Small label', 'text'], 'heading' => ['Heading', 'text'], 'image' => ['Photo', 'image'], 'items' => ['List items', 'items', ['text' => ['Text', 'text']]]],
            'defaults' => ['eyebrow' => 'Included', 'heading' => 'What you get', 'image' => '/images/space/reception.jpg', 'items' => [['text' => 'Furniture and fast Wi-Fi'], ['text' => 'Meeting rooms for client meetings'], ['text' => '24/7 access']]],
        ],
        'stats' => [
            'label' => 'Numbers', 'icon' => 'calc', 'hint' => 'A navy band of key figures',
            'fields' => ['items' => ['Numbers', 'items', ['value' => ['Number', 'text'], 'label' => ['Label', 'text']]]],
            'defaults' => ['items' => [['value' => '9,500+', 'label' => 'Clients served'], ['value' => '2013', 'label' => 'Serving since'], ['value' => '24/7', 'label' => 'Access']]],
        ],
        'gallery' => [
            'label' => 'Gallery', 'icon' => 'play', 'hint' => 'A grid of photos',
            'fields' => ['eyebrow' => ['Small label', 'text'], 'heading' => ['Heading', 'text'], 'items' => ['Photos', 'items', ['image' => ['Photo', 'image'], 'caption' => ['Caption', 'text']]]],
            'defaults' => ['eyebrow' => 'Gallery', 'heading' => 'Take a look inside', 'items' => [['image' => '/images/space/reception.jpg', 'caption' => 'Reception'], ['image' => '/images/space/lounge.jpg', 'caption' => 'Lounge'], ['image' => '/images/space/cafe.jpg', 'caption' => 'Café']]],
        ],
        'faq' => [
            'label' => 'FAQs', 'icon' => 'question', 'hint' => 'Questions and answers, with Google FAQ markup',
            'fields' => ['eyebrow' => ['Small label', 'text'], 'heading' => ['Heading', 'text'], 'items' => ['Questions', 'items', ['question' => ['Question', 'text'], 'answer' => ['Answer', 'textarea']]]],
            'defaults' => ['eyebrow' => 'FAQs', 'heading' => 'Questions people ask', 'items' => [['question' => 'A question?', 'answer' => 'The answer.']]],
        ],
        'cta' => [
            'label' => 'Call to action', 'icon' => 'phone', 'hint' => 'Photo band with an enquiry button',
            'fields' => ['title' => ['Heading', 'text'], 'text' => ['Text', 'textarea'], 'button' => ['Button text', 'text'], 'image' => ['Background photo', 'image']],
            'defaults' => ['title' => 'Book a free tour', 'text' => 'See the offices in person and get a written quote for your team.', 'button' => 'Book a free tour', 'image' => '/images/space/corridor.jpg'],
        ],
        'html' => [
            'label' => 'Custom HTML', 'icon' => 'cog', 'hint' => 'Paste your own HTML or an embed code',
            'fields' => ['html' => ['HTML', 'html']],
            'defaults' => ['html' => '<div class="container-site py-16"><p>Your HTML here.</p></div>'],
        ],
    ];

    public static function blank(string $type): array
    {
        return ['id' => Str::lower(Str::random(8)), 'type' => $type, 'hidden' => false, 'data' => self::TYPES[$type]['defaults']];
    }

    /** A short name for the structure list: the section's own heading when it has one. */
    public static function title(array $section): string
    {
        $data = $section['data'] ?? [];
        $text = trim(strip_tags((string) ($data['title'] ?? $data['heading'] ?? '')));

        return $text !== '' ? Str::limit($text, 46) : (self::TYPES[$section['type']]['label'] ?? 'Section');
    }

    /** Keep only known section types and known fields, so stored content always matches the templates. */
    public static function clean(array $sections): array
    {
        $out = [];
        foreach ($sections as $section) {
            $type = $section['type'] ?? null;
            if (! isset(self::TYPES[$type])) {
                continue;
            }
            $data = [];
            foreach (self::TYPES[$type]['fields'] as $key => $field) {
                $value = $section['data'][$key] ?? self::TYPES[$type]['defaults'][$key];
                if ($field[1] === 'items') {
                    $rows = [];
                    foreach (is_array($value) ? $value : [] as $row) {
                        $rows[] = array_map(fn ($k) => (string) ($row[$k] ?? ''), array_combine(array_keys($field[2]), array_keys($field[2])));
                    }
                    $value = $rows;
                } else {
                    $value = (string) $value;
                }
                $data[$key] = $value;
            }
            $out[] = ['id' => (string) ($section['id'] ?? Str::lower(Str::random(8))), 'type' => $type, 'hidden' => (bool) ($section['hidden'] ?? false), 'data' => $data];
        }

        return $out;
    }

    private static function normalise(string $text): string
    {
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    }

    /**
     * Apply text and image edits made in the builder to a built-in page.
     * Text is matched against whole runs of text between tags, never inside tags, scripts or styles.
     */
    public static function applyOverrides(string $html, array $overrides): string
    {
        $text = $images = [];
        foreach ($overrides as $o) {
            if (($o['kind'] ?? '') === 'text' && self::normalise((string) $o['from']) !== '') {
                $text[self::normalise((string) $o['from'])] = (string) $o['to'];
            } elseif (($o['kind'] ?? '') === 'image') {
                $images['src="'.e($o['from']).'"'] = 'src="'.e($o['to']).'"';
            }
        }

        if ($images) {
            $html = strtr($html, $images);
        }
        if (! $text) {
            return $html;
        }

        // Only the page body between <main> and </main> is editable.
        $start = stripos($html, '<main');
        $end = strripos($html, '</main>');
        if ($start === false || $end === false) {
            return $html;
        }
        $main = substr($html, $start, $end - $start);

        $parts = preg_split('~(<!--.*?-->|<script\b.*?</script>|<style\b.*?</style>|<(?:"[^"]*"|\'[^\']*\'|[^\'">])*>)~is', $main, -1, PREG_SPLIT_DELIM_CAPTURE);
        if ($parts === false) {
            return $html;
        }
        foreach ($parts as $i => $part) {
            if ($i % 2 === 1 || trim($part) === '') {
                continue;
            }
            $key = self::normalise($part);
            if (isset($text[$key])) {
                preg_match('/^(\s*).*?(\s*)$/su', $part, $m);
                $parts[$i] = $m[1].e($text[$key]).$m[2];
            }
        }

        return substr($html, 0, $start).implode('', $parts).substr($html, $end);
    }

    /** Put extra builder sections on a built-in page that has no custom layout: above its closing call-to-action band. */
    public static function injectSections(string $html, string $sectionsHtml): string
    {
        if (trim($sectionsHtml) === '') {
            return $html;
        }
        $marker = strrpos($html, '<!--cta-band-->');
        $at = $marker !== false ? $marker : strripos($html, '</main>');

        return $at === false ? $html : substr($html, 0, $at).$sectionsHtml.substr($html, $at);
    }

    /**
     * The order of everything on a built-in page, as keys: "b:3" is the third built-in section, "s:ab12" a section added in the builder.
     * Without a saved order, added sections sit above the closing call-to-action band.
     */
    public static function resolveOrder(array $order, array $builtins, ?int $cta, array $sectionIds): array
    {
        $b = array_map(fn ($n) => 'b:'.(int) $n, $builtins);
        $s = array_map(fn ($id) => 's:'.$id, $sectionIds);
        $out = array_values(array_unique(array_intersect(array_map('strval', $order), [...$b, ...$s])));
        $ctaKey = $cta ? 'b:'.$cta : null;

        if (! $out) {
            foreach ($b as $key) {
                if ($key === $ctaKey) {
                    array_push($out, ...$s);
                }
                $out[] = $key;
            }

            return $ctaKey && in_array($ctaKey, $b, true) ? $out : [...$out, ...$s];
        }

        $out = [...$out, ...array_diff($b, $out)];
        $missing = array_values(array_diff($s, $out));
        $at = $ctaKey === null ? false : array_search($ctaKey, $out, true);
        array_splice($out, $at === false ? count($out) : $at, 0, $missing);

        return $out;
    }

    /**
     * Rebuild the body of a built-in page: numbers its sections, drops the removed ones, and puts
     * built-in and added sections in the saved order. $render turns one added section into HTML.
     */
    public static function compose(string $html, array $content, array $sections, callable $render, bool $preview = false): string
    {
        $start = stripos($html, '<main');
        $open = $start === false ? false : strpos($html, '>', $start);
        $end = strripos($html, '</main>');
        if ($open === false || $end === false || $end < $open) {
            return $html;
        }

        $doc = \Dom\HTMLDocument::createFromString('<!DOCTYPE html><html><body><main>'.substr($html, $open + 1, $end - $open - 1).'</main></body></html>', LIBXML_NOERROR, 'UTF-8');
        $main = $doc->querySelector('main');
        if (! $main) {
            return $html;
        }

        $hidden = array_map('intval', $content['hidden'] ?? []);
        $groups = [];
        $lead = '';
        $n = 0;
        $cta = null;
        $ctaNext = false;
        foreach ($main->childNodes as $node) {
            if ($node instanceof \Dom\Comment && trim((string) $node->data) === 'cta-band') {
                $ctaNext = true;
            } elseif (! $node instanceof \Dom\Element || in_array($node->localName, ['script', 'style', 'template'], true)) {
                $lead .= $doc->saveHtml($node);
            } else {
                $n++;
                if ($ctaNext) {
                    $cta = $n;
                    $ctaNext = false;
                }
                $isHidden = in_array($n, $hidden, true);
                if ($isHidden && ! $preview) {
                    $groups[$n] = $lead; // keeps any script that sat before it
                } else {
                    $node->setAttribute('data-bn', (string) $n);
                    if ($preview && $n === $cta) {
                        $node->setAttribute('data-bcta', '1');
                    }
                    if ($isHidden) {
                        $node->setAttribute('data-bhidden', '1');
                    }
                    $groups[$n] = $lead.$doc->saveHtml($node);
                }
                $lead = '';
            }
        }

        $byId = [];
        foreach ($sections as $section) {
            $byId[$section['id']] = $section;
        }

        $body = '';
        foreach (self::resolveOrder((array) ($content['order'] ?? []), array_keys($groups), $cta, array_keys($byId)) as $key) {
            [$kind, $id] = explode(':', $key, 2);
            $body .= $kind === 'b' ? ($groups[(int) $id] ?? '') : $render($byId[$id]);
        }

        return substr($html, 0, $open + 1).$body.$lead.substr($html, $end);
    }

    /** Keep only known style settings with safe values. Keys are "b:3" or "s:ab12". */
    public static function cleanStyles(array $styles): array
    {
        $out = [];
        foreach ($styles as $key => $s) {
            if (! preg_match('/^(b:\d{1,3}|s:[a-z0-9]{4,16})$/', (string) $key) || ! is_array($s)) {
                continue;
            }
            $clean = [];
            foreach (['bg', 'color'] as $c) {
                if (preg_match('/^#[0-9a-fA-F]{6}$/', (string) ($s[$c] ?? ''))) {
                    $clean[$c] = strtolower($s[$c]);
                }
            }
            foreach (['pt', 'pb'] as $p) {
                if (isset($s[$p]) && $s[$p] !== '' && is_numeric($s[$p])) {
                    $clean[$p] = max(0, min(400, (int) $s[$p]));
                }
            }
            if (in_array($s['align'] ?? '', ['left', 'center', 'right'], true)) {
                $clean['align'] = $s['align'];
            }
            foreach (['hide_desktop', 'hide_tablet', 'hide_mobile'] as $flag) {
                if (! empty($s[$flag])) {
                    $clean[$flag] = true;
                }
            }
            if ($clean) {
                $out[$key] = $clean;
            }
        }

        return $out;
    }

    /** The stylesheet for the style settings made in the builder. */
    public static function styleCss(array $styles): string
    {
        $css = '';
        foreach (self::cleanStyles($styles) as $key => $s) {
            [$kind, $id] = explode(':', $key, 2);
            $sel = $kind === 'b' ? '#main>[data-bn="'.$id.'"]' : '[data-bsec="'.$id.'"]';
            $rules = '';
            isset($s['bg']) && $rules .= 'background-color:'.$s['bg'].'!important;';
            isset($s['pt']) && $rules .= 'padding-top:'.$s['pt'].'px!important;';
            isset($s['pb']) && $rules .= 'padding-bottom:'.$s['pb'].'px!important;';
            isset($s['align']) && $rules .= 'text-align:'.$s['align'].'!important;';
            $rules !== '' && $css .= $sel.'{'.$rules.'}';
            isset($s['color']) && $css .= $sel.','.$sel.' :is(h1,h2,h3,h4,p,li,blockquote){color:'.$s['color'].'!important}';
            ! empty($s['hide_desktop']) && $css .= '@media(min-width:1024px){'.$sel.'{display:none!important}}';
            ! empty($s['hide_tablet']) && $css .= '@media(min-width:768px) and (max-width:1023.98px){'.$sel.'{display:none!important}}';
            ! empty($s['hide_mobile']) && $css .= '@media(max-width:767.98px){'.$sel.'{display:none!important}}';
        }

        return $css;
    }
}
