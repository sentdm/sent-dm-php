<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Button;

/**
 * Aliases: Quick reply, Suggested reply, Callback (reply); URL button, Open URL, Mini App, Web app (url); Phone number, Dial (call); Copy code, Copy-text, Coupon code (copyCode); Share location, Request location (shareLocation); View location (viewLocation); Create calendar event (calendar); WhatsApp Flow (flow). Group: Buttons and suggested replies. Usage: Read it to pick the channel's button kind. Do the right thing on tap; drop the button where a channel lacks the kind.
 */
enum Type: string
{
    case REPLY = 'reply';

    case URL = 'url';

    case CALL = 'call';

    case COPY_CODE = 'copyCode';

    case SHARE_LOCATION = 'shareLocation';

    case VIEW_LOCATION = 'viewLocation';

    case CALENDAR = 'calendar';

    case FLOW = 'flow';
}
