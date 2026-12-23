<?php

declare(strict_types=1);

namespace SentDm\Webhooks;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Webhooks\InboundMessageEventPayload\FlowResponse;

/**
 * Body of a message.received event. Delivered when a contact messages one of your numbers.
 *
 * @phpstan-import-type FlowResponseVariants from \SentDm\Webhooks\InboundMessageEventPayload\FlowResponse
 * @phpstan-import-type FlowResponseShape from \SentDm\Webhooks\InboundMessageEventPayload\FlowResponse
 * @phpstan-import-type InboundMediaShape from \SentDm\Webhooks\InboundMedia
 *
 * @phpstan-type InboundMessageEventPayloadShape = array{
 *   inboundNumber: string,
 *   receivedAt: string,
 *   accountID?: string|null,
 *   channel?: string|null,
 *   currency?: string|null,
 *   flowResponse?: FlowResponseShape|null,
 *   media?: list<InboundMedia|InboundMediaShape>|null,
 *   messageID?: string|null,
 *   outboundNumber?: string|null,
 *   price?: float|null,
 *   referral?: mixed,
 *   segments?: int|null,
 *   sentAgentID?: string|null,
 *   sentInstanceID?: string|null,
 *   text?: string|null,
 *   updatedAt?: string|null,
 * }
 */
final class InboundMessageEventPayload implements BaseModel
{
    /** @use SdkModel<InboundMessageEventPayloadShape> */
    use SdkModel;

    /**
     * The contact's number in E.164 format, meaning the number the message came from.
     */
    #[Required('inbound_number')]
    public string $inboundNumber;

    /**
     * When the message was received, in UTC (yyyy-MM-ddTHH:mm:ssZ).
     */
    #[Required('received_at')]
    public string $receivedAt;

    /**
     * The account the message belongs to.
     */
    #[Optional('account_id')]
    public ?string $accountID;

    /**
     * The channel the message arrived on, for example sms or mms.
     */
    #[Optional]
    public ?string $channel;

    /**
     * The currency of price: always USD. Sent with price and omitted without it.
     */
    #[Optional(nullable: true)]
    public ?string $currency;

    /**
     * WhatsApp only: what the contact submitted in a Flow. Omitted on every other message, so their payloads keep the
     * shape they have always had.
     *
     * @var FlowResponseVariants|null $flowResponse
     */
    #[Optional('flow_response', union: FlowResponse::class, nullable: true)]
    public mixed $flowResponse;

    /**
     * Attachments the contact sent, present only on channels that carry them (mms today) and
     * omitted otherwise. Some inbound MMS routes forward text only: their attachments are unavailable
     * both here and on the stored message.
     *
     * Each url points at the carrier's own copy of the file — sent.dm records where the
     * attachment is, not the attachment itself. The link is unauthenticated and expires on the
     * carrier's schedule, which differs between them: assume days, not months. Download what you need
     * on receipt; re-reading the message through GET /v3/messages/{id} returns the same stored
     * link, not a fresh one, so once it lapses the entry remains with whatever the carrier declared
     * about the file but the file is no longer reachable.
     *
     * @var list<InboundMedia>|null $media
     */
    #[Optional(list: InboundMedia::class, nullable: true)]
    public ?array $media;

    /**
     * The inbound message.
     */
    #[Optional('message_id')]
    public ?string $messageID;

    /**
     * Your number in E.164 format, meaning the number the message was addressed to.
     */
    #[Optional('outbound_number')]
    public ?string $outboundNumber;

    /**
     * What receiving this message was charged, in USD. Omitted when it cost nothing.
     */
    #[Optional(nullable: true)]
    public ?float $price;

    /**
     * The ad the contact tapped to start the conversation, present only on whatsapp
     * messages sent from a Click to WhatsApp ad and omitted entirely otherwise.
     *
     * This is Meta's referral object passed through unchanged, with Meta's field names and
     * nesting: source_url, source_id, source_type, headline, body,
     * media_type, image_url (image ads), video_url and thumbnail_url (video
     * ads), ctwa_clid and welcome_message.text. Which fields appear is Meta's decision:
     * ctwa_clid in particular is not sent for ads shown in WhatsApp Status, so treat every field
     * as optional.
     */
    #[Optional(nullable: true)]
    public mixed $referral;

