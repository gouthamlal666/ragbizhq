<?php

namespace App\Livewire\Admin;

use App\Models\SeoPage;
use App\Support\PageBuilder;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * The visual page builder. Every change is stored as a draft and shown in the preview at once;
 * visitors only see it after Save. Things on the page are addressed by key: "b:3" is the third
 * built-in section, "s:ab12cd34" a section added here.
 */
#[Layout('components.layouts.builder')]
#[Title('Page builder')]
class Builder extends Component
{
    use WithFileUploads;

    public SeoPage $page;

    public array $sections = [];

    public array $overrides = [];

    /** Built-in sections removed from the page, by number. */
    public array $hidden = [];

    public array $order = [];

    public array $styles = [];

    /** Built-in sections found on the page, reported by the preview: [n, title, cta]. */
    public array $builtins = [];

    public ?string $sel = null;

    /** Where the next added section goes: right after this key. */
    public ?string $insertAfter = null;

    /** A text or image on a built-in page that the admin clicked: [kind, from, to]. */
    public ?array $pick = null;

    public string $editTab = 'content';

    public bool $dirty = false;

    public $upload = null;

    public string $uploadTarget = '';

    public function mount(SeoPage $page): void
    {
        abort_if($page->key === 'tour', 404); // the 360 View has its own screen
        $this->page = $page;
        $this->load();
    }

    private function load(): void
    {
        $content = $this->page->builderContent(true);
        $this->sections = PageBuilder::clean($content['sections']);
        $this->overrides = array_values($content['overrides']);
        $this->hidden = array_values(array_map('intval', $content['hidden']));
        $this->order = array_values(array_map('strval', (array) $content['order']));
        $this->styles = PageBuilder::cleanStyles((array) $content['styles']);
        $this->dirty = $this->page->hasUnpublishedChanges();
    }

    private function state(): array
    {
        $ids = array_map(fn ($s) => 's:'.$s['id'], $this->sections);
        $alive = fn (string $key) => str_starts_with($key, 'b:') || in_array($key, $ids, true);

        return [
            'sections' => PageBuilder::clean($this->sections),
            'overrides' => array_values($this->overrides),
            'hidden' => array_values($this->hidden),
            'order' => array_values(array_filter($this->order, $alive)),
            'styles' => array_filter(PageBuilder::cleanStyles($this->styles), $alive, ARRAY_FILTER_USE_KEY),
        ];
    }

    private function persist(bool $refresh = true): void
    {
        SeoPage::withoutTimestamps(fn () => $this->page->update(['draft' => $this->state()]));
        $this->dirty = true;
        $refresh && $this->dispatch('builder-refresh');
    }

    private function index(?string $id): ?int
    {
        foreach ($this->sections as $i => $section) {
            if ($section['id'] === $id) {
                return $i;
            }
        }

        return null;
    }

    private function sectionOf(?string $key): ?int
    {
        return $key !== null && str_starts_with($key, 's:') ? $this->index(substr($key, 2)) : null;
    }

    /** Everything on the page, in page order. */
    public function keys(): array
    {
        $ids = array_map(fn ($s) => $s['id'], $this->sections);
        if ($this->page->isCustom()) {
            return array_map(fn ($id) => 's:'.$id, $ids);
        }
        $cta = collect($this->builtins)->firstWhere('cta', true)['n'] ?? null;

        return PageBuilder::resolveOrder($this->order, array_column($this->builtins, 'n'), $cta, $ids);
    }

    private function applyOrder(array $keys): void
    {
        if ($this->page->isCustom()) {
            $position = array_flip($keys);
            usort($this->sections, fn ($a, $b) => ($position['s:'.$a['id']] ?? 999) <=> ($position['s:'.$b['id']] ?? 999));
        } else {
            $this->order = array_values($keys);
        }
    }

    public function updated(string $name): void
    {
        if (str_starts_with($name, 'sections.') || str_starts_with($name, 'styles.')) {
            $this->persist();
        }
    }

    // ----- selection -----

    public function select(?string $key): void
    {
        $this->sel = $key !== null && in_array($key, $this->keys(), true) ? $key : null;
        $this->pick = null;
        $this->insertAfter = null;
        $this->editTab = 'content';
    }

    public function setBuiltins(array $list): void
    {
        $this->builtins = array_slice(array_map(fn ($b) => ['n' => (int) ($b['n'] ?? 0), 'title' => Str::limit((string) ($b['title'] ?? 'Section'), 60), 'cta' => (bool) ($b['cta'] ?? false)], $list), 0, 60);
    }

    public function startAdd(?string $after = null): void
    {
        $this->insertAfter = $after;
        $this->sel = $this->pick = null;
    }

    // ----- sections -----

