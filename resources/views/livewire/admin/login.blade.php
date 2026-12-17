<div class="w-full max-w-sm text-white">
    <img src="/images/logo.png" alt="RAG Biz HQ Business Centre" width="400" height="333" class="h-24 w-auto">
    <h1 class="display mt-10 text-3xl">Admin sign in</h1>
    <p class="mt-2 text-sm text-white/60">Use your RAG Biz HQ admin account.</p>

    <form wire:submit="login" class="mt-8 grid gap-5" novalidate>
        <div>
            <label for="email" class="label !text-white/60">Email</label>
            <input id="email" type="email" wire:model="email" class="field" autocomplete="username" autofocus>
            @error('email')<p class="mt-1.5 text-xs font-medium text-red-300">{{ $message }}</p>@enderror
        </div>
        <div x-data="{ show: false }">
            <label for="password" class="label !text-white/60">Password</label>
            <div class="relative">
                <input id="password" :type="show ? 'text' : 'password'" wire:model="password" class="field !pr-16" autocomplete="current-password">
                <button type="button" @click="show = !show" class="absolute top-1/2 right-4 -translate-y-1/2 cursor-pointer text-xs font-bold text-navy-900/60" x-text="show ? 'Hide' : 'Show'"></button>
            </div>
            @error('password')<p class="mt-1.5 text-xs font-medium text-red-300">{{ $message }}</p>@enderror
        </div>
        <label class="flex items-center gap-2.5 text-sm text-white/70"><input type="checkbox" wire:model="remember" class="size-4 rounded accent-gold-500"> Keep me signed in</label>
        <button type="submit" class="btn-gold w-full !py-3.5" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="login">Sign in</span><span wire:loading wire:target="login">Signing in…</span>
        </button>
    </form>
    <a href="/" class="mt-8 inline-block text-sm text-white/50 hover:text-gold-300">&larr; Back to website</a>
</div>
