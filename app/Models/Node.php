<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property $title
 * @property $description
 * @property $slug
 * @property $content
 * @property $cover_image
 */
class Node extends MainModel
{
    use SoftDeletes;

    public function scopeWithCompleteTranslation($query, string $locale)
    {
        foreach (['slug', 'title', 'content'] as $field) {
            $query->whereExists(function ($translations) use ($locale, $field) {
                $translations->selectRaw('1')->from('translates')
                    ->whereColumn('translates.object_id', 'nodes.id')
                    ->where('object_class', 'App/Models/Node')
                    ->where('lang', $locale)->where('field', $field)
                    ->whereNotNull('value')->where('value', '!=', '');
            });
        }
        return $query;
    }


    protected array $translatable = [
        'title',
        'description',
        'content',
        'slug'
    ];
}
