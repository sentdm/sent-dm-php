<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Button;

/**
 * Aliases: Webview (webview). Group: Buttons and suggested replies. Usage: Map it to the RCS browser or webview choice, or a Telegram Mini App for webview. Open the page in a browser or inside the chat; where a channel opens a browser only, a good candidate to remove.
 */
enum Open: string
{
    case BROWSER = 'browser';

    case WEBVIEW = 'webview';
}
