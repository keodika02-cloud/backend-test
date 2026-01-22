<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AppStyle extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'properties'];

    protected $casts = [
        'properties' => 'array',
    ];
}
