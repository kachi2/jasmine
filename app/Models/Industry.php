<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Industry extends Model
{
    use HasFactory, HasSlug;

    protected $table = 'industries';

    protected $fillable = ['name'];

    public function clientJobs(): HasMany
    {
        return $this->hasMany(ClientJob::class, 'industries_id');
    }
}
