<?php

use App\Models\Setting;

if (! function_exists('setting')) {
    function setting(string $key, ?string $default = null): ?string
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('tel')) {
    /** Turn a display phone number into a tel: href. */
    function tel(?string $number): string
    {
        return 'tel:'.preg_replace('/[^\d+]/', '', (string) $number);
    }
}

if (! function_exists('whatsapp_url')) {
    function whatsapp_url(string $text = 'Hello RAG Biz HQ, I would like to book a tour.'): string
    {
        return 'https://wa.me/'.preg_replace('/\D/', '', (string) setting('whatsapp', '971589074345')).'?text='.rawurlencode($text);
    }
}
