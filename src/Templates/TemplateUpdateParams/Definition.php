<?php

declare(strict_types=1);

namespace SentDm\Templates\TemplateUpdateParams;

use SentDm\Core\Concerns\SdkUnion;
use SentDm\Core\Conversion\Contracts\Converter;
use SentDm\Core\Conversion\Contracts\ConverterSource;
use SentDm\Templates\TemplateDefinition;
use SentDm\Templates\TemplateUpdateParams\Definition\StlMessage;

/**
 * A legacy definition (header, body, footer, buttons), or an STL document (an object with `stlVersion`, see stl.schema.json).
 * An STL document is accepted on an STL template only.
 * Legacy definitions are deprecated and stop being accepted on 1 March 2027; write templates as STL (an object with `stlVersion`).
 *
 * @phpstan-import-type TemplateDefinitionShape from \SentDm\Templates\TemplateDefinition
 * @phpstan-import-type StlMessageShape from \SentDm\Templates\TemplateUpdateParams\Definition\StlMessage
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
