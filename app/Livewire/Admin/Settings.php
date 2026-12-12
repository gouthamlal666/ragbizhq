<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.admin')]
#[Title('Settings')]
class Settings extends Component
{
    public array $form = [];

    public const FIELDS = [
        'Contact details' => [
            'phone_landline' => ['Landline', 'required|string|max:40'],
            'phone_mobile' => ['Mobile / call support', 'required|string|max:40'],
            'whatsapp' => ['WhatsApp number (digits only, with country code)', 'required|digits_between:8,15'],
            'email' => ['Public email', 'required|email|max:190'],
            'address' => ['Address', 'required|string|max:300'],
            'map_query' => ['Google Maps search text for the contact page map', 'required|string|max:300'],
            'notify_email' => ['Send new enquiry alerts to', 'nullable|email|max:190'],
        ],
        'Numbers and reviews' => [
            'clients_served' => ['Clients served', 'required|string|max:20'],
            'since_year' => ['Since (year)', 'required|digits:4'],
            'google_rating' => ['Google rating', ['required', 'regex:/^[1-5](\.\d)?$/']],
            'google_reviews_url' => ['Link to Google reviews', 'required|url|max:500'],
        ],
        'Business setup prices (homepage)' => [
            'setup_price_mainland' => ['Mainland "starting from" price. Leave empty to hide it.', 'nullable|string|max:30'],
            'setup_price_offshore' => ['Offshore "starting from" price. Leave empty to hide it.', 'nullable|string|max:30'],
            'setup_price_free_zone' => ['Free Zone "starting from" price. Leave empty to hide it.', 'nullable|string|max:30'],
        ],
        '360 View' => [
            'tour_embed_url' => ['Hosted 360 tour link (Matterport, 3DVista, Google). Leave empty to use the scenes uploaded under 360 View.', 'nullable|url:https|max:500'],
        ],
        'Video' => [
            'youtube_channel' => ['YouTube channel link', 'required|url|max:300'],
            'leaders_video_ids' => ['"RAG Through the Eyes of Leaders" YouTube IDs, comma separated. Leave empty to hide the section.', ['nullable', 'string', 'max:300', 'regex:/^[A-Za-z0-9_\-,\s]*$/']],
        ],
    ];

    public function mount(): void
    {
        foreach (self::FIELDS as $fields) {
            foreach (array_keys($fields) as $key) {
                $this->form[$key] = (string) Setting::get($key, '');
            }
        }
    }

    public function save(): void
    {
        $rules = $names = [];
        foreach (self::FIELDS as $fields) {
            foreach ($fields as $key => [$label, $rule]) {
                $rules["form.{$key}"] = $rule;
                $names["form.{$key}"] = strtolower(strtok($label, '(.'));
            }
        }

        foreach ($this->validate($rules, [], $names)['form'] as $key => $value) {
            Setting::put($key, trim((string) $value));
        }

        $this->dispatch('toast', message: 'Settings saved');
    }

    public function render()
    {
        return view('livewire.admin.settings');
    }
}
