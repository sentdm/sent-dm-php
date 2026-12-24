<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending;

use SentDm\Core\Concerns\SdkUnion;
use SentDm\Core\Conversion\Contracts\Converter;
use SentDm\Core\Conversion\Contracts\ConverterSource;
use SentDm\Templates\Template\Pending\Definition\StlMessage;
use SentDm\Templates\TemplateDefinition;

/**
 * For a template written as content (STL): the draft's content, when it differs from what the template sends.
 *
 * @phpstan-import-type TemplateDefinitionShape from \SentDm\Templates\TemplateDefinition
 * @phpstan-import-type StlMessageShape from \SentDm\Templates\Template\Pending\Definition\StlMessage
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
