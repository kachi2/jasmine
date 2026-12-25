<?php

namespace App\Support;

/**
 * Cleans text from the admin editor for display.
 */
class PastedHtml
{
    /**
     * Drop the fonts, sizes and blank paragraphs that come along when pasting from Word.
     */
    public static function clean(?string $html): string
    {
        return (string) preg_replace(
            ['/\s*font-(?:family|size)\s*:(?:&quot;|&#39;|[^;"])*;?/i', '/\sstyle="\s*"/i', '/<p>(?:\s|&nbsp;|\x{00A0})*<\/p>/iu'],
            '',
            (string) $html,
        );
    }
}
