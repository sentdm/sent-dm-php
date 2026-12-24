<?php

declare(strict_types=1);

namespace SentDm\Messages\MessageSendParams;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Core\Conversion\ListOf;
use SentDm\Messages\MessageChannelOptions;
use SentDm\Templates\TemplateRef\UnionMember0;
use SentDm\Templates\TemplateRef\UnionMember1;
use SentDm\Templates\TemplateRef\UnionMember2;

/**
 * Request to send a message (v3 SDK-style with multi-recipient and multi-channel broadcast).
 *
 * @phpstan-import-type TemplateRefVariants from \SentDm\Templates\TemplateRef
 * @phpstan-import-type MessageChannelOptionsShape from \SentDm\Messages\MessageChannelOptions
 * @phpstan-import-type TemplateRefShape from \SentDm\Templates\TemplateRef
 *
 * @phpstan-type BodyShape = array{
 *   sandbox?: bool|null,
 *   agentID?: string|null,
 *   channel?: list<string>|null,
 *   channels?: array<string,list<MessageChannelOptions|MessageChannelOptionsShape>>|null,
 *   mediaURLs?: list<string>|null,
 *   scheduledAt?: \DateTimeInterface|null,
 *   subject?: string|null,
 *   template?: TemplateRefShape|null,
 *   text?: string|null,
 *   to?: list<string>|null,
 * }
 */
final class Body implements BaseModel
{
    /** @use SdkModel<BodyShape> */
    use SdkModel;

    /**
     * Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     */
    #[Optional]
    public ?bool $sandbox;

    /**
     * Optional Sent Agent ID to hand this conversation off to. The agent must belong to your account
     * and must not be stopped or archived. Each recipient is enrolled with the agent asynchronously
     * once their message is accepted by the provider (SENT), including when a scheduled message
     * is released, and the agent's configured mode governs routing and wakes. Cancelled, blocked, or
     * failed sends (including carrier failures received before enrollment runs) are not enrolled, and
     * a carrier failure arriving after enrollment ends the newly created instance if no turn has started yet.
     * Transactional sends with agent_id do not count against the agent's spend cap or billing.
     */
    #[Optional('agent_id', nullable: true)]
    public ?string $agentID;

    /**
     * Channels to broadcast on, e.g. ["whatsapp", "sms"].
     * Each channel produces a separate message per recipient.
     * "sent" = auto-detect.
     * Defaults to ["sent"] (auto-detect) if omitted.
     *
     * @var list<string>|null $channel
     */
    #[Optional(list: 'string', nullable: true)]
    public ?array $channel;

    /**
     * Which of your own numbers to send from, keyed by channel, each channel holding a list of entries:
     * {"sms": [{"country": "US", "from": ["+12125550000", "+14155550000"]}, {"from": ["+447700800001"]}]}.
     * Any real channel may be a key; sent, which is auto-detect rather than a channel, is rejected.
     * country and strategy are accepted and stored but not acted on yet: every entry's
     * numbers apply to every recipient on that channel.
     *
     * This does not choose channels — Channel does, and the two combine:
     * "channel": ["sms"] with an sms list sends on SMS from those numbers. Each list only
     * narrows which of its own channel's routes may win, so with Channel left at
     * auto-detect a recipient best served by a channel with no list still goes out on it. Routing itself
     * is unchanged: the same rules are scored and ranked the same way, with routes pinned to numbers you
     * did not list removed from the running.
     *
     * Each channel's list is independent: an sms list does not restrict MMS. To choose the
     * numbers a message may go out from as MMS, name them under mms. MMS sends from your SMS numbers, so
     * an mms list may name any of your active SMS numbers whose market carries MMS — the ones listed under
     * mms in your channels.
     *
     * Every number must be an active sender on your account. The request itself is still
     * accepted (202) if one is not — like every other send-time rule, that is decided per message, so
     * each affected message is recorded BLOCKED with error code BUSINESS_029 and reported on
     * GET /v3/messages and the status webhook.
     *
     * @var array<string,list<MessageChannelOptions>>|null $channels
     */
    #[Optional(map: new ListOf(MessageChannelOptions::class), nullable: true)]
    public ?array $channels;

    /**
     * Attachments for this send, as publicly fetchable https URLs. Used by the MMS channel and ignored
     * by every other one.
     *
     * Supplying these replaces the media on the template's mms body rather than
     * adding to it, so a template can hold a default creative while a caller still sends something
     * recipient-specific.
     *
     * Their presence is also what makes a message eligible for MMS on an auto-detect send: a
     * message with nothing attached is delivered as SMS, because an MMS with no media is a more
     * expensive text message. For the same reason a send that names mms in channel with
     * nothing attached, here or on the template, is refused with a 400.
     *
     * The recipient's carrier fetches each URL after the send is accepted, so it must stay
     * publicly reachable — a link that expires, or one behind auth, arrives as a failed message.
     *
     * @var list<string>|null $mediaURLs
     */
    #[Optional('media_urls', list: 'string', nullable: true)]
    public ?array $mediaURLs;

