<?php

declare(strict_types=1);

namespace SentDm\Messages;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Messages\MessageBody\FlowResponse;

/**
 * Structured message body format for database storage.
 * Preserves channel-specific components (header, header media, body, footer, buttons, MMS subject
 * and media).
 *
 * Persisted as the messageBody jsonb column on Messages. Every write path goes
 * through MessageUtils.MessageBodyJsonOptions, which writes nulls, so the envelope shape is
 * stable regardless of channel or status. Anything that rebuilds this object field by field — the
 * four IMessageBodyStrategy implementations and MessageUtils.BuildSegmentBody — has to
 * carry every member, or that member is silently dropped on whichever path forgot it.
 *
 * @phpstan-import-type FlowResponseVariants from \SentDm\Messages\MessageBody\FlowResponse
 * @phpstan-import-type MessageButtonShape from \SentDm\Messages\MessageButton
 * @phpstan-import-type MessageMediaShape from \SentDm\Messages\MessageMedia
 * @phpstan-import-type FlowResponseShape from \SentDm\Messages\MessageBody\FlowResponse
 * @phpstan-import-type MessageHeaderMediaShape from \SentDm\Messages\MessageHeaderMedia
 *
 * @phpstan-type MessageBodyShape = array{
 *   buttons?: list<MessageButton|MessageButtonShape>|null,
 *   cardCount?: int|null,
 *   cardMedia?: list<MessageMedia|MessageMediaShape>|null,
 *   content?: string|null,
 *   flowResponse?: FlowResponseShape|null,
 *   footer?: string|null,
 *   header?: string|null,
 *   headerMedia?: null|MessageHeaderMedia|MessageHeaderMediaShape,
 *   media?: list<MessageMedia|MessageMediaShape>|null,
 *   subject?: string|null,
 * }
 */
final class MessageBody implements BaseModel
{
    /** @use SdkModel<MessageBodyShape> */
    use SdkModel;

    /** @var list<MessageButton>|null $buttons */
    #[Optional(list: MessageButton::class, nullable: true)]
    public ?array $buttons;

    /**
     * How many RCS rich cards the message sent in its card message: one is a standalone card, more is a carousel. Null
     * on every other message, and on a card message recorded before it was kept (RcsBillingUnits then counts
     * CardMedia). CardMedia cannot say it, as a card needs no image.
     */
    #[Optional(nullable: true)]
    public ?int $cardCount;

    /**
     * The images and videos of the RCS rich cards a message sent, in card order; null on every other message. The
     * cards' titles and descriptions are lines of Content and their suggestions are in
     * Buttons, so history and the inbox show them as they show any message.
     *
     * Not Media: a replay resends that as the request's attachments
     * (MessageReplayCommandBuilder), which would turn a card's picture into an MMS attachment or a WhatsApp
     * header on the next attempt.
     *
     * @var list<MessageMedia>|null $cardMedia
     */
    #[Optional(list: MessageMedia::class, nullable: true)]
    public ?array $cardMedia;

    #[Optional]
    public ?string $content;

    /**
     * WhatsApp only: what a contact submitted in a Flow, on the inbound message that carried it; null on every other
     * message. Written once, when the inbound message is stored, so the outbound rebuilds never meet it.
     *
     * @var FlowResponseVariants|null $flowResponse
     */
    #[Optional(union: FlowResponse::class, nullable: true)]
    public mixed $flowResponse;

    #[Optional(nullable: true)]
    public ?string $footer;

    #[Optional(nullable: true)]
    public ?string $header;

    /**
     * The media asset that rode a message's header, recorded as sent.
     */
    #[Optional(nullable: true)]
    public ?MessageHeaderMedia $headerMedia;

    /**
     * Media recorded with the message, including MMS attachments, RCS files and template media,
     * and captured inbound attachments.
     *
     * Persisted rather than derived because a resend and a curfew release rebuild the send from
     * the stored row — MessageReplayCommandBuilder reads templateId and
     * templateVariables and nothing else — so media that lives only on the original request
     * would silently turn a replayed MMS into a text message.
     *
     * @var list<MessageMedia>|null $media
     */
    #[Optional(list: MessageMedia::class, nullable: true)]
    public ?array $media;

