@props(['status'])
@php $styles = ['new' => 'bg-amber-100 text-amber-800', 'contacted' => 'bg-sky-100 text-sky-800', 'closed' => 'bg-slate-200 text-slate-600']; @endphp
<span class="a-badge {{ $styles[$status] ?? $styles['closed'] }}">{{ \App\Models\Enquiry::STATUSES[$status] ?? $status }}</span>
