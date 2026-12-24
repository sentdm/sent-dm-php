<?php

declare(strict_types=1);

namespace SentDm\Templates\Template;

use SentDm\Core\Concerns\SdkUnion;
use SentDm\Core\Conversion\Contracts\Converter;
use SentDm\Core\Conversion\Contracts\ConverterSource;
use SentDm\Templates\Template\Definition\StlMessage;
use SentDm\Templates\TemplateDefinition;

/**
 * The template's content per channel, in the shape a create or an update takes, so a caller can
 * read what the template says before it sends it.
 *
 * @phpstan-import-type TemplateDefinitionShape from \SentDm\Templates\TemplateDefinition
 * @phpstan-import-type StlMessageShape from \SentDm\Templates\Template\Definition\StlMessage
 *
 * @phpstan-type DefinitionVariants = mixed|null|TemplateDefinition|StlMessage
 * @phpstan-type DefinitionShape = DefinitionVariants|TemplateDefinitionShape|StlMessageShape
 */
final class Definition implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [TemplateDefinition::class, StlMessage::class, 'mixed'];
    }
}
