<?php

declare(strict_types=1);

namespace SentDm\Messages\MessageBody;

use SentDm\Core\Concerns\SdkUnion;
use SentDm\Core\Conversion\Contracts\Converter;
use SentDm\Core\Conversion\Contracts\ConverterSource;
use SentDm\Messages\MessageBody\FlowResponse\SentDmServicesCommonEntitiesMessageFlowResponse;

/**
 * WhatsApp only: what a contact submitted in a Flow, on the inbound message that carried it; null on every other
 * message. Written once, when the inbound message is stored, so the outbound rebuilds never meet it.
 *
 * @phpstan-import-type SentDmServicesCommonEntitiesMessageFlowResponseShape from \SentDm\Messages\MessageBody\FlowResponse\SentDmServicesCommonEntitiesMessageFlowResponse
 *
 * @phpstan-type FlowResponseVariants = mixed|null|SentDmServicesCommonEntitiesMessageFlowResponse
 * @phpstan-type FlowResponseShape = FlowResponseVariants|SentDmServicesCommonEntitiesMessageFlowResponseShape
 */
final class FlowResponse implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [SentDmServicesCommonEntitiesMessageFlowResponse::class, 'mixed'];
    }
}
