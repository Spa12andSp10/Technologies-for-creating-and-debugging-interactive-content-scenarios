<?php

namespace App\Events;

use App\Models\Blog;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BlogPublished
{
    use Dispatchable, SerializesModels;

    public function __construct(public Blog $blog) {}

}
