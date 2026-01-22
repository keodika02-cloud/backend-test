<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'tid', 'user_id', 'image_path', 'location', 'wifi_mac', 'device_info'
    ];

    protected $casts = [
        'device_info' => 'array',
    ];
}
