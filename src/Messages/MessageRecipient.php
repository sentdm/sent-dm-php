<?php

declare(strict_types=1);

namespace SentDm\Messages;

use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * What one recipient of a send got, as the API reports it.
 *
 * @phpstan-type MessageRecipientShape = array{
 *   body: string|null, channel: string|null, messageID: string, to: string
 * }
 */
final class MessageRecipient implements BaseModel
{
    /** @use SdkModel<MessageRecipientShape> */
    use SdkModel;

    /**
     * Body preview when available. Automatic routing can show an SMS preview before the final channel is selected. Simulated recipients can omit it.
     */
    #[Required]
    public ?string $body;

    /**
     * Requested channel: sms, whatsapp, rcs or mms. Automatic routing returns sent on live requests and can be null in sandbox.
     */
    #[Required]
    public ?string $channel;

    /**
     * Identifier for tracking this recipient's message.
     */
    #[Required('message_id')]
    public string $messageID;

    /**
     * Recipient as supplied, which can omit the leading plus.
     */
    #[Required]
    public string $to;

    /**
     * `new MessageRecipient()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MessageRecipient::with(body: ..., channel: ..., messageID: ..., to: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MessageRecipient)
     *   ->withBody(...)
     *   ->withChannel(...)
     *   ->withMessageID(...)
     *   ->withTo(...)
     * ```
     */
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
        ?string $body,
        ?string $channel,
        string $messageID,
        string $to
    ): self {
        $self = new self;

        $self['body'] = $body;
        $self['channel'] = $channel;
        $self['messageID'] = $messageID;
        $self['to'] = $to;

        return $self;
    }

    /**
     * Body preview when available. Automatic routing can show an SMS preview before the final channel is selected. Simulated recipients can omit it.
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
