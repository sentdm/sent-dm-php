<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Card\Layout;

/**
 * Aliases: Card orientation. Group: Rich card. Usage: Map it to the RCS card orientation. Put the media above or beside the text; drop it elsewhere.
 */
enum Orientation: string
{
    case VERTICAL = 'vertical';

    case HORIZONTAL = 'horizontal';
}
