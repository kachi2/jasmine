<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    use HasFactory, HasSlug;

    /**
     * The menu whose sub menus are the services the company offers.
     */
    public const SERVICES_ID = 2;

    protected $fillable = ['name', 'has_child', 'slug', 'status', 'image'];

    protected $table = 'menus';

    public function subMenu(): HasMany
    {
        return $this->hasMany(SubMenu::class)->where('is_active', 1);
    }
}
