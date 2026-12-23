<?php

declare(strict_types=1);

namespace SentDm\Templates\Template;

use SentDm\Core\Concerns\SdkUnion;
use SentDm\Core\Conversion\Contracts\Converter;
use SentDm\Core\Conversion\Contracts\ConverterSource;
use SentDm\Templates\Template\Pending\SentDmServicesEndpointsCustomerApIv3TemplatesResponsesTemplatePendingVersionResponse;

/**
 * List and detail reads can return a newer version awaiting review (PENDING) or rejected
 * (REJECTED). Null otherwise, including on creation and update.
 *
 * @phpstan-import-type SentDmServicesEndpointsCustomerApIv3TemplatesResponsesTemplatePendingVersionResponseShape from \SentDm\Templates\Template\Pending\SentDmServicesEndpointsCustomerApIv3TemplatesResponsesTemplatePendingVersionResponse
 *
 * @phpstan-type PendingVariants = mixed|null|SentDmServicesEndpointsCustomerApIv3TemplatesResponsesTemplatePendingVersionResponse
 * @phpstan-type PendingShape = PendingVariants|SentDmServicesEndpointsCustomerApIv3TemplatesResponsesTemplatePendingVersionResponseShape
 */
final class Pending implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [
            SentDmServicesEndpointsCustomerApIv3TemplatesResponsesTemplatePendingVersionResponse::class,
            'mixed',
        ];
    }
}
