<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'image',
        'content',
        'status',
        'admin_id',
    ];

    /* ============================================
       SCOPES
       ============================================ */

    /** Hanya artikel yang sudah dipublish. */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /* ============================================
       RELATIONSHIPS
       ============================================ */

    /** Admin yang menulis artikel ini. */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /* ============================================
       HELPERS
       ============================================ */

    /** Ambil excerpt dari content. */
    public function getExcerptAttribute(): string
    {
        return \Illuminate\Support\Str::limit(strip_tags($this->content), 150);
    }
}
