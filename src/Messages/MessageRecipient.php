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
     * Resolved template body for this recipient's channel, or null when the channel is auto-detected.
     */
    #[Required]
    public ?string $body;

    /**
     * Channel this message will be sent on — sms, whatsapp — or null to auto-detect.
     */
    #[Required]
    public ?string $channel;

    /**
     * Identifier for tracking this recipient's message.
     */
    #[Required('message_id')]
    public string $messageID;

    /**
     * Phone number in E.164 format.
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
     * Resolved template body for this recipient's channel, or null when the channel is auto-detected.
     */
    public function withBody(?string $body): self
    {
        $self = clone $this;
        $self['body'] = $body;

        return $self;
    }

    /**
     * Channel this message will be sent on — sms, whatsapp — or null to auto-detect.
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
     * Phone number in E.164 format.
     */
    public function withTo(string $to): self
    {
        $self = clone $this;
        $self['to'] = $to;

        return $self;
    }
}