    /**
     * Optional future send time as an ISO-8601 timestamp with an explicit UTC offset, e.g.
     * 2026-10-01T09:00:00+02:00 or 2026-10-01T07:00:00Z. A value without an offset is rejected
     * (400) rather than read in the server's zone. The offset only fixes the instant: it is stored and echoed
     * in UTC as scheduled_at. Omit to send now. Must be at least one minute ahead and at most 30 days
     * ahead. The initial response is QUEUED. A held message becomes SCHEDULED and eligible for asynchronous release at that time. Quiet hours,
     * balance and template approval are evaluated at release, not at acceptance: a message whose time
     * falls inside a recipient's protected quiet-hours window is moved to the next allowed time and a second
     * message.scheduled webhook reports the new scheduled_at.
     */
    #[Optional('scheduled_at', nullable: true)]
    public ?\DateTimeInterface $scheduledAt;

    /**
     * Subject line for this send, overriding the template's. MMS only; ignored on every other channel.
     * Most handsets render it above the body, some ignore it entirely.
     */
    #[Optional(nullable: true)]
    public ?string $subject;

    /**
     * SDK-style template reference: resolve by id, by slug or by name (exactly one), with optional parameters.
     *
     * @var TemplateRefVariants|null $template
     */
    #[Optional]
    public UnionMember0|UnionMember1|UnionMember2|null $template;

    /**
     * Plain-text (free-form) message body. Provide either Template or this.
     */
    #[Optional(nullable: true)]
    public ?string $text;

    /**
     * Recipient numbers that can be normalized to E.164. Responses can echo the input without a leading plus. The deployment's recipient limit applies (default 1,000 per request).
     *
     * @var list<string>|null $to
     */
    #[Optional(list: 'string')]
    public ?array $to;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<string>|null $channel
     * @param array<string,list<MessageChannelOptions|MessageChannelOptionsShape>>|null $channels
     * @param list<string>|null $mediaURLs
     * @param TemplateRefShape|null $template
     * @param list<string>|null $to
     */
    public static function with(
        ?bool $sandbox = null,
        ?string $agentID = null,
        ?array $channel = null,
        ?array $channels = null,
        ?array $mediaURLs = null,
        ?\DateTimeInterface $scheduledAt = null,
        ?string $subject = null,
        UnionMember0|array|UnionMember1|UnionMember2|null $template = null,
        ?string $text = null,
        ?array $to = null,
    ): self {
        $self = new self;

        null !== $sandbox && $self['sandbox'] = $sandbox;
        null !== $agentID && $self['agentID'] = $agentID;
        null !== $channel && $self['channel'] = $channel;
        null !== $channels && $self['channels'] = $channels;
        null !== $mediaURLs && $self['mediaURLs'] = $mediaURLs;
        null !== $scheduledAt && $self['scheduledAt'] = $scheduledAt;
        null !== $subject && $self['subject'] = $subject;
        null !== $template && $self['template'] = $template;
        null !== $text && $self['text'] = $text;
        null !== $to && $self['to'] = $to;

        return $self;
    }

    /**
     * Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     */
    public function withSandbox(bool $sandbox): self
    {
        $self = clone $this;
        $self['sandbox'] = $sandbox;

        return $self;
    }

    /**
     * Optional Sent Agent ID to hand this conversation off to. The agent must belong to your account
     * and must not be stopped or archived. Each recipient is enrolled with the agent asynchronously
     * once their message is accepted by the provider (SENT), including when a scheduled message
     * is released, and the agent's configured mode governs routing and wakes. Cancelled, blocked, or
     * failed sends (including carrier failures received before enrollment runs) are not enrolled, and
     * a carrier failure arriving after enrollment ends the newly created instance if no turn has started yet.
     * Transactional sends with agent_id do not count against the agent's spend cap or billing.
     */
    public function withAgentID(?string $agentID): self
    {
        $self = clone $this;
        $self['agentID'] = $agentID;

        return $self;
    }

    /**
     * Channels to broadcast on, e.g. ["whatsapp", "sms"].
     * Each channel produces a separate message per recipient.
     * "sent" = auto-detect.
     * Defaults to ["sent"] (auto-detect) if omitted.
     *
     * @param list<string>|null $channel
     */
    public function withChannel(?array $channel): self
    {
        $self = clone $this;
        $self['channel'] = $channel;

        return $self;
    }

