<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Auth;

/**
 * Aliases: OTP button; Copy code (copyCode); One-tap (oneTap). Group: Payments and authentication. Usage: Map it to the WhatsApp authentication button type. Let the recipient copy or autofill the code in one tap; drop it on channels without code buttons.
 */
enum Delivery: string
{
    case COPY_CODE = 'copyCode';

    case ONE_TAP = 'oneTap';
}
