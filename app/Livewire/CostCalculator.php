<?php

namespace App\Livewire;

use App\Models\Enquiry;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

/**
 * The "Cost Calculator" is a guided enquiry: it never shows prices (per the handover).
 * It collects what the business setup team needs to send a written cost estimate.
 */
class CostCalculator extends Component
{
    public int $step = 1;

    public string $activity = '';

    public string $jurisdiction = '';

    public string $owners = '';

    public string $visas = '';

    public string $office = '';

    public string $business_name = '';

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $website = '';

    public bool $sent = false;

    public const STEPS = ['Business activity', 'Jurisdiction', 'Owners', 'Visas', 'Office space', 'Your details'];

    public const ACTIVITIES = ['Advertising', 'Architecture', 'Business Consultancy', 'Design Services', 'E-Commerce', 'Event Management', 'Fashion Design Consultancy', 'Food & Beverage Trading', 'General Trading', 'IT Services', 'Marketing', 'Real Estate', 'Tourism & Travel', 'Other'];

    public const OPTIONS = [
        2 => ['jurisdiction', ['Mainland', 'Freezone', 'Offshore', 'Not sure']],
        3 => ['owners', ['Single', 'Multiple', 'Not sure']],
        4 => ['visas', ['No visas', '1 to 2', '3 to 5', '6 or more', 'Not sure']],
        5 => ['office', ['Private Office', 'Closed Flexi', 'Co-working', 'Virtual Office', 'Not sure']],
    ];

    private function stepRules(int $step): array
    {
        return match ($step) {
            1 => ['activity' => 'required|in:'.implode(',', self::ACTIVITIES)],
            2, 3, 4, 5 => [self::OPTIONS[$step][0] => 'required|in:'.implode(',', self::OPTIONS[$step][1])],
            default => [
                'business_name' => ['nullable', 'string', 'max:190', 'not_regex:/[\r\n<>]/'],
                'name' => ['required', 'string', 'min:2', 'max:120', 'not_regex:/[\r\n<>]/'],
                'email' => 'required|email|max:190',
                'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{7,}$/'],
            ],
        };
    }

    protected $messages = [
        'activity.required' => 'Please choose a business activity.',
        'jurisdiction.required' => 'Please choose one option.',
        'owners.required' => 'Please choose one option.',
        'visas.required' => 'Please choose one option.',
        'office.required' => 'Please choose one option.',
        'phone.regex' => 'Please enter a valid phone number.',
        'name.not_regex' => 'Please enter your name using letters only.',
        'business_name.not_regex' => 'Please remove the special characters from the business name.',
    ];

    public function choose(string $field, string $value): void
    {
        if (in_array($field, ['jurisdiction', 'owners', 'visas', 'office'], true)) {
            $this->{$field} = $value;
            $this->next();
        }
    }

    public function next(): void
    {
        $this->validate($this->stepRules($this->step));
        $this->step = min(6, $this->step + 1);
    }

    public function back(): void
    {
        $this->resetValidation();
        $this->step = max(1, $this->step - 1);
    }

    public function submit(): void
    {
        foreach (range(1, 6) as $step) {
            $this->validate($this->stepRules($step));
        }

        if ($this->website !== '') {
            $this->sent = true;

            return;
        }

        $key = 'calculator:'.request()->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('name', 'Too many requests. Please try again in a few minutes, or call us.');

            return;
        }
        RateLimiter::hit($key, 600);

        Enquiry::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'company' => $this->business_name ?: null,
            'space_type' => $this->office,
            'source' => 'cost-calculator',
            'message' => "Cost estimate request: {$this->activity}, {$this->jurisdiction}.",
            'meta' => [
                'Business activity' => $this->activity,
                'Jurisdiction' => $this->jurisdiction,
                'Owners' => $this->owners,
                'Visas' => $this->visas,
                'Office space' => $this->office,
            ],
            'page_url' => str(request()->header('Referer'))->limit(490, '')->toString() ?: null,
            'ip' => request()->ip(),
        ]);

        $this->sent = true;
    }

    public function restart(): void
    {
        $this->reset();
    }

    public function render()
    {
        return view('livewire.cost-calculator');
    }
}
