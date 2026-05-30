<?php

namespace App\Models;

use Database\Factories\PublisherFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publisher extends Model
{
    /** @use HasFactory<PublisherFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'country',
        'founding_year',
        'website_url',
        'image_url',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
