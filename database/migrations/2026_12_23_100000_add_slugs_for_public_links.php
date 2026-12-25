<?php

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Tables that get a slug, and the column it is made from.
     */
    private const TABLES = [
        'sub_menus' => 'name',
        'blogs' => 'title',
        'client_jobs' => 'title',
        'industries' => 'name',
    ];

    public function up(): void
    {
        foreach (self::TABLES as $table => $source) {
            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->string('slug')->nullable();
            });

            $this->fillSlugs($table, $source);

            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->unique('slug');
            });
        }

        // Menus already had slugs, but in mixed case ("Blog", "FAQ") or empty.
        $this->fillSlugs('menus', 'name');

        $this->convertSliderLinks();
    }

    public function down(): void
    {
        foreach (array_keys(self::TABLES) as $table) {
            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->dropUnique(['slug']);
                $blueprint->dropColumn('slug');
            });
        }
    }

    private function fillSlugs(string $table, string $source): void
    {
        $used = [];

        foreach (DB::table($table)->orderBy('id')->get() as $row) {
            $base = Str::slug(Str::limit((string) ($row->slug ?: $row->{$source}), 200, ''))
                ?: Str::slug(Str::singular($table));
            $slug = $base;

            for ($suffix = 2; isset($used[$slug]); $suffix++) {
                $slug = "{$base}-{$suffix}";
            }

            $used[$slug] = true;
            DB::table($table)->where('id', $row->id)->update(['slug' => $slug]);
        }
    }

    /**
     * Slider links were saved as full URLs that end in an encrypted sub menu id.
     * Links that cannot be read, or whose sub menu is gone, are left as they are.
     */
    private function convertSliderLinks(): void
    {
        foreach (DB::table('sliders')->whereNotNull('links')->get(['id', 'links']) as $slider) {
            try {
                $subMenuId = decrypt(basename($slider->links));
            } catch (DecryptException) {
                continue;
            }

            $slug = DB::table('sub_menus')->where('id', $subMenuId)->value('slug');

            if ($slug) {
                DB::table('sliders')->where('id', $slider->id)->update(['links' => "pages/{$slug}"]);
            }
        }
    }
};
