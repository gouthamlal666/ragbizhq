@props(['source' => 'tour', 'title' => 'Book a free tour'])
<button type="button" x-data @click="$dispatch('open-tour', { source: '{{ $source }}', title: '{{ $title }}' })" {{ $attributes }}>{{ $slot }}</button>
