<?php

namespace App\Livewire\Admin;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.auth')]
#[Title('Sign in')]
class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    public function login()
    {
        $this->validate(['email' => 'required|email', 'password' => 'required|string']);

        $this->email = strtolower(trim($this->email));
        $key = 'admin-login:'.$this->email.'|'.request()->ip();
        $ipKey = 'admin-login-ip:'.request()->ip(); // stops one address trying many different emails
        if (RateLimiter::tooManyAttempts($ipKey, 20)) {
            $this->addError('email', 'Too many attempts. Try again in '.ceil(RateLimiter::availableIn($ipKey) / 60).' minutes.');

            return;
        }
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('email', 'Too many attempts. Try again in '.RateLimiter::availableIn($key).' seconds.');

            return;
        }

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password, 'is_admin' => true], $this->remember)) {
            RateLimiter::hit($key, 300);
            RateLimiter::hit($ipKey, 900);
            $this->addError('email', 'These details do not match an admin account.');
            $this->reset('password');

            return;
        }

        RateLimiter::clear($key);
        session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function render()
    {
        return view('livewire.admin.login');
    }
}
