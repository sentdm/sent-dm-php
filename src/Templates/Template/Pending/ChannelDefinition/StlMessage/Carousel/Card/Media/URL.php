<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Media;

use SentDm\Core\Concerns\SdkUnion;
use SentDm\Core\Conversion\Contracts\Converter;
use SentDm\Core\Conversion\Contracts\ConverterSource;

/**
 * Aliases: Media URL. Group: Media attachments. Usage: Read it to fetch or upload the file for the channel. Point to the file; never remove it. May be a variable alone ({{name}}) or contain variables, filled per send, so an approved template can send a different file each time.
 *
 * @phpstan-type URLVariants = mixed|string
 * @phpstan-type URLShape = URLVariants
 */
final class URL implements ConverterSource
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
