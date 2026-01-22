<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AppAction extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'definition'];

    protected $casts = [
        'definition' => 'array',
    ];
}
