<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending;

use SentDm\Core\Concerns\SdkUnion;
use SentDm\Core\Conversion\Contracts\Converter;
use SentDm\Core\Conversion\Contracts\ConverterSource;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage;
use SentDm\Templates\TemplateDefinition;

/**
 * Complete definition of a message template including header, body, footer, and buttons (the legacy definition).
 * Legacy definitions are deprecated and stop being accepted on 1 March 2027; write templates as STL (an object with `stlVersion`).
 *
 * @phpstan-import-type TemplateDefinitionShape from \SentDm\Templates\TemplateDefinition
 * @phpstan-import-type StlMessageShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage
 *
 * @phpstan-type ChannelDefinitionVariants = TemplateDefinition|StlMessage
 * @phpstan-type ChannelDefinitionShape = ChannelDefinitionVariants|TemplateDefinitionShape|StlMessageShape
 */
final class ChannelDefinition implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [TemplateDefinition::class, StlMessage::class];
    }
}
