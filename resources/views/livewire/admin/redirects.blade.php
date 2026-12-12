<div>
    <div class="mb-5 flex items-center justify-between gap-3">
        <p class="text-sm text-slate-500">Old addresses that keep working by sending visitors (and Google) to the right page.</p>
        <button wire:click="create" class="a-btn shrink-0"><x-icon name="plus" class="size-4" /> Add redirect</button>
    </div>
    <div class="a-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50"><tr><th class="a-th">Old path</th><th class="a-th">Goes to</th><th class="a-th">Type</th><th class="a-th">Hits</th><th class="a-th"></th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($redirects as $r)
                        <tr wire:key="r-{{ $r->id }}">
                            <td class="a-td font-mono text-xs">{{ $r->from_path }}</td>
                            <td class="a-td font-mono text-xs break-all text-slate-600">{{ $r->to_url }}</td>
                            <td class="a-td">{{ $r->status_code }}</td>
                            <td class="a-td tabular-nums">{{ $r->hits }}</td>
                            <td class="a-td text-right whitespace-nowrap"><button wire:click="edit({{ $r->id }})" class="a-btn-light !px-3 !py-1.5 !text-xs">Edit</button><button wire:click="delete({{ $r->id }})" wire:confirm="Remove this redirect? The old address will show a 404." class="a-btn-danger">Delete</button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if ($open)
        <x-admin.modal :title="$editing ? 'Edit redirect' : 'Add redirect'">
            <form wire:submit="save" class="grid gap-4">
                <div><label class="a-label" for="r-from">Old path</label><input id="r-from" type="text" wire:model="form.from_path" class="a-input font-mono" placeholder="/old-page">@error('form.from_path')<p class="error">{{ $message }}</p>@enderror</div>
                <div><label class="a-label" for="r-to">Send visitors to</label><input id="r-to" type="text" wire:model="form.to_url" class="a-input font-mono" placeholder="/new-page or https://www.ragroup.ae/...">@error('form.to_url')<p class="error">{{ $message }}</p>@enderror</div>
                <div class="w-56"><label class="a-label" for="r-code">Type</label><select id="r-code" wire:model="form.status_code" class="a-input"><option value="301">301 permanent</option><option value="302">302 temporary</option></select></div>
                <div class="flex justify-end gap-2"><button type="button" wire:click="close" class="a-btn-light">Cancel</button><button type="submit" class="a-btn">Save</button></div>
            </form>
        </x-admin.modal>
    @endif
</div>
