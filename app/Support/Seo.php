<?php

namespace App\Support;

use App\Models\Node;

final class Seo
{
    public const ORIGIN = 'https://mathmpr.com';

    public static function url(string $path = ''): string
    {
        return self::ORIGIN.'/'.ltrim($path, '/');
    }

    public static function person(): array
    {
        return [
            '@type' => 'Person', '@id' => self::url('#person'),
            'name' => 'Matheus Prado Rodrigues', 'alternateName' => 'mathmpr',
            'url' => self::url(), 'image' => self::url('images/mathmpr.jpg'),
            'jobTitle' => trans('profile.role'), 'email' => 'mailto:matheusprador@gmail.com',
            'homeLocation' => ['@type' => 'Place', 'name' => 'Londrina, Paraná, Brazil'],
            'sameAs' => ['https://github.com/mathmpr', 'https://www.linkedin.com/in/mathmpr/', 'https://instagram.com/mathmpr/'],
            'worksFor' => ['@type' => 'Organization', '@id' => 'https://dolomiti.dev/#organization', 'name' => 'Dolomiti Dev', 'url' => 'https://dolomiti.dev/'],
            'knowsAbout' => ['Software engineering', 'Payment systems', 'PHP', 'Cloud infrastructure', 'IoT'],
        ];
    }

    public static function articleUrls(Node $node): array
    {
        $urls = [];
        foreach (config('app.available_locales') as $locale) {
            if ($node->getLangValue('slug', $locale) && $node->getLangValue('title', $locale) && $node->getLangValue('content', $locale)) {
                $urls[$locale] = self::url($locale.'/'.$node->getLangValue('slug', $locale));
            }
        }
        return $urls;
    }
}
