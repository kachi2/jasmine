<?php

namespace App\Enums;

/**
 * Slugs of the menus that open a dedicated page instead of managed content.
 */
enum MenuSlug: string
{
    case Blog = 'blog';
    case Jobs = 'jobs';
    case Faq = 'faq';
    case Contact = 'contact';
    case Quote = 'quote';
}
