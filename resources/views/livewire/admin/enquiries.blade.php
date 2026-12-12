<div>
    <div class="mb-5 flex flex-wrap items-center gap-3">
        <div class="flex rounded-lg border border-slate-300 bg-white p-1 text-sm font-semibold">
            <button wire:click="$set('status', '')" class="cursor-pointer rounded-md px-3 py-1.5 {{ $status === '' ? 'bg-navy-900 text-white' : 'text-slate-600' }}">All</button>
            @foreach (\App\Models\Enquiry::STATUSES as $key => $label)
                <button wire:click="$set('status', '{{ $key }}')" class="cursor-pointer rounded-md px-3 py-1.5 {{ $status === $key ? 'bg-navy-900 text-white' : 'text-slate-600' }}">{{ $label }} <span class="opacity-60">{{ $counts[$key] ?? 0 }}</span></button>
            @endforeach
        </div>
        <select wire:model.live="source" class="a-input !w-auto" aria-label="Filter by source">
            <option value="">All sources</option>
            @foreach (\App\Models\Enquiry::SOURCES as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach
        </select>
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search name, email, phone, message" class="a-input !w-72" aria-label="Search enquiries">
        <a href="{{ route('admin.enquiries.export', ['search' => $search, 'status' => $status, 'source' => $source]) }}" class="a-btn-light ml-auto">Export CSV</a>
    </div>

    <div class="a-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50"><tr><th class="a-th">Contact</th><th class="a-th">Looking for</th><th class="a-th">Message</th><th class="a-th">Source</th><th class="a-th">Status</th><th class="a-th">Received</th><th class="a-th"></th></tr></thead>
                <tbody class="divide-y divide-slate-100" wire:loading.class="opacity-50">
                    @forelse ($enquiries as $e)
                        <tr wire:key="enq-{{ $e->id }}" class="{{ $e->status === 'new' ? 'bg-amber-50/40' : '' }}">
                            <td class="a-td"><span class="font-semibold text-slate-900">{{ $e->name }}</span><br><span class="text-xs text-slate-500">{{ $e->email }}<br>{{ $e->phone }}</span></td>
                            <td class="a-td">{{ $e->space_type ?: '—' }}@if ($e->team_size)<br><span class="text-xs text-slate-500">Team: {{ $e->team_size }}</span>@endif</td>
                            <td class="a-td max-w-xs"><span class="line-clamp-2 text-slate-600">{{ $e->message ?: '—' }}</span></td>
                            <td class="a-td whitespace-nowrap">{{ \App\Models\Enquiry::SOURCES[$e->source] ?? $e->source }}</td>
                            <td class="a-td"><x-admin.status :status="$e->status" /></td>
                            <td class="a-td whitespace-nowrap text-slate-500">{{ $e->created_at->format('j M Y') }}<br><span class="text-xs">{{ $e->created_at->format('H:i') }}</span></td>
                            <td class="a-td text-right"><button wire:click="open({{ $e->id }})" class="a-btn-light !px-3 !py-1.5 !text-xs">Open</button></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="a-td py-14 text-center text-slate-500">No enquiries match these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-200 px-4 py-3">{{ $enquiries->links() }}</div>
    </div>

    @if ($current)
        <x-admin.modal :title="$current->name" wide>
            <dl class="grid gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
                <div><dt class="a-label">Email</dt><dd>@if ($current->email)<a href="mailto:{{ $current->email }}" class="font-semibold text-navy-700 hover:underline">{{ $current->email }}</a>@else — @endif</dd></div>
                <div><dt class="a-label">Phone</dt><dd>@if ($current->phone)<a href="{{ tel($current->phone) }}" class="font-semibold text-navy-700 hover:underline">{{ $current->phone }}</a>@else — @endif</dd></div>
                <div><dt class="a-label">Company</dt><dd>{{ $current->company ?: '—' }}</dd></div>
                <div><dt class="a-label">Space / team size</dt><dd>{{ $current->space_type ?: '—' }} {{ $current->team_size ? '· '.$current->team_size : '' }}</dd></div>
                <div><dt class="a-label">Source</dt><dd>{{ \App\Models\Enquiry::SOURCES[$current->source] ?? $current->source }}</dd></div>
                <div><dt class="a-label">Received</dt><dd>{{ $current->created_at->format('j F Y, H:i') }}</dd></div>
                @if ($current->page_url)<div class="sm:col-span-2"><dt class="a-label">Sent from</dt><dd class="truncate text-slate-600">{{ $current->page_url }}</dd></div>@endif
                <div class="sm:col-span-2"><dt class="a-label">Message</dt><dd class="rounded-lg bg-slate-50 p-4 whitespace-pre-line text-slate-700">{{ $current->message ?: 'No message.' }}</dd></div>
                @if ($current->meta)
                    <div class="sm:col-span-2"><dt class="a-label">Other answers</dt>
                        <dd class="grid gap-1 rounded-lg bg-slate-50 p-4">@foreach ($current->meta as $k => $v)<div class="flex gap-3"><span class="w-40 shrink-0 font-semibold text-slate-600">{{ $k }}</span><span class="text-slate-700">{{ is_array($v) ? implode(', ', $v) : $v }}</span></div>@endforeach</dd>
                    </div>
                @endif
            </dl>
            <div class="mt-5">
                <label class="a-label" for="enq-notes">Internal notes</label>
                <textarea id="enq-notes" wire:model="notes" rows="3" class="a-input" placeholder="Tour booked for Tuesday, quote sent, and so on"></textarea>
            </div>
            <div class="mt-5 flex flex-wrap items-center gap-2">
                <span class="mr-1 text-xs font-semibold text-slate-500">Status</span>
                @foreach (\App\Models\Enquiry::STATUSES as $key => $label)
                    <button wire:click="setStatus({{ $current->id }}, '{{ $key }}')" class="cursor-pointer rounded-lg border px-3 py-1.5 text-xs font-bold {{ $current->status === $key ? 'border-navy-900 bg-navy-900 text-white' : 'border-slate-300 text-slate-600 hover:bg-slate-50' }}">{{ $label }}</button>
                @endforeach
                <button wire:click="saveNotes" class="a-btn ml-auto">Save notes</button>
                <button wire:click="delete({{ $current->id }})" wire:confirm="Delete this enquiry permanently?" class="a-btn-danger">Delete</button>
            </div>
        </x-admin.modal>
    @endif
</div>
