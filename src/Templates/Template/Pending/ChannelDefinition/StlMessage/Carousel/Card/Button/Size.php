<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Button;

/**
 * Aliases: Webview mode. Group: Buttons and suggested replies. Usage: Map it to the RCS webview mode. Size the in-chat page; drop it on every other channel.
 */
enum Size: string
{
    case FULL = 'full';

    case HALF = 'half';

    case TALL = 'tall';
}
