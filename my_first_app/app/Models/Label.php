<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Label extends Model
{
    use SoftDeletes;

    protected $fillable = ['name'];

    public function clients(): MorphToMany
    {
        return $this->morphedByMany(Client::class, 'labelable')->withTimestamps();
    }

    public function orders(): MorphToMany
    {
        return $this->morphedByMany(Order::class, 'labelable')->withTimestamps();
    }
}
