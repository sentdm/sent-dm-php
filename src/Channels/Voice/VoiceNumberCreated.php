<?php

declare(strict_types=1);

namespace SentDm\Channels\Voice;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * One number the profile carries phone calls on.
 *
 * @phpstan-type VoiceNumberCreatedShape = array{
 *   agentID?: string|null,
 *   callbackURL?: string|null,
 *   createdAt?: \DateTimeInterface|null,
 *   defaultForAppCalls?: bool|null,
 *   number?: string|null,
 *   routesTo?: string|null,
 *   senderID?: string|null,
 *   status?: string|null,
 *   updatedAt?: \DateTimeInterface|null,
 *   callbackSecret?: string|null,
 * }
 */
final class VoiceNumberCreated implements BaseModel
{
    /** @use SdkModel<VoiceNumberCreatedShape> */
    use SdkModel;

    /**
     * The voice agent calls to this number go to, such as agent_9f2ab000-0000-4000-8000-000000000001.
     * It wins over callback_url for calls to the number; calls your app places from the number still
     * follow your app. Null when no agent answers the number.
     */
    #[Optional('agent_id', nullable: true)]
    public ?string $agentID;

    /**
     * Where Sent asks what to do with each call on this number: a signed question is POSTed here when
     * a call arrives or a caller presses a key, and the answer decides the call. The signing secret is
     * not on this read; it is shown when voice is turned on and by the rotate endpoint.
     */
    #[Optional('callback_url', nullable: true)]
    public ?string $callbackURL;

    #[Optional('created_at')]
    public ?\DateTimeInterface $createdAt;

    /**
     * Whether this is the line app-originated calls are placed from when a voice token names no number.
     * Exactly one active voice number carries it while the profile has any.
     */
    #[Optional('default_for_app_calls')]
    public ?bool $defaultForAppCalls;

    /**
     * The number, in E.164.
     */
    #[Optional]
    public ?string $number;

    /**
     * Configured destination, retained even while inactive. Check status first: only ACTIVE numbers
     * route calls. agent routes to the voice agent in agent_id;
     * agent_pending, that agent once the number has finished moving to it, with calls possibly
     * unanswered until then; callback, your callback_url; or none, in which case calls
     * to it are declined.
     */
    #[Optional('routes_to')]
    public ?string $routesTo;

    /**
     * The voice sender's UUID, usable in agent channels.sender_ids.
     */
    #[Optional('sender_id')]
    public ?string $senderID;

    /**
     * ACTIVE while the number carries calls, INACTIVE once it was turned off. Nothing
     * provisions: a number the customer holds can carry calls the moment voice is turned on for it.
     */
    #[Optional]
    public ?string $status;

    #[Optional('updated_at')]
    public ?\DateTimeInterface $updatedAt;

    /**
     * The whsec_ secret every question to callback_url is signed with. Shown here and by
     * POST /v3/channels/voice/{number}/rotate-secret, nowhere else: store it now. Verify a question
     * exactly as you verify a webhook, with X-Webhook-ID, X-Webhook-Timestamp and the body.
     */
    #[Optional('callback_secret')]
    public ?string $callbackSecret;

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
        ?string $agentID = null,
        ?string $callbackURL = null,
        ?\DateTimeInterface $createdAt = null,
        ?bool $defaultForAppCalls = null,
        ?string $number = null,
        ?string $routesTo = null,
        ?string $senderID = null,
        ?string $status = null,
        ?\DateTimeInterface $updatedAt = null,
        ?string $callbackSecret = null,
    ): self {
        $self = new self;

        null !== $agentID && $self['agentID'] = $agentID;
        null !== $callbackURL && $self['callbackURL'] = $callbackURL;
        null !== $createdAt && $self['createdAt'] = $createdAt;
        null !== $defaultForAppCalls && $self['defaultForAppCalls'] = $defaultForAppCalls;
        null !== $number && $self['number'] = $number;
        null !== $routesTo && $self['routesTo'] = $routesTo;
        null !== $senderID && $self['senderID'] = $senderID;
        null !== $status && $self['status'] = $status;
        null !== $updatedAt && $self['updatedAt'] = $updatedAt;
        null !== $callbackSecret && $self['callbackSecret'] = $callbackSecret;

        return $self;
    }

    /**
     * The voice agent calls to this number go to, such as agent_9f2ab000-0000-4000-8000-000000000001.
     * It wins over callback_url for calls to the number; calls your app places from the number still
     * follow your app. Null when no agent answers the number.
     */
    public function withAgentID(?string $agentID): self
    {
        $self = clone $this;
        $self['agentID'] = $agentID;

        return $self;
    }

    /**
     * Where Sent asks what to do with each call on this number: a signed question is POSTed here when
     * a call arrives or a caller presses a key, and the answer decides the call. The signing secret is
     * not on this read; it is shown when voice is turned on and by the rotate endpoint.
     */
    public function withCallbackURL(?string $callbackURL): self
    {
        $self = clone $this;
        $self['callbackURL'] = $callbackURL;

        return $self;
    }

    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * Whether this is the line app-originated calls are placed from when a voice token names no number.
     * Exactly one active voice number carries it while the profile has any.
     */
    public function withDefaultForAppCalls(bool $defaultForAppCalls): self
    {
        $self = clone $this;
        $self['defaultForAppCalls'] = $defaultForAppCalls;

        return $self;
    }

    /**
     * The number, in E.164.
     */
    public function withNumber(string $number): self
    {
        $self = clone $this;
        $self['number'] = $number;

        return $self;
    }

    /**
     * Configured destination, retained even while inactive. Check status first: only ACTIVE numbers
     * route calls. agent routes to the voice agent in agent_id;
     * agent_pending, that agent once the number has finished moving to it, with calls possibly
     * unanswered until then; callback, your callback_url; or none, in which case calls
     * to it are declined.
     */
    public function withRoutesTo(string $routesTo): self
    {
        $self = clone $this;
        $self['routesTo'] = $routesTo;

        return $self;
    }

    /**
     * The voice sender's UUID, usable in agent channels.sender_ids.
     */
    public function withSenderID(string $senderID): self
    {
        $self = clone $this;
        $self['senderID'] = $senderID;

        return $self;
    }

    /**
     * ACTIVE while the number carries calls, INACTIVE once it was turned off. Nothing
     * provisions: a number the customer holds can carry calls the moment voice is turned on for it.
     */
    public function withStatus(string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * The whsec_ secret every question to callback_url is signed with. Shown here and by
     * POST /v3/channels/voice/{number}/rotate-secret, nowhere else: store it now. Verify a question
     * exactly as you verify a webhook, with X-Webhook-ID, X-Webhook-Timestamp and the body.
     */
    public function withCallbackSecret(string $callbackSecret): self
    {
        $self = clone $this;
        $self['callbackSecret'] = $callbackSecret;

        return $self;
    }
}