    public function add(string $type, ?string $after = null): void
    {
        abort_unless(isset(PageBuilder::TYPES[$type]), 404);
        $after ??= $this->insertAfter ?? $this->sel;
        $keys = $this->keys();
        $section = PageBuilder::blank($type);
        $this->sections[] = $section;
        $key = 's:'.$section['id'];

        $at = $after === null ? false : array_search($after, $keys, true);
        if ($at !== false) {
            array_splice($keys, $at + 1, 0, [$key]);
            $this->applyOrder($keys);
        } elseif ($this->order) {
            $this->applyOrder($this->keys());
        }

        $this->select($key);
        $this->persist();
    }

    public function moveKey(string $key, int $direction): void
    {
        $keys = $this->keys();
        $i = array_search($key, $keys, true);
        $j = $i === false ? null : $i + ($direction < 0 ? -1 : 1);
        if ($i === false || ! isset($keys[$j])) {
            return;
        }
        [$keys[$i], $keys[$j]] = [$keys[$j], $keys[$i]];
        $this->applyOrder($keys);
        $this->persist();
    }

    /** A new order from dragging in the navigator. Unknown keys are ignored, missing ones keep their place at the end. */
    public function reorder(array $keys): void
    {
        $current = $this->keys();
        $keys = array_values(array_unique(array_intersect(array_map('strval', $keys), $current)));
        $this->applyOrder([...$keys, ...array_diff($current, $keys)]);
        $this->persist();
    }

    public function duplicate(string $key): void
    {
        if (($i = $this->sectionOf($key)) === null) {
            return;
        }
        $copy = $this->sections[$i];
        $copy['id'] = Str::lower(Str::random(8));
        $keys = $this->keys();
        $this->sections[] = $copy;
        array_splice($keys, array_search($key, $keys, true) + 1, 0, ['s:'.$copy['id']]);
        $this->applyOrder($keys);
        if (isset($this->styles[$key])) {
            $this->styles['s:'.$copy['id']] = $this->styles[$key];
        }
        $this->select('s:'.$copy['id']);
        $this->persist();
    }

    /** Hide or show an added section; remove or restore a built-in one. */
    public function toggleKey(string $key): void
    {
        if (($i = $this->sectionOf($key)) !== null) {
            $this->sections[$i]['hidden'] = ! $this->sections[$i]['hidden'];
        } elseif (preg_match('/^b:(\d+)$/', $key, $m) && ! $this->page->isCustom()) {
            $n = (int) $m[1];
            if (! in_array($n, array_column($this->builtins, 'n'), true)) {
                return;
            }
            $this->hidden = in_array($n, $this->hidden, true) ? array_values(array_diff($this->hidden, [$n])) : [...$this->hidden, $n];
        } else {
            return;
        }
        $this->persist();
    }

    public function removeKey(string $key): void
    {
        if (($i = $this->sectionOf($key)) !== null) {
            array_splice($this->sections, $i, 1);
            $this->order = array_values(array_diff($this->order, [$key]));
            unset($this->styles[$key]);
            $this->sel = null;
            $this->persist();
        } elseif (preg_match('/^b:(\d+)$/', $key, $m) && ! in_array((int) $m[1], $this->hidden, true)) {
            $this->toggleKey($key);
        }
    }

    public function addItem(string $id, string $field): void
    {
        $i = $this->index($id);
        $def = $i === null ? null : (PageBuilder::TYPES[$this->sections[$i]['type']]['fields'][$field] ?? null);
        if (! $def || $def[1] !== 'items' || count($this->sections[$i]['data'][$field]) >= 30) {
            return;
        }
        $this->sections[$i]['data'][$field][] = array_fill_keys(array_keys($def[2]), '');
        $this->persist();
    }

    public function removeItem(string $id, string $field, int $row): void
    {
        if (($i = $this->index($id)) !== null && isset($this->sections[$i]['data'][$field][$row])) {
            array_splice($this->sections[$i]['data'][$field], $row, 1);
            $this->persist();
        }
    }

    public function moveItem(string $id, string $field, int $row, int $direction): void
    {
        $i = $this->index($id);
        $to = $row + ($direction < 0 ? -1 : 1);
        if ($i !== null && isset($this->sections[$i]['data'][$field][$row], $this->sections[$i]['data'][$field][$to])) {
            $rows = &$this->sections[$i]['data'][$field];
            [$rows[$row], $rows[$to]] = [$rows[$to], $rows[$row]];
            $this->persist();
        }
    }

    /** Text typed directly onto an added section in the preview. The preview already shows it, so it is not reloaded. */
    public function setField(string $id, string $field, string $value): void
    {
        $i = $this->index($id);
        if ($i === null || ! preg_match('/^[a-z_]+(\.\d+\.[a-z_]+)?$/', $field) || ! Arr::has($this->sections[$i]['data'], $field) || is_array(Arr::get($this->sections[$i]['data'], $field))) {
            return;
        }
        Arr::set($this->sections[$i]['data'], $field, Str::limit(trim($value), 2000, ''));
        $this->persist(false);
    }

    public function resetStyle(string $key): void
    {
        unset($this->styles[$key]);
        $this->persist();
    }

    // ----- built-in pages: text and images -----

