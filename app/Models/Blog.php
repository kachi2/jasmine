<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory, HasSlug;

    protected $fillable = ['image', 'contents', 'galleries', 'title', 'views', 'posted_by', 'status'];

    protected $table = 'blogs';

    protected function slugSource(): string
    {
        return 'title';
    }
}
