<?php

declare(strict_types=1);

namespace SentDm\Messages;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * What one recipient of a send got, as the API reports it.
 *
 * @phpstan-type MessageRecipientShape = array{
 *   body?: string|null,
 *   channel?: string|null,
 *   messageID?: string|null,
 *   to?: string|null,
 * }
 */
final class MessageRecipient implements BaseModel
{
    /** @use SdkModel<MessageRecipientShape> */
    use SdkModel;

    /**
     * Body preview when available. Automatic routing can show an SMS preview before the final channel is selected. A preview longer than 4,096 characters is cut there. Simulated recipients can omit it.
     */
    #[Optional(nullable: true)]
    public ?string $body;

    /**
     * Requested channel: sms, whatsapp, rcs or mms. Automatic routing returns sent on live requests and can be null in sandbox.
     */
    #[Optional(nullable: true)]
    public ?string $channel;

    /**
     * Identifier for tracking this recipient's message.
     */
    #[Optional('message_id')]
    public ?string $messageID;

    /**
     * Recipient as supplied, which can omit the leading plus.
     */
    #[Optional]
    public ?string $to;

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
        ?string $body = null,
        ?string $channel = null,
        ?string $messageID = null,
        ?string $to = null,
    ): self {
        $self = new self;

        null !== $body && $self['body'] = $body;
        null !== $channel && $self['channel'] = $channel;
        null !== $messageID && $self['messageID'] = $messageID;
        null !== $to && $self['to'] = $to;

        return $self;
    }

    /**
     * Body preview when available. Automatic routing can show an SMS preview before the final channel is selected. A preview longer than 4,096 characters is cut there. Simulated recipients can omit it.
     */
    public function withBody(?string $body): self
    {
        $self = clone $this;
        $self['body'] = $body;

        return $self;
    }

    /**
     * Requested channel: sms, whatsapp, rcs or mms. Automatic routing returns sent on live requests and can be null in sandbox.
     */
    public function withChannel(?string $channel): self
    {
        $self = clone $this;
        $self['channel'] = $channel;

        return $self;
    }

    /**
     * Identifier for tracking this recipient's message.
     */
    public function withMessageID(string $messageID): self
    {
        $self = clone $this;
        $self['messageID'] = $messageID;

        return $self;
    }

    /**
     * Recipient as supplied, which can omit the leading plus.
     */
    public function withTo(string $to): self
    {
        $self = clone $this;
        $self['to'] = $to;

        return $self;
    }
}
