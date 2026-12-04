<?php

namespace App\Support;

use Illuminate\Support\Str;

class Markdown
{
    public static function toHtml(?string $content, bool $preserveLineBreaks = false): string
    {
        if (! $content) {
            return '';
        }

        $options = [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ];

        if ($preserveLineBreaks) {
            $options['renderer'] = [
                'soft_break' => "<br>\n",
            ];
        }

        return Str::markdown($content, $options);
    }
}
