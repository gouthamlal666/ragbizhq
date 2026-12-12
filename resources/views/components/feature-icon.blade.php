@props(['text' => '', 'fallback' => 'sparkle'])
@php
    // First matching keyword wins, so the more specific words come first.
    $map = [
        'wi-fi|wifi|internet' => 'wifi',
        'visa' => 'id',
        'bank' => 'bank',
        'tax' => 'percent',
        'legal|framework' => 'scale',
        'licen' => 'doc',
        'consult' => 'chat',
        'ownership' => 'key',
        'trade anywhere|ifza|meydan|rakez|hamriyah|jafza|free zone' => 'globe',
        'meeting|boardroom' => 'users',
        'mail|courier' => 'mail',
        'reception' => 'heart',
        'phone booth|call' => 'phone',
        'café|cafe|pantry|lounge|coffee' => 'coffee',
        'event|wellness|community' => 'calendar',
        '24/7|access' => 'clock',
        'lock|cabin' => 'lock',
        'address|location|sheikh zayed' => 'pin',
        'move|grow' => 'arrow',
        'desk|seat|furni' => 'monitor',
        'office' => 'building',
    ];
    $icon = $fallback;
    foreach ($map as $words => $name) {
        if (preg_match('/'.str_replace('/', '\/', $words).'/iu', $text)) { $icon = $name; break; }
    }
@endphp
<x-icon :name="$icon" {{ $attributes }} />