    private function originalOf(string $kind, string $shown): string
    {
        foreach ($this->overrides as $o) {
            if ($o['kind'] === $kind && $o['to'] === $shown) {
                return $o['from'];
            }
        }

        return $shown;
    }

    private function override(string $kind, string $from, string $to): void
    {
        $this->overrides = array_values(array_filter($this->overrides, fn ($o) => ! ($o['kind'] === $kind && $o['from'] === $from)));
        if ($to !== '' && $to !== $from) {
            $this->overrides[] = ['kind' => $kind, 'from' => $from, 'to' => $to];
        }
    }

    /** Text typed directly onto a built-in page in the preview. */
    public function inlineText(string $from, string $to): void
    {
        $from = trim(preg_replace('/\s+/u', ' ', $from));
        $to = trim(preg_replace('/\s+/u', ' ', $to));
        if ($from === '' || $to === '' || mb_strlen($to) > 5000 || $this->page->isCustom()) {
            return;
        }
        $this->override('text', $this->originalOf('text', $from), $to);
        $this->persist(false);
    }

    public function pickText(string $from): void
    {
        $from = trim(preg_replace('/\s+/u', ' ', $from));
        if ($from === '' || $this->page->isCustom()) {
            return;
        }
        $this->pick = ['kind' => 'text', 'from' => $this->originalOf('text', $from), 'to' => $from];
    }

    public function pickImage(string $from): void
    {
        if ($from === '' || $this->page->isCustom()) {
            return;
        }
        $this->pick = ['kind' => 'image', 'from' => $this->originalOf('image', $from), 'to' => $from];
    }

    public function applyPick(): void
    {
        if (! $this->pick) {
            return;
        }
        $this->resetErrorBag('pick.to');
        $kind = $this->pick['kind'];
        $to = trim((string) $this->pick['to']);

        if ($kind === 'image' && ! preg_match('#^(/|https://)#', $to)) {
            $this->addError('pick.to', 'Upload a photo, or use a path starting with / or an https link.');

            return;
        }
        if (mb_strlen($to) > 5000) {
            $this->addError('pick.to', 'That is too long.');

            return;
        }

        $this->override($kind, $this->pick['from'], $to);
        $this->pick = null;
        $this->persist();
    }

    public function removeOverride(int $k): void
    {
        if (isset($this->overrides[$k])) {
            array_splice($this->overrides, $k, 1);
            $this->pick = null;
            $this->persist();
        }
    }

    // ----- uploads -----

    public function updatedUpload(): void
    {
        $this->validate(['upload' => 'image|mimes:jpg,jpeg,png,webp|max:6144'], ['upload.max' => 'The photo must be 6 MB or smaller.']);
        $url = '/storage/'.$this->upload->store('pages', 'public');
        $this->upload = null;

        if ($this->uploadTarget === 'pick' && $this->pick) {
            $this->pick['to'] = $url;

            return;
        }
        if (preg_match('/^\d+\.data\.[a-z_]+(\.\d+\.[a-z_]+)?$/', $this->uploadTarget) && Arr::has($this->sections, $this->uploadTarget)) {
            Arr::set($this->sections, $this->uploadTarget, $url);
            $this->persist();
        }
    }

    // ----- save -----

    public function save(bool $publish = false): void
    {
        $data = ['content' => $this->state(), 'draft' => null];
        if ($publish && $this->page->isCustom()) {
            $data['status'] = 'published';
        }
        $this->page->update($data);
        $this->dirty = false;
        $this->dispatch('toast', message: $publish ? 'Page published' : 'Saved. The live page is updated.');
    }

    public function discard(): void
    {
        SeoPage::withoutTimestamps(fn () => $this->page->update(['draft' => null]));
        $this->page->refresh();
        $this->sel = $this->pick = $this->insertAfter = null;
        $this->load();
        $this->dispatch('builder-refresh');
        $this->dispatch('toast', message: 'Changes discarded');
    }

    public function render()
    {
        $titles = collect($this->builtins)->keyBy('n');
        $items = [];
        foreach ($this->keys() as $key) {
            if (($i = $this->sectionOf($key)) !== null) {
                $s = $this->sections[$i];
                $items[] = ['key' => $key, 'custom' => true, 'title' => PageBuilder::title($s), 'sub' => PageBuilder::TYPES[$s['type']]['label'], 'icon' => PageBuilder::TYPES[$s['type']]['icon'], 'off' => $s['hidden']];
            } elseif ($b = $titles->get((int) substr($key, 2))) {
                $items[] = ['key' => $key, 'custom' => false, 'title' => $b['title'], 'sub' => 'Built-in section', 'icon' => 'lock', 'off' => in_array($b['n'], $this->hidden, true)];
            }
        }

        return view('livewire.admin.builder', [
            'types' => PageBuilder::TYPES,
            'items' => $items,
            'photos' => collect(glob(public_path('images/space/*.jpg')))->map(fn ($f) => '/images/space/'.basename($f))->all(),
        ]);
    }
}
