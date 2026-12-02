<?php

namespace App\Support;

use Illuminate\Support\Str;

class Markdown
{
    public static function toHtml(?string $content): string
    {
        if (! $content) {
            return '';
        }

        return Str::markdown($content, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }
}
