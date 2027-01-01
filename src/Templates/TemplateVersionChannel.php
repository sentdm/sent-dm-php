<?php

declare(strict_types=1);

namespace SentDm\Templates;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * The review of one version of a template on one channel.
 *
 * @phpstan-type TemplateVersionChannelShape = array{
 *   channel?: string|null,
 *   live?: bool|null,
 *   reason?: string|null,
 *   reviewer?: string|null,
 *   status?: string|null,
 *   updatedAt?: \DateTimeInterface|null,
 * }
 */
final class TemplateVersionChannel implements BaseModel
{
    /** @use SdkModel<TemplateVersionChannelShape> */
    use SdkModel;

    /**
     * The channel: sms, whatsapp, rcs or mms.
     */
    #[Optional]
    public ?string $channel;

    /**
     * Whether this is the version the channel sends, when it sends: approved there and not stopped by Meta. Whether the account can send on the channel (an active sender) is not part of it.
     */
    #[Optional]
    public ?bool $live;

    /**
     * Why the channel is not approved, when a reason was given.
     */
    #[Optional(nullable: true)]
    public ?string $reason;

    /**
     * Who a channel in review is waiting on: meta once it was submitted to Meta, or sent for Sent's own
     * review. Null for a channel not in review, and for WhatsApp while it was not submitted to Meta.
     */
    #[Optional(nullable: true)]
    public ?string $reviewer;

    /**
     * PENDING, APPROVED, REJECTED, REVOKED when an approval was withdrawn, SUPERSEDED when a newer version replaced it
     * before a decision, or the state WhatsApp reports for the template (PAUSED, DISABLED, DELETED and the like).
     */
    #[Optional]
    public ?string $status;

    /**
     * When the channel was decided, or submitted while it is in review.
     */
    #[Optional('updated_at')]
    public ?\DateTimeInterface $updatedAt;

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
        ?string $channel = null,
        ?bool $live = null,
        ?string $reason = null,
        ?string $reviewer = null,
        ?string $status = null,
        ?\DateTimeInterface $updatedAt = null,
    ): self {
        $self = new self;

        null !== $channel && $self['channel'] = $channel;
        null !== $live && $self['live'] = $live;
        null !== $reason && $self['reason'] = $reason;
        null !== $reviewer && $self['reviewer'] = $reviewer;
        null !== $status && $self['status'] = $status;
        null !== $updatedAt && $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * The channel: sms, whatsapp, rcs or mms.
     */
    public function withChannel(string $channel): self
    {
        $self = clone $this;
        $self['channel'] = $channel;

        return $self;
    }

    /**
     * Whether this is the version the channel sends, when it sends: approved there and not stopped by Meta. Whether the account can send on the channel (an active sender) is not part of it.
     */
    public function withLive(bool $live): self
    {
        $self = clone $this;
        $self['live'] = $live;

        return $self;
    }

    /**
     * Why the channel is not approved, when a reason was given.
     */
    public function withReason(?string $reason): self
    {
        $self = clone $this;
        $self['reason'] = $reason;

        return $self;
    }

    /**
     * Who a channel in review is waiting on: meta once it was submitted to Meta, or sent for Sent's own
     * review. Null for a channel not in review, and for WhatsApp while it was not submitted to Meta.
     */
    public function withReviewer(?string $reviewer): self
    {
        $self = clone $this;
        $self['reviewer'] = $reviewer;

        return $self;
    }

    /**
     * PENDING, APPROVED, REJECTED, REVOKED when an approval was withdrawn, SUPERSEDED when a newer version replaced it
     * before a decision, or the state WhatsApp reports for the template (PAUSED, DISABLED, DELETED and the like).
     */
    public function withStatus(string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * When the channel was decided, or submitted while it is in review.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
