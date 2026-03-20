<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    protected $fillable = [
        'title',
        'content',
        'image',
        'status',
        // 'slug',
    ];

    // ✅ auto-generate slug on create
    // protected static function booted() {
    //     static::creating(function ($post) {
    //         $post->slug = Str::slug($post->title) . '-' . uniqid();
    //     });
    // }
}