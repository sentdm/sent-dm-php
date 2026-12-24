<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Template;

/**
 * Aliases: Template category. Group: Approved templates and free-form messages. Usage: Map it to the template category for review, and check category-only features against it (a carousel is marketing only; a location header is utility and marketing only). Drop it on free-form channels.
 */
enum Category: string
{
    case MARKETING = 'marketing';

    case UTILITY = 'utility';

    case AUTHENTICATION = 'authentication';
}