    /**
     * The segments Price was charged for: always 1 for a received message. Omitted with
     *             price.
     */
    #[Optional(nullable: true)]
    public ?int $segments;

    /**
     * The Sent agent whose conversation this reply arrived in, when the contact is in one, as on the messages it sent.
     * Absent otherwise.
     */
    #[Optional('sent_agent_id', nullable: true)]
    public ?string $sentAgentID;

    /**
     * The conversation (agent × contact) the reply belongs to, when it belongs to one.
     */
    #[Optional('sent_instance_id', nullable: true)]
    public ?string $sentInstanceID;

    /**
     * The message body. Sent as null when the inbound message carried no text, for
     * example a media-only message. The field is always present, so read it and check for null
     * rather than checking whether the key exists.
     */
    #[Optional(nullable: true)]
    public ?string $text;

    /**
     * When the message was received, in UTC (yyyy-MM-ddTHH:mm:ssZ). Same value as
     * ReceivedAt, kept for envelope consistency with outbound events.
     */
    #[Optional('updated_at')]
    public ?string $updatedAt;

    /**
     * `new InboundMessageEventPayload()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * InboundMessageEventPayload::with(inboundNumber: ..., receivedAt: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new InboundMessageEventPayload)->withInboundNumber(...)->withReceivedAt(...)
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
     *
     * @param FlowResponseShape|null $flowResponse
     * @param list<InboundMedia|InboundMediaShape>|null $media
     */
    public static function with(
        string $inboundNumber,
        string $receivedAt,
        ?string $accountID = null,
        ?string $channel = null,
        ?string $currency = null,
        mixed $flowResponse = null,
        ?array $media = null,
        ?string $messageID = null,
        ?string $outboundNumber = null,
        ?float $price = null,
        mixed $referral = null,
        ?int $segments = null,
        ?string $sentAgentID = null,
        ?string $sentInstanceID = null,
        ?string $text = null,
        ?string $updatedAt = null,
    ): self {
        $self = new self;

        $self['inboundNumber'] = $inboundNumber;
        $self['receivedAt'] = $receivedAt;

        null !== $accountID && $self['accountID'] = $accountID;
        null !== $channel && $self['channel'] = $channel;
        null !== $currency && $self['currency'] = $currency;
        null !== $flowResponse && $self['flowResponse'] = $flowResponse;
        null !== $media && $self['media'] = $media;
        null !== $messageID && $self['messageID'] = $messageID;
        null !== $outboundNumber && $self['outboundNumber'] = $outboundNumber;
        null !== $price && $self['price'] = $price;
        null !== $referral && $self['referral'] = $referral;
        null !== $segments && $self['segments'] = $segments;
        null !== $sentAgentID && $self['sentAgentID'] = $sentAgentID;
        null !== $sentInstanceID && $self['sentInstanceID'] = $sentInstanceID;
        null !== $text && $self['text'] = $text;
        null !== $updatedAt && $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * The contact's number in E.164 format, meaning the number the message came from.
     */
    public function withInboundNumber(string $inboundNumber): self
    {
        $self = clone $this;
        $self['inboundNumber'] = $inboundNumber;

        return $self;
    }

    /**
     * When the message was received, in UTC (yyyy-MM-ddTHH:mm:ssZ).
     */
    public function withReceivedAt(string $receivedAt): self
    {
        $self = clone $this;
        $self['receivedAt'] = $receivedAt;

        return $self;
    }

    /**
     * The account the message belongs to.
     */
    public function withAccountID(string $accountID): self
    {
        $self = clone $this;
        $self['accountID'] = $accountID;

        return $self;
    }

    /**
     * The channel the message arrived on, for example sms or mms.
     */
    public function withChannel(string $channel): self
    {
        $self = clone $this;
        $self['channel'] = $channel;

        return $self;
    }

    /**
     * The currency of price: always USD. Sent with price and omitted without it.
     */
    public function withCurrency(?string $currency): self
    {
        $self = clone $this;
        $self['currency'] = $currency;

        return $self;
    }

    /**
     * WhatsApp only: what the contact submitted in a Flow. Omitted on every other message, so their payloads keep the
     * shape they have always had.
     *
     * @param FlowResponseShape|null $flowResponse
     */
    public function withFlowResponse(mixed $flowResponse): self
    {
        $self = clone $this;
        $self['flowResponse'] = $flowResponse;

        return $self;
    }

    /**
     * Attachments the contact sent, present only on channels that carry them (mms today) and
     * omitted otherwise. Some inbound MMS routes forward text only: their attachments are unavailable
     * both here and on the stored message.
     *
     * Each url points at the carrier's own copy of the file — sent.dm records where the
     * attachment is, not the attachment itself. The link is unauthenticated and expires on the
     * carrier's schedule, which differs between them: assume days, not months. Download what you need
     * on receipt; re-reading the message through GET /v3/messages/{id} returns the same stored
     * link, not a fresh one, so once it lapses the entry remains with whatever the carrier declared
     * about the file but the file is no longer reachable.
     *
     * @param list<InboundMedia|InboundMediaShape>|null $media
     */
    public function withMedia(?array $media): self
    {
        $self = clone $this;
        $self['media'] = $media;

        return $self;
    }

    /**
     * The inbound message.
     */
    public function withMessageID(string $messageID): self
    {
        $self = clone $this;
        $self['messageID'] = $messageID;

        return $self;
    }

    /**
     * Your number in E.164 format, meaning the number the message was addressed to.
     */
    public function withOutboundNumber(string $outboundNumber): self
    {
        $self = clone $this;
        $self['outboundNumber'] = $outboundNumber;

        return $self;
    }

    /**
     * What receiving this message was charged, in USD. Omitted when it cost nothing.
     */
    public function withPrice(?float $price): self
    {
        $self = clone $this;
        $self['price'] = $price;

        return $self;
    }

    /**
     * The ad the contact tapped to start the conversation, present only on whatsapp
     * messages sent from a Click to WhatsApp ad and omitted entirely otherwise.
     *
     * This is Meta's referral object passed through unchanged, with Meta's field names and
     * nesting: source_url, source_id, source_type, headline, body,
     * media_type, image_url (image ads), video_url and thumbnail_url (video
     * ads), ctwa_clid and welcome_message.text. Which fields appear is Meta's decision:
     * ctwa_clid in particular is not sent for ads shown in WhatsApp Status, so treat every field
     * as optional.
     */
    public function withReferral(mixed $referral): self
    {
        $self = clone $this;
        $self['referral'] = $referral;

        return $self;
    }

    /**
     * The segments Price was charged for: always 1 for a received message. Omitted with
     *             price.
     */
    public function withSegments(?int $segments): self
    {
        $self = clone $this;
        $self['segments'] = $segments;

        return $self;
    }

    /**
     * The Sent agent whose conversation this reply arrived in, when the contact is in one, as on the messages it sent.
     * Absent otherwise.
     */
    public function withSentAgentID(?string $sentAgentID): self
    {
        $self = clone $this;
        $self['sentAgentID'] = $sentAgentID;

        return $self;
    }

    /**
     * The conversation (agent × contact) the reply belongs to, when it belongs to one.
     */
    public function withSentInstanceID(?string $sentInstanceID): self
    {
        $self = clone $this;
        $self['sentInstanceID'] = $sentInstanceID;

        return $self;
    }

    /**
     * The message body. Sent as null when the inbound message carried no text, for
     * example a media-only message. The field is always present, so read it and check for null
     * rather than checking whether the key exists.
     */
    public function withText(?string $text): self
    {
        $self = clone $this;
        $self['text'] = $text;

        return $self;
    }

    /**
     * When the message was received, in UTC (yyyy-MM-ddTHH:mm:ssZ). Same value as
     * ReceivedAt, kept for envelope consistency with outbound events.
     */
    public function withUpdatedAt(string $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
