<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Button\Location;

use SentDm\Core\Concerns\SdkUnion;
use SentDm\Core\Conversion\Contracts\Converter;
use SentDm\Core\Conversion\Contracts\ConverterSource;

/**
 * Aliases: none. Group: Location and contact. Usage: Map it to the location's longitude. Place the pin; never remove it. May be a variable ({{name}}) filled with a number per send.
 *
 * @phpstan-type LongitudeVariants = float|string
 * @phpstan-type LongitudeShape = LongitudeVariants
 */
final class Longitude implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return ['float', 'string'];
    }
}
