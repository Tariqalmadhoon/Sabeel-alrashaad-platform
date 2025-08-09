<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Model;

class setting extends Model
{
    protected $fillable = ['key', 'value'];



     public static function get($key, $default = null)
    {
        return Cache::remember("settings.{$key}", 60, function () use ($key, $default) {
            return Setting::where('key', $key)->pluck('value')->first() ?? $default;
        });
    }

}
