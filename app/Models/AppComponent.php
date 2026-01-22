<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AppComponent extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'html_content',
        'layout_json',
        'style_token',
        'data_source',
    ];

    protected $casts = [
        'layout_json' => 'array',
    ];
}
