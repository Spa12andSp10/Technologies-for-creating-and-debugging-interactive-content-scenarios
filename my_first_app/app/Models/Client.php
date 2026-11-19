<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Client extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'city', 'consent'];

    protected $hidden = ['deleted_at'];

    protected $table = 'clients';

    const UPDATED_AT = null;

    protected $casts = [
        'consent'    => 'boolean',
        'created_at' => 'datetime',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)->withTimestamps();
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function labels(): MorphToMany
    {
        return $this->morphToMany(Label::class, 'labelable')->withTimestamps();
    }

    public function scopeCity(Builder $query, string $city): Builder
    {
        return $query->where('city', $city);
    }

    public function scopeConsented(Builder $query): Builder
    {
        return $query->where('consent', true);
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where(function (Builder $q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
              ->orWhere('city', 'like', "%{$term}%");
        });
    }

    public function scopeWithMinOrdersTotal(Builder $query, float $amount): Builder
    {
        return $query->whereHas('orders', function (Builder $q) use ($amount) {
            $q->where('total', '>=', $amount);
        });
    }
}