    /**
     * Which of your own numbers to send from, keyed by channel, each channel holding a list of entries:
     * {"sms": [{"country": "US", "from": ["+12125550000", "+14155550000"]}, {"from": ["+447700800001"]}]}.
     * Any real channel may be a key; sent, which is auto-detect rather than a channel, is rejected.
     * country and strategy are accepted and stored but not acted on yet: every entry's
     * numbers apply to every recipient on that channel.
     *
     * This does not choose channels — Channel does, and the two combine:
     * "channel": ["sms"] with an sms list sends on SMS from those numbers. Each list only
     * narrows which of its own channel's routes may win, so with Channel left at
     * auto-detect a recipient best served by a channel with no list still goes out on it. Routing itself
     * is unchanged: the same rules are scored and ranked the same way, with routes pinned to numbers you
     * did not list removed from the running.
     *
     * Each channel's list is independent: an sms list does not restrict MMS. To choose the
     * numbers a message may go out from as MMS, name them under mms. MMS sends from your SMS numbers, so
     * an mms list may name any of your active SMS numbers whose market carries MMS — the ones listed under
     * mms in your channels.
     *
     * Every number must be an active sender on your account. The request itself is still
     * accepted (202) if one is not — like every other send-time rule, that is decided per message, so
     * each affected message is recorded BLOCKED with error code BUSINESS_029 and reported on
     * GET /v3/messages and the status webhook.
     *
     * @param array<string,list<MessageChannelOptions|MessageChannelOptionsShape>>|null $channels
     */
    public function withChannels(?array $channels): self
    {
        $self = clone $this;
        $self['channels'] = $channels;

        return $self;
    }

    /**
     * Attachments for this send, as publicly fetchable https URLs. Used by the MMS channel and ignored
     * by every other one.
     *
     * Supplying these replaces the media on the template's mms body rather than
     * adding to it, so a template can hold a default creative while a caller still sends something
     * recipient-specific.
     *
     * Their presence is also what makes a message eligible for MMS on an auto-detect send: a
     * message with nothing attached is delivered as SMS, because an MMS with no media is a more
     * expensive text message. For the same reason a send that names mms in channel with
     * nothing attached, here or on the template, is refused with a 400.
     *
     * The recipient's carrier fetches each URL after the send is accepted, so it must stay
     * publicly reachable — a link that expires, or one behind auth, arrives as a failed message.
     *
     * @param list<string>|null $mediaURLs
     */
    public function withMediaURLs(?array $mediaURLs): self
    {
        $self = clone $this;
        $self['mediaURLs'] = $mediaURLs;

        return $self;
    }

    /**
     * Optional future send time as an ISO-8601 timestamp with an explicit UTC offset, e.g.
     * 2026-10-01T09:00:00+02:00 or 2026-10-01T07:00:00Z. A value without an offset is rejected
     * (400) rather than read in the server's zone. The offset only fixes the instant: it is stored and echoed
     * in UTC as scheduled_at. Omit to send now. Must be at least one minute ahead and at most 30 days
     * ahead. The initial response is QUEUED. A held message becomes SCHEDULED and eligible for asynchronous release at that time. Quiet hours,
     * balance and template approval are evaluated at release, not at acceptance: a message whose time
     * falls inside a recipient's protected quiet-hours window is moved to the next allowed time and a second
     * message.scheduled webhook reports the new scheduled_at.
     */
    public function withScheduledAt(?\DateTimeInterface $scheduledAt): self
    {
        $self = clone $this;
        $self['scheduledAt'] = $scheduledAt;

        return $self;
    }

    /**
     * Subject line for this send, overriding the template's. MMS only; ignored on every other channel.
     * Most handsets render it above the body, some ignore it entirely.
     */
    public function withSubject(?string $subject): self
    {
        $self = clone $this;
        $self['subject'] = $subject;

        return $self;
    }

    /**
     * SDK-style template reference: resolve by id, by slug or by name (exactly one), with optional parameters.
     *
     * @param TemplateRefShape $template
     */
    public function withTemplate(
        UnionMember0|array|UnionMember1|UnionMember2 $template
    ): self {
        $self = clone $this;
        $self['template'] = $template;

        return $self;
    }

    /**
     * Plain-text (free-form) message body. Provide either Template or this.
     */
    public function withText(?string $text): self
    {
        $self = clone $this;
        $self['text'] = $text;

        return $self;
    }

    /**
     * Recipient numbers that can be normalized to E.164. Responses can echo the input without a leading plus. The deployment's recipient limit applies (default 1,000 per request).
     *
     * @param list<string> $to
     */
    public function withTo(array $to): self
    {
        $self = clone $this;
        $self['to'] = $to;

        return $self;
    }
}
