<?php

declare(strict_types=1);

namespace SentDm\Templates;

use SentDm\Core\Concerns\SdkUnion;
use SentDm\Core\Conversion\Contracts\Converter;
use SentDm\Core\Conversion\Contracts\ConverterSource;

/**
 * What a template sends: a legacy definition, or an STL document (an object with `stlVersion`).
 *
 * @phpstan-import-type TemplateDefinitionShape from \SentDm\Templates\TemplateDefinition
 * @phpstan-import-type StlDocumentShape from \SentDm\Templates\StlDocument
 *
 * @phpstan-type AnyTemplateDefinitionVariants = TemplateDefinition|StlDocument
 * @phpstan-type AnyTemplateDefinitionShape = AnyTemplateDefinitionVariants|TemplateDefinitionShape|StlDocumentShape
 */
final class AnyTemplateDefinition implements ConverterSource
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
