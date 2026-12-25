<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Gives a model a unique slug when it is created. The slug stays the same when the
 * record is renamed, so links that people already have keep working.
 *
 * @property string|null $slug
 *
 * @method static void creating(\Closure $callback)
 *
 * @mixin Model
 */
trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::creating(function (self $model) {
            $model->slug = $model->uniqueSlug($model->slug ?: (string) $model->{$model->slugSource()});
        });
    }

    /**
     * The attribute the slug is made from.
     */
    protected function slugSource(): string
    {
        return 'name';
    }

    private function uniqueSlug(string $text): string
    {
        $base = Str::slug(Str::limit($text, 200, '')) ?: Str::kebab(class_basename($this));
        $slug = $base;

        for ($suffix = 2; $this->newQuery()->where('slug', $slug)->exists(); $suffix++) {
            $slug = "{$base}-{$suffix}";
        }

        return $slug;
    }
}
