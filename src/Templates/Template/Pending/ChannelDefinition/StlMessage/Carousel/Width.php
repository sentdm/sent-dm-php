<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel;

/**
 * Aliases: Card width. Group: Carousel. Usage: Map it to the RCS carousel card width (small 180 DP, medium 296 DP). Size the cards; drop it on every other channel.
 */
enum Width: string
{
    case SMALL = 'small';

    case MEDIUM = 'medium';
}
