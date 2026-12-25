<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Page extends Model
{
    use HasFactory;

    protected $table = 'pages';

    protected $fillable = [
        'sub_menu_id', 'title', 'contents', 'metas', 'links', 'slug', 'menu_id', 'status',
    ];

    public function subMenu(): BelongsTo
    {
        return $this->belongsTo(SubMenu::class);
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }
}
