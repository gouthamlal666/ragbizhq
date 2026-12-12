<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $guarded = [];

    protected $casts = ['meta' => 'array'];

    public const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'closed' => 'Closed'];

    public const SOURCES = [
        'tour' => 'Book a tour',
        'contact' => 'Contact page',
        'quote' => 'Get a quote',
        'setup' => 'Business setup',
        'cost-calculator' => 'Cost calculator',
        'wordpress' => 'Old site (imported)',
    ];
}
