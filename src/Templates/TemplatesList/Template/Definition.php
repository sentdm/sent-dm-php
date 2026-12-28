<?php

declare(strict_types=1);

namespace SentDm\Templates\TemplatesList\Template;

use SentDm\Core\Concerns\SdkUnion;
use SentDm\Core\Conversion\Contracts\Converter;
use SentDm\Core\Conversion\Contracts\ConverterSource;
use SentDm\Templates\TemplateDefinition;
use SentDm\Templates\TemplatesList\Template\Definition\StlMessage;

/**
 * What the template sends, in the shape a create or an update takes, so a caller can read what the template says
 * before it sends it. For a template written as content (STL), the document of the newest version some channel sends,
 * null while none does. versions on GET /v3/templates/{id} has each version's, and says which one a
 * channel sends.
 *
 * @phpstan-import-type TemplateDefinitionShape from \SentDm\Templates\TemplateDefinition
 * @phpstan-import-type StlMessageShape from \SentDm\Templates\TemplatesList\Template\Definition\StlMessage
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
