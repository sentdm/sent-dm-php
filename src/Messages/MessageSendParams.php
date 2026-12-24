<?php

declare(strict_types=1);

namespace SentDm\Messages;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Concerns\SdkParams;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Messages\MessageSendParams\Body;

/**
 * Sends a template or plain text to one or more recipients. A `202` confirms acceptance. A missing SMS route can cause a later delivery failure. Supports multi-channel broadcast — when multiple channels are specified (e.g. ["sms", "whatsapp"]), a separate message is created for each (recipient, channel) pair. To choose which of your own numbers a send goes out from, use 'channels': {"sms": [{"from": ["+12125550000", "+14155550000"]}]}. Each channel holds a list of entries, each with 'from' and optionally 'country' and 'strategy'; 'country' and 'strategy' are stored but not acted on yet, so every entry's numbers apply to every recipient on that channel. Every number listed must be an active sender on your account. Like the other account-level preconditions below, that is checked per message rather than when the request is received: the request is still accepted with 202, and each affected message is reported as BLOCKED with error code BUSINESS_029 on GET /v3/messages/{id} and the message.blocked webhook. Each channel's numbers restrict which numbers that channel may use; it does not choose channels — 'channel' does, and the two can be combined. With 'channel' left at auto-detect, a recipient best served by a channel you listed no numbers for still goes out on it. Where several of the listed numbers could serve a recipient, routing prefers the one whose area code matches theirs. Keys: sms, whatsapp, rcs, mms. Returns immediately with per-recipient message IDs for async tracking via webhooks or the GET /v3/messages/{id} endpoint. Use sandbox: true to simulate without template lookup, message storage, queueing, callbacks or charges. An omitted or false flag allows delivery. On a live send, an unknown template returns 404 (RESOURCE_002), and an explicitly requested channel without template approval can return 400 (BUSINESS_012). Later preconditions include insufficient balance, a template not approved for sending, or free-form content with no open conversation with the contact. These later gates can produce BLOCKED after 202 on GET /v3/messages/{id} and the message.blocked webhook. To send later, set scheduled_at (ISO-8601 with an explicit UTC offset; a value without one is rejected) between 1 minute and 30 days ahead: the response is a ScheduledSendMessageResponse (the same fields plus scheduled_at; status is still QUEUED). A message held as SCHEDULED becomes eligible for asynchronous release at that time, and a message.scheduled webhook fires once it is held. Balance and template approval are evaluated at release, not at acceptance. Quiet hours are not checked when the request is accepted: if the time falls inside a legally protected quiet-hours window for a recipient, that message is moved to the next allowed time at release and a second message.scheduled webhook reports the new scheduled_at. An account may hold at most 1,000,000 scheduled messages at once: a message scheduled past that is reported as BLOCKED (LIMIT_001) instead of being held. Pass an optional agent_id (UUID of one of your non-retired Sent Agents) to hand off each recipient to that agent once their message is accepted by the provider (SENT). For scheduled messages, enrollment runs after release when the message is sent; cancelled, blocked, or failed sends (including carrier failures received before enrollment runs) are not enrolled, and a carrier failure arriving after enrollment ends the newly created instance if no turn has started yet. The agent's configured mode governs routing and wakes, and the transactional send does not count against the agent's spend cap.
 *
 * @see SentDm\Services\MessagesService::send()
 *
 * @phpstan-import-type BodyShape from \SentDm\Messages\MessageSendParams\Body
 *
 * @phpstan-type MessageSendParamsShape = array{
 *   body: Body|BodyShape, idempotencyKey?: string|null, xProfileID?: string|null
 * }
 */
final class MessageSendParams implements BaseModel
{
    /** @use SdkModel<MessageSendParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Request to send a message (v3 SDK-style with multi-recipient and multi-channel broadcast).
     */
    #[Required]
    public Body $body;

    #[Optional]
    public ?string $idempotencyKey;

    #[Optional]
    public ?string $xProfileID;

    /**
     * `new MessageSendParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * MessageSendParams::with(body: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new MessageSendParams)->withBody(...)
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
     * @param Body|BodyShape $body
     */
    public static function with(
        Body|array $body,
        ?string $idempotencyKey = null,
        ?string $xProfileID = null
    ): self {
        $self = new self;

        $self['body'] = $body;

        null !== $idempotencyKey && $self['idempotencyKey'] = $idempotencyKey;
        null !== $xProfileID && $self['xProfileID'] = $xProfileID;

        return $self;
    }

    /**
     * Request to send a message (v3 SDK-style with multi-recipient and multi-channel broadcast).
     *
     * @param Body|BodyShape $body
     */
    public function withBody(Body|array $body): self
    {
        $self = clone $this;
        $self['body'] = $body;

        return $self;
    }

    public function withIdempotencyKey(string $idempotencyKey): self
    {
        $self = clone $this;
        $self['idempotencyKey'] = $idempotencyKey;

        return $self;
    }

    public function withXProfileID(string $xProfileID): self
    {
        $self = clone $this;
        $self['xProfileID'] = $xProfileID;

        return $self;
    }
}
