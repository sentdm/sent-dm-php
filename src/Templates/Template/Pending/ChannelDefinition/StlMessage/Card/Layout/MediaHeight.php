<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Card\Layout;

/**
 * Aliases: Media height. Group: Rich card. Usage: Map it to the RCS media height (short 112, medium 168, tall 264 DP). Size the card's media; drop it elsewhere.
 */
enum MediaHeight: string
{
    case SHORT = 'short';

    case MEDIUM = 'medium';

    case TALL = 'tall';
}
