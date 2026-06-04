<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    protected $casts = [
        'published_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    /** Relations */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /** Scopes */
    public function scopeRecents($query, $limit = 10)
    {
        return $query->orderByDesc('id')->limit($limit);
    }

    /** Accesseurs */
    public function getStatutTexteAttribute()
    {
        return $this->published_at ? 'Publié' : 'Brouillon';
    }

    public function getDatePublicationAttribute()
    {
        return $this->created_at->translatedFormat('d F Y');
    }
}
