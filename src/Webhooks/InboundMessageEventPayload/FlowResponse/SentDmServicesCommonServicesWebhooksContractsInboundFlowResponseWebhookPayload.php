<?php

declare(strict_types=1);

namespace SentDm\Webhooks\InboundMessageEventPayload\FlowResponse;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * The answers to a WhatsApp Flow and the message whose Flow was submitted.
 *
 * @phpstan-type SentDmServicesCommonServicesWebhooksContractsInboundFlowResponseWebhookPayloadShape = array{
 *   answers?: mixed,
 *   flowID?: string|null,
 *   inReplyTo?: string|null,
 *   templateID?: string|null,
 * }
 */
final class SentDmServicesCommonServicesWebhooksContractsInboundFlowResponseWebhookPayload implements BaseModel
{
    /**
     * @use SdkModel<SentDmServicesCommonServicesWebhooksContractsInboundFlowResponseWebhookPayloadShape>
     */
    use SdkModel;

    /**
     * The answers as WhatsApp returns them, keyed by the Flow's own field names.
     */
    #[Optional]
    public mixed $answers;

    #[Optional('flow_id', nullable: true)]
    public ?string $flowID;

    /**
     * The Sent message whose Flow was submitted; null when the reply names none this account sent.
     */
    #[Optional('in_reply_to', nullable: true)]
    public ?string $inReplyTo;

    #[Optional('template_id', nullable: true)]
    public ?string $templateID;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(
        mixed $answers = null,
        ?string $flowID = null,
        ?string $inReplyTo = null,
        ?string $templateID = null,
    ): self {
        $self = new self;

        null !== $answers && $self['answers'] = $answers;
        null !== $flowID && $self['flowID'] = $flowID;
        null !== $inReplyTo && $self['inReplyTo'] = $inReplyTo;
        null !== $templateID && $self['templateID'] = $templateID;

        return $self;
    }

    /**
     * The answers as WhatsApp returns them, keyed by the Flow's own field names.
     */
    public function withAnswers(mixed $answers): self
    {
        $self = clone $this;
        $self['answers'] = $answers;

        return $self;
    }

    public function withFlowID(?string $flowID): self
    {
        $self = clone $this;
        $self['flowID'] = $flowID;

        return $self;
    }

    /**
     * The Sent message whose Flow was submitted; null when the reply names none this account sent.
     */
    public function withInReplyTo(?string $inReplyTo): self
    {
        $self = clone $this;
        $self['inReplyTo'] = $inReplyTo;

        return $self;
    }

    public function withTemplateID(?string $templateID): self
    {
        $self = clone $this;
        $self['templateID'] = $templateID;

        return $self;
    }
}
