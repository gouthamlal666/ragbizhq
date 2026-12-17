<?php

namespace App\Livewire;

use App\Models\Enquiry;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class EnquiryForm extends Component
{
    public string $source = 'tour';

    public bool $modal = false;

    public string $name = '';

    public string $email = '';

    /** Country dial code, used by the popup form only. */
    public string $dial = '+971';

    public string $phone = '';

    public string $company = '';

    public string $space_type = '';

    public string $team_size = '';

    public string $message = '';

    /** Honeypot: real visitors never see or fill this. */
    public string $website = '';

    public bool $sent = false;

    public const SPACES = ['Private Office', 'Closed Flexi', 'Co-working', 'Virtual Office', 'Not sure yet'];

    public const SETUPS = ['Mainland setup', 'Free Zone setup', 'Offshore setup'];

    /** [flag, country, dial code] for the popup's country picker. */
    public const DIAL_CODES = [
        ['🇦🇪', 'United Arab Emirates', '+971'], ['🇸🇦', 'Saudi Arabia', '+966'], ['🇶🇦', 'Qatar', '+974'], ['🇴🇲', 'Oman', '+968'], ['🇰🇼', 'Kuwait', '+965'], ['🇧🇭', 'Bahrain', '+973'],
        ['🇮🇳', 'India', '+91'], ['🇵🇰', 'Pakistan', '+92'], ['🇧🇩', 'Bangladesh', '+880'], ['🇱🇰', 'Sri Lanka', '+94'], ['🇳🇵', 'Nepal', '+977'], ['🇵🇭', 'Philippines', '+63'],
        ['🇬🇧', 'United Kingdom', '+44'], ['🇺🇸', 'United States', '+1'], ['🇨🇦', 'Canada', '+1'], ['🇦🇺', 'Australia', '+61'], ['🇩🇪', 'Germany', '+49'], ['🇫🇷', 'France', '+33'], ['🇮🇹', 'Italy', '+39'], ['🇪🇸', 'Spain', '+34'], ['🇳🇱', 'Netherlands', '+31'], ['🇨🇭', 'Switzerland', '+41'], ['🇷🇺', 'Russia', '+7'], ['🇹🇷', 'Turkey', '+90'],
        ['🇪🇬', 'Egypt', '+20'], ['🇯🇴', 'Jordan', '+962'], ['🇱🇧', 'Lebanon', '+961'], ['🇮🇶', 'Iraq', '+964'], ['🇮🇷', 'Iran', '+98'], ['🇳🇬', 'Nigeria', '+234'], ['🇰🇪', 'Kenya', '+254'], ['🇿🇦', 'South Africa', '+27'],
        ['🇨🇳', 'China', '+86'], ['🇯🇵', 'Japan', '+81'], ['🇰🇷', 'South Korea', '+82'], ['🇸🇬', 'Singapore', '+65'], ['🇲🇾', 'Malaysia', '+60'], ['🇮🇩', 'Indonesia', '+62'], ['🇧🇷', 'Brazil', '+55'],
    ];

    public const TEAM_SIZES = ['Just me', '2 to 4', '5 to 10', '11 to 20', 'More than 20'];

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120', 'not_regex:/[\r\n<>]/'],
            'email' => 'required|email|max:190',
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{7,}$/'],
            'company' => ['nullable', 'string', 'max:190', 'not_regex:/[\r\n<>]/'],
            'dial' => ['required', 'regex:/^\+\d{1,4}$/'],
            'space_type' => 'nullable|in:'.implode(',', [...self::SPACES, ...self::SETUPS]),
            'team_size' => 'nullable|in:'.implode(',', self::TEAM_SIZES),
            'message' => 'nullable|string|max:3000',
        ];
    }

    protected $messages = [
        'name.required' => 'Please enter your name.',
        'name.min' => 'Please enter your full name.',
        'email.required' => 'Please enter your email address.',
        'email.email' => 'Please enter a valid email address, like name@company.com.',
        'phone.required' => 'Please enter your phone number.',
        'message.max' => 'Please keep your message under 3,000 characters.',
        'phone.regex' => 'Please enter a valid phone number.',
        'name.not_regex' => 'Please enter your name using letters only.',
        'company.not_regex' => 'Please remove the special characters from the company name.',
    ];

    public function submit(): void
    {
        try {
            $this->validate();
        } catch (ValidationException $e) {
            $this->dispatch('enquiry-invalid'); // the form moves focus to the first field with a problem

            throw $e;
        }

        if ($this->website !== '') {
            $this->sent = true; // quietly drop bots

            return;
        }

        $key = 'enquiry:'.request()->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('name', 'Too many requests. Please try again in a few minutes, or call us.');

            return;
        }
        RateLimiter::hit($key, 600);

        $enquiry = Enquiry::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->modal && ! str_starts_with(trim($this->phone), '+') ? $this->dial.' '.ltrim(trim($this->phone), '0') : $this->phone,
            'company' => $this->company ?: null,
            'space_type' => $this->space_type ?: null,
            'team_size' => $this->team_size ?: null,
            'message' => $this->message ?: null,
            'source' => array_key_exists($this->source, Enquiry::SOURCES) ? $this->source : 'tour',
            'page_url' => str(request()->header('Referer'))->limit(490, '')->toString() ?: null,
            'ip' => request()->ip(),
        ]);

        $this->notify($enquiry);
        $this->reset(['name', 'email', 'phone', 'company', 'space_type', 'team_size', 'message']);
        $this->sent = true;
    }

    private function notify(Enquiry $enquiry): void
    {
        try {
            $to = setting('notify_email');
            if ($to) {
                Mail::raw(
                    "New enquiry from the website\n\nName: {$enquiry->name}\nEmail: {$enquiry->email}\nPhone: {$enquiry->phone}\nCompany: {$enquiry->company}\nSpace: {$enquiry->space_type}\nTeam size: {$enquiry->team_size}\nSource: {$enquiry->source}\n\n{$enquiry->message}\n\n".route('admin.enquiries'),
                    fn ($m) => $m->to($to)->subject('New website enquiry: '.preg_replace('/[\r\n\t]+/', ' ', $enquiry->name))
                );
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public function render()
    {
        return view('livewire.enquiry-form');
    }
}
