<?php

declare(strict_types=1);

namespace SentDm\Messages;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Messages\MessageSendResult\Status;

/**
 * The result of a multi-recipient send.
 *
 * Declared here rather than in the service layer. POST /v3/messages used to publish
 * MessageSendResult — a type in Common.Services.Messaging.Contracts — so the public contract was
 * whatever the send service happened to return, and changing that service for an internal reason changed the
 * API. The service keeps its result; this is what a caller sees, and the mapping between them is a decision the
 * endpoint makes.
 *
 * The shape of an immediate send: it never has a scheduled_at key. A send that carried
 * scheduled_at is a ScheduledSendMessageResponse, and the endpoint decides which of the two to
 * answer with. From always returns this type.
 *
 * @phpstan-import-type MessageRecipientShape from \SentDm\Messages\MessageRecipient
 *
 * @phpstan-type MessageSendResultShape = array{
 *   recipients: list<MessageRecipient|MessageRecipientShape>,
 *   status: Status|value-of<Status>,
 *   templateID: string,
 *   templateName: string,
 *   scheduledAt?: \DateTimeInterface|null,
 * }
 */
final class MessageSendResult implements BaseModel
{
    /** @use SdkModel<MessageSendResultShape> */
    use SdkModel;

    /** @var list<MessageRecipient> $recipients */
    #[Required(list: MessageRecipient::class)]
    public array $recipients;

    /**
     * QUEUED: the batch is accepted. A request that carried scheduled_at is QUEUED
     *             here too; each message moves to SCHEDULED once it is held, as GET /v3/messages/{id} and the
     *             message.scheduled webhook report.
     *
     * @var value-of<Status> $status
     */
    #[Required(enum: Status::class)]
    public string $status;

    #[Required('template_id')]
    public string $templateID;

    #[Required('template_name')]
    public string $templateName;

    /**
     * UTC release time when the message was scheduled. Omitted for immediate sends.
     */
    #[Optional('scheduled_at')]
    public ?\DateTimeInterface $scheduledAt;

    /**
     * `new MessageSendResult()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MessageSendResult::with(
     *   recipients: ..., status: ..., templateID: ..., templateName: ...
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MessageSendResult)
     *   ->withRecipients(...)
     *   ->withStatus(...)
     *   ->withTemplateID(...)
     *   ->withTemplateName(...)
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
     * @param list<MessageRecipient|MessageRecipientShape> $recipients
     * @param Status|value-of<Status> $status
     */
    public static function with(
        array $recipients,
        Status|string $status,
        string $templateID,
        string $templateName,
        ?\DateTimeInterface $scheduledAt = null,
    ): self {
        $self = new self;

        $self['recipients'] = $recipients;
        $self['status'] = $status;
        $self['templateID'] = $templateID;
        $self['templateName'] = $templateName;

        null !== $scheduledAt && $self['scheduledAt'] = $scheduledAt;

        return $self;
    }

    /**
     * @param list<MessageRecipient|MessageRecipientShape> $recipients
     */
    public function withRecipients(array $recipients): self
    {
        $self = clone $this;
        $self['recipients'] = $recipients;

        return $self;
    }

    /**
     * QUEUED: the batch is accepted. A request that carried scheduled_at is QUEUED
     *             here too; each message moves to SCHEDULED once it is held, as GET /v3/messages/{id} and the
     *             message.scheduled webhook report.
     *
     * @param Status|value-of<Status> $status
     */
    public function withStatus(Status|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    public function withTemplateID(string $templateID): self
    {
        $self = clone $this;
        $self['templateID'] = $templateID;

        return $self;
    }

    public function withTemplateName(string $templateName): self
    {
        $self = clone $this;
        $self['templateName'] = $templateName;

        return $self;
    }

    /**
     * UTC release time when the message was scheduled. Omitted for immediate sends.
     */
    public function withScheduledAt(\DateTimeInterface $scheduledAt): self
    {
        $self = clone $this;
        $self['scheduledAt'] = $scheduledAt;

        return $self;
    }
}