    /**
     * MMS subject line. Null on every other channel.
     */
    #[Optional(nullable: true)]
    public ?string $subject;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<MessageButton|MessageButtonShape>|null $buttons
     * @param list<MessageMedia|MessageMediaShape>|null $cardMedia
     * @param FlowResponseShape|null $flowResponse
     * @param MessageHeaderMedia|MessageHeaderMediaShape|null $headerMedia
     * @param list<MessageMedia|MessageMediaShape>|null $media
     */
    public static function with(
        ?array $buttons = null,
        ?int $cardCount = null,
        ?array $cardMedia = null,
        ?string $content = null,
        mixed $flowResponse = null,
        ?string $footer = null,
        ?string $header = null,
        MessageHeaderMedia|array|null $headerMedia = null,
        ?array $media = null,
        ?string $subject = null,
    ): self {
        $self = new self;

        null !== $buttons && $self['buttons'] = $buttons;
        null !== $cardCount && $self['cardCount'] = $cardCount;
        null !== $cardMedia && $self['cardMedia'] = $cardMedia;
        null !== $content && $self['content'] = $content;
        null !== $flowResponse && $self['flowResponse'] = $flowResponse;
        null !== $footer && $self['footer'] = $footer;
        null !== $header && $self['header'] = $header;
        null !== $headerMedia && $self['headerMedia'] = $headerMedia;
        null !== $media && $self['media'] = $media;
        null !== $subject && $self['subject'] = $subject;

        return $self;
    }

    /**
     * @param list<MessageButton|MessageButtonShape>|null $buttons
     */
    public function withButtons(?array $buttons): self
    {
        $self = clone $this;
        $self['buttons'] = $buttons;

        return $self;
    }

    /**
     * How many RCS rich cards the message sent in its card message: one is a standalone card, more is a carousel. Null
     * on every other message, and on a card message recorded before it was kept (RcsBillingUnits then counts
     * CardMedia). CardMedia cannot say it, as a card needs no image.
     */
    public function withCardCount(?int $cardCount): self
    {
        $self = clone $this;
        $self['cardCount'] = $cardCount;

        return $self;
    }

    /**
     * The images and videos of the RCS rich cards a message sent, in card order; null on every other message. The
     * cards' titles and descriptions are lines of Content and their suggestions are in
     * Buttons, so history and the inbox show them as they show any message.
     *
     * Not Media: a replay resends that as the request's attachments
     * (MessageReplayCommandBuilder), which would turn a card's picture into an MMS attachment or a WhatsApp
     * header on the next attempt.
     *
     * @param list<MessageMedia|MessageMediaShape>|null $cardMedia
     */
    public function withCardMedia(?array $cardMedia): self
    {
        $self = clone $this;
        $self['cardMedia'] = $cardMedia;

        return $self;
    }

    public function withContent(string $content): self
    {
        $self = clone $this;
        $self['content'] = $content;

        return $self;
    }

    /**
     * WhatsApp only: what a contact submitted in a Flow, on the inbound message that carried it; null on every other
     * message. Written once, when the inbound message is stored, so the outbound rebuilds never meet it.
     *
     * @param FlowResponseShape|null $flowResponse
     */
    public function withFlowResponse(mixed $flowResponse): self
    {
        $self = clone $this;
        $self['flowResponse'] = $flowResponse;

        return $self;
    }

    public function withFooter(?string $footer): self
    {
        $self = clone $this;
        $self['footer'] = $footer;

        return $self;
    }

    public function withHeader(?string $header): self
    {
        $self = clone $this;
        $self['header'] = $header;

        return $self;
    }

    /**
     * The media asset that rode a message's header, recorded as sent.
     *
     * @param MessageHeaderMedia|MessageHeaderMediaShape|null $headerMedia
     */
    public function withHeaderMedia(
        MessageHeaderMedia|array|null $headerMedia
    ): self {
        $self = clone $this;
        $self['headerMedia'] = $headerMedia;

        return $self;
    }

    /**
     * Media recorded with the message, including MMS attachments, RCS files and template media,
     * and captured inbound attachments.
     *
     * Persisted rather than derived because a resend and a curfew release rebuild the send from
     * the stored row — MessageReplayCommandBuilder reads templateId and
     * templateVariables and nothing else — so media that lives only on the original request
     * would silently turn a replayed MMS into a text message.
     *
     * @param list<MessageMedia|MessageMediaShape>|null $media
     */
    public function withMedia(?array $media): self
    {
        $self = clone $this;
        $self['media'] = $media;

        return $self;
    }

    /**
     * MMS subject line. Null on every other channel.
     */
    public function withSubject(?string $subject): self
    {
        $self = clone $this;
        $self['subject'] = $subject;

        return $self;
    }
}
