<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClientJob extends Model
{
    use HasFactory, HasSlug;

    /**
     * The general application entry behind the "Join our Team" button.
     */
    public const JOIN_TEAM_ID = 9;

    public const JOIN_TEAM_TITLE = 'Join our Team';

    protected $table = 'client_jobs';

    protected $fillable = [
        'title', 'logo', 'industries_id', 'views', 'applicants', 'location', 'deadline', 'salary_range', 'job_details', 'company', 'job_type', 'status', 'expired_at',

    ];

    protected $casts = ['expired_at' => 'datetime'];

    public function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class, 'industries_id', 'id');
    }

    public function jobsApplied(): HasMany
    {
        return $this->hasMany(AppliedJob::class, 'client_jobs_id', 'id');
    }

    /**
     * The "Join our Team" button needs this entry, so it cannot be deleted.
     */
    public function isJoinTeam(): bool
    {
        return $this->id === self::JOIN_TEAM_ID;
    }

    /**
     * Expired jobs stay on the website but take no more applications.
     */
    public function isExpired(): bool
    {
        return $this->expired_at !== null;
    }

    protected function slugSource(): string
    {
        return 'title';
    }
}
