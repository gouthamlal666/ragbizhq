<div class="grid max-w-2xl gap-6">
    <form wire:submit="saveProfile" class="a-card grid gap-4 p-6">
        <h2 class="font-bold text-navy-900">Profile</h2>
        <div><label class="a-label" for="acc-name">Name</label><input id="acc-name" type="text" wire:model="name" class="a-input">@error('name')<p class="error">{{ $message }}</p>@enderror</div>
        <div><label class="a-label" for="acc-email">Sign-in email</label><input id="acc-email" type="email" wire:model="email" class="a-input">@error('email')<p class="error">{{ $message }}</p>@enderror</div>
        <div><button type="submit" class="a-btn">Save profile</button></div>
    </form>
    <form wire:submit="savePassword" class="a-card grid gap-4 p-6">
        <h2 class="font-bold text-navy-900">Change password</h2>
        <div><label class="a-label" for="acc-cur">Current password</label><input id="acc-cur" type="password" wire:model="current_password" class="a-input" autocomplete="current-password">@error('current_password')<p class="error">{{ $message }}</p>@enderror</div>
        <div><label class="a-label" for="acc-new">New password (at least 10 characters, with letters and numbers)</label><input id="acc-new" type="password" wire:model="password" class="a-input" autocomplete="new-password">@error('password')<p class="error">{{ $message }}</p>@enderror</div>
        <div><label class="a-label" for="acc-conf">Confirm new password</label><input id="acc-conf" type="password" wire:model="password_confirmation" class="a-input" autocomplete="new-password"></div>
        <div><button type="submit" class="a-btn">Change password</button></div>
    </form>
</div>
