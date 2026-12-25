<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppliedJob extends Model
{
    use HasFactory;

    protected $table = 'applied_jobs';

    protected $fillable = ['client_jobs_id', 'name', 'email', 'phone', 'cv', 'job_info'];

    public function clientJob(): BelongsTo
    {
        return $this->belongsTo(ClientJob::class, 'client_jobs_id', 'id');
    }
}
