<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Offer;

use SentDm\Core\Concerns\SdkUnion;
use SentDm\Core\Conversion\Contracts\Converter;
use SentDm\Core\Conversion\Contracts\ConverterSource;

/**
 * Aliases: Expiry date. Group: Commerce and offers. Usage: Map it to the offer's expiry date. Say when the offer ends. May be a variable ({{name}}) filled with an ISO 8601 date-time per send. Required unless countdown is false.
 *
 * @phpstan-type ExpiryVariants = mixed|string
 * @phpstan-type ExpiryShape = ExpiryVariants
 */
final class Expiry implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return ['mixed', 'string'];
    }
}
