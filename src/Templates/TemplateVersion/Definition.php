<?php

declare(strict_types=1);

namespace SentDm\Templates\TemplateVersion;

use SentDm\Core\Concerns\SdkUnion;
use SentDm\Core\Conversion\Contracts\Converter;
use SentDm\Core\Conversion\Contracts\ConverterSource;
use SentDm\Templates\StlDocument;
use SentDm\Templates\TemplateDefinition;

/**
 * The version's content.
 *
 * @phpstan-import-type TemplateDefinitionShape from \SentDm\Templates\TemplateDefinition
 * @phpstan-import-type StlDocumentShape from \SentDm\Templates\StlDocument
 *
 * @phpstan-type DefinitionVariants = TemplateDefinition|StlDocument
 * @phpstan-type DefinitionShape = DefinitionVariants|TemplateDefinitionShape|StlDocumentShape
 */
final class Definition implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [TemplateDefinition::class, StlDocument::class];
    }
}
