<?php

 namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class News extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title','slug','summary','body','author_id','is_published',
        'published_at','is_pinned','visibility','cover_path','tags'
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'is_pinned'    => 'boolean',
        'published_at' => 'datetime',
        'tags'         => 'array',
    ];

    protected static function booted() {
        static::creating(function($news){
            if (empty($news->slug)) $news->slug = Str::slug($news->title).'-'.Str::random(6);
        });
        static::updating(function($news){
            if ($news->isDirty('title')) $news->slug = Str::slug($news->title).'-'.Str::random(6);
        });
    }

    public function author(){
        return $this->belongsTo(User::class, 'author_id');
    }
}
