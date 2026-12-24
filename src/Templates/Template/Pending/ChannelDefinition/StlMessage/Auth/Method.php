<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Auth;

/**
 * Aliases: OTP (otp). Group: Payments and authentication. Usage: Read it to choose the kind of authentication; STL 1.0 has one-time codes only. Never remove it.
 */
enum Method: string
{
    case OTP = 'otp';
}
