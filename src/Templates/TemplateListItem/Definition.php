<?php

declare(strict_types=1);

namespace SentDm\Templates\TemplateListItem;

use SentDm\Core\Concerns\SdkUnion;
use SentDm\Core\Conversion\Contracts\Converter;
use SentDm\Core\Conversion\Contracts\ConverterSource;
use SentDm\Templates\StlDocument;
use SentDm\Templates\TemplateDefinition;

/**
 * What the template sends, in the shape a create or an update takes, so a caller can read what the template says
 * before it sends it. For a template written as content (STL), the document of the newest version some channel sends,
 * null while none does. versions on GET /v3/templates/{id} has each version's, and says which one a
 * channel sends.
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
