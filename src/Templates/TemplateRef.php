<?php

declare(strict_types=1);

namespace SentDm\Templates;

use SentDm\Core\Concerns\SdkUnion;
use SentDm\Core\Conversion\Contracts\Converter;
use SentDm\Core\Conversion\Contracts\ConverterSource;
use SentDm\Templates\TemplateRef\UnionMember0;
use SentDm\Templates\TemplateRef\UnionMember1;
use SentDm\Templates\TemplateRef\UnionMember2;

/**
 * SDK-style template reference: resolve by id, by slug or by name (exactly one), with optional parameters.
 *
 * @phpstan-import-type UnionMember0Shape from \SentDm\Templates\TemplateRef\UnionMember0
 * @phpstan-import-type UnionMember1Shape from \SentDm\Templates\TemplateRef\UnionMember1
 * @phpstan-import-type UnionMember2Shape from \SentDm\Templates\TemplateRef\UnionMember2
 *
 * @phpstan-type TemplateRefVariants = UnionMember0|UnionMember1|UnionMember2
 * @phpstan-type TemplateRefShape = TemplateRefVariants|UnionMember0Shape|UnionMember1Shape|UnionMember2Shape
 */
final class TemplateRef implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [UnionMember0::class, UnionMember1::class, UnionMember2::class];
    }
}
