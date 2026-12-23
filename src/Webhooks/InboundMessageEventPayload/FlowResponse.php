<?php

declare(strict_types=1);

namespace SentDm\Webhooks\InboundMessageEventPayload;

use SentDm\Core\Concerns\SdkUnion;
use SentDm\Core\Conversion\Contracts\Converter;
use SentDm\Core\Conversion\Contracts\ConverterSource;
use SentDm\Webhooks\InboundMessageEventPayload\FlowResponse\SentDmServicesCommonServicesWebhooksContractsInboundFlowResponseWebhookPayload;

/**
 * WhatsApp only: what the contact submitted in a Flow. Omitted on every other message, so their payloads keep the
 * shape they have always had.
 *
 * @phpstan-import-type SentDmServicesCommonServicesWebhooksContractsInboundFlowResponseWebhookPayloadShape from \SentDm\Webhooks\InboundMessageEventPayload\FlowResponse\SentDmServicesCommonServicesWebhooksContractsInboundFlowResponseWebhookPayload
 *
 * @phpstan-type FlowResponseVariants = mixed|null|SentDmServicesCommonServicesWebhooksContractsInboundFlowResponseWebhookPayload
 * @phpstan-type FlowResponseShape = FlowResponseVariants|SentDmServicesCommonServicesWebhooksContractsInboundFlowResponseWebhookPayloadShape
 */
final class FlowResponse implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [
            SentDmServicesCommonServicesWebhooksContractsInboundFlowResponseWebhookPayload::class,
            'mixed',
        ];
    }
}
