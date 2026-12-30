<?php

declare(strict_types=1);

namespace SentDm\Templates;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * Where a template stands on one channel.
 *
 * @phpstan-type TemplateChannelStatusShape = array{
 *   channel?: string|null,
 *   reason?: string|null,
 *   reviewer?: string|null,
 *   status?: string|null,
 *   updatedAt?: \DateTimeInterface|null,
 * }
 */
final class TemplateChannelStatus implements BaseModel
{
    /** @use SdkModel<TemplateChannelStatusShape> */
    use SdkModel;

    /**
     * The channel: sms, whatsapp, rcs or mms.
     */
    #[Optional]
    public ?string $channel;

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
     * APPROVED while the channel sends the template. Otherwise where its review stands: PENDING while it is in review,
     * REJECTED once it was rejected, REVOKED when an approval was withdrawn, or the state WhatsApp reports for the
     * template (PAUSED, DISABLED, DELETED and the like).
     */
    #[Optional]
    public ?string $status;

    /**
     * When the channel's status was last decided.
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
        ?string $reason = null,
        ?string $reviewer = null,
        ?string $status = null,
        ?\DateTimeInterface $updatedAt = null,
    ): self {
        $self = new self;

        null !== $channel && $self['channel'] = $channel;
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
     * APPROVED while the channel sends the template. Otherwise where its review stands: PENDING while it is in review,
     * REJECTED once it was rejected, REVOKED when an approval was withdrawn, or the state WhatsApp reports for the
     * template (PAUSED, DISABLED, DELETED and the like).
     */
    public function withStatus(string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * When the channel's status was last decided.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
