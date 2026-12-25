<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubMenu extends Model
{
    use HasFactory, HasSlug;

    protected $fillable = ['menu_id', 'name', 'image', 'title', 'is_active'];

    protected $table = 'sub_menus';

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }
}
