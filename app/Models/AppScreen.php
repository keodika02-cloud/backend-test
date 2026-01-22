<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AppScreen extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'title', 'layout_config', 'status', 'metadata'];

    protected $casts = [
        'layout_config' => 'array',
        'metadata' => 'array',
    ];
}
