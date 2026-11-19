<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = ['client_id', 'number', 'total'];

    protected $casts = [
        'total' => 'decimal:2',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function labels(): MorphToMany
    {
        return $this->morphToMany(Label::class, 'labelable')->withTimestamps();
    }

    public function scopeTotalAbove(Builder $query, float $amount): Builder
    {
        return $query->where('total', '>', $amount);
    }

    public function scopeTotalBetween(Builder $query, float $from, float $to): Builder
    {
        return $query->whereBetween('total', [$from, $to]);
    }

    public function scopeNumberLike(Builder $query, string $number): Builder
    {
        return $query->where('number', 'like', "%{$number}%");
    }

    public function scopeForClient(Builder $query, int $clientId): Builder
    {
        return $query->where('client_id', $clientId);
    }
}