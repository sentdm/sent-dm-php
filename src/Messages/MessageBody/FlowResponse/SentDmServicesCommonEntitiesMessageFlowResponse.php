<?php

declare(strict_types=1);

namespace SentDm\Messages\MessageBody\FlowResponse;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * The answers to a WhatsApp Flow, with the message the contact answered. The answers are kept as WhatsApp returned them,
 * keyed by the Flow's own field names, which only the customer who built the Flow knows the meaning of.
 *
 * @phpstan-type SentDmServicesCommonEntitiesMessageFlowResponseShape = array{
 *   answers?: mixed,
 *   flowID?: string|null,
 *   inReplyTo?: string|null,
 *   templateID?: string|null,
 * }
 */
final class SentDmServicesCommonEntitiesMessageFlowResponse implements BaseModel
{
    /** @use SdkModel<SentDmServicesCommonEntitiesMessageFlowResponseShape> */
    use SdkModel;

    #[Optional]
    public mixed $answers;

    /**
     * The Flow the message's button opened, as the message recorded it.
     */
    #[Optional('flowId', nullable: true)]
    public ?string $flowID;

    /**
     * The message whose Flow was submitted; null when the reply names none this customer sent.
     */
    #[Optional(nullable: true)]
    public ?string $inReplyTo;

    /**
     * The template that message was sent from.
     */
    #[Optional('templateId', nullable: true)]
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

    public function withAnswers(mixed $answers): self
    {
        $self = clone $this;
        $self['answers'] = $answers;

        return $self;
    }

    /**
     * The Flow the message's button opened, as the message recorded it.
     */
    public function withFlowID(?string $flowID): self
    {
        $self = clone $this;
        $self['flowID'] = $flowID;

        return $self;
    }

    /**
     * The message whose Flow was submitted; null when the reply names none this customer sent.
     */
    public function withInReplyTo(?string $inReplyTo): self
    {
        $self = clone $this;
        $self['inReplyTo'] = $inReplyTo;

        return $self;
    }

    /**
     * The template that message was sent from.
     */
    public function withTemplateID(?string $templateID): self
    {
        $self = clone $this;
        $self['templateID'] = $templateID;

        return $self;
    }
}
