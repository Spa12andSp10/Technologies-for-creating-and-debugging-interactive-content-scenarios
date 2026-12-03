<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends Model
{
    use SoftDeletes;

    protected $fillable = ['blog_id', 'author_name', 'body', 'moderation'];

    public function blog(): BelongsTo
    {
        return $this->belongsTo(Blog::class);
    }
}
