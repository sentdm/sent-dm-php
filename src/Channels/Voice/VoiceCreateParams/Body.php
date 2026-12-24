<?php

declare(strict_types=1);

namespace SentDm\Channels\Voice\VoiceCreateParams;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * Turns phone calls on for a number: one you already hold, or a new one.
 *
 * Voice is per number the way SMS is per market: each number you hold can carry calls on its own,
 * and each has its own callback URL, where Sent asks what to do with every call on it, or a voice agent
 * that answers calls to it. The first number you turn voice on for becomes the line app-originated calls
 * are placed from when a voice token names no number.
 *
 * Send number to add calls to a number you already hold, or leave it out to be given a new
 * US number — optionally in a particular area_code. The two are alternatives, not a pair.
 *
 * @phpstan-type BodyShape = array{
 *   sandbox?: bool|null,
 *   agentID?: string|null,
 *   areaCode?: string|null,
 *   callbackURL?: string|null,
 *   defaultForAppCalls?: bool|null,
 *   number?: string|null,
 * }
 */
final class Body implements BaseModel
{
    /** @use SdkModel<BodyShape> */
    use SdkModel;

    /**
     * Sandbox flag - when true, the operation is simulated without side effects
     * Useful for testing integrations without actual execution.
     */
    #[Optional]
    public ?bool $sandbox;

    /**
     * One of your voice agents (GET /v3/voice/agents), such as
     * agent_9f2ab000-0000-4000-8000-000000000001, to answer calls to this number. It wins over
     * callback_url for calls to the number, and both may be sent; calls your app places from the
     * number still follow your app. Send it instead of callback_url for a number only an agent answers.
     */
    #[Optional('agent_id', nullable: true)]
    public ?string $agentID;

    /**
     * The US area code a new number should be in, as 212. Only for a request that leaves
     * number out — sending both says two different things about which number to use, and is
     * refused. Omit it too and the number comes from anywhere in the country.
     */
    #[Optional('area_code', nullable: true)]
    public ?string $areaCode;

    /**
     * Where Sent asks what to do with each call on this number: an absolute HTTP or HTTPS URL on a public
     * host. A signed question is POSTed here when a call arrives or a caller presses a key, and the answer
     * decides the call. Every question is signed with the callback_secret the response returns, the
     * same way your webhooks are signed. Turning the number on again with a different URL replaces it and
     * keeps the secret. Required unless agent_id is sent.
     */
    #[Optional('callback_url', nullable: true)]
    public ?string $callbackURL;

    /**
     * Make this the line app-originated calls are placed from when a voice token names no number.
     * Omit it and your first voice number takes that role; a later one leaves it where it is.
     */
    #[Optional('default_for_app_calls', nullable: true)]
    public ?bool $defaultForAppCalls;

    /**
     * One of your phone numbers, in E.164 format. Leave the field out entirely to be given a new one
     * instead; sending it empty is a refused request rather than a request for a new number. A new
     * number carries calls only, with no SMS campaign: to call and text from one number, get it on one of your campaigns with POST /v3/channels/sms/US/TEN_DLC/numbers
     * first and send it here once it has a sender_value.
     */
    #[Optional(nullable: true)]
    public ?string $number;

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
        ?bool $sandbox = null,
        ?string $agentID = null,
        ?string $areaCode = null,
        ?string $callbackURL = null,
        ?bool $defaultForAppCalls = null,
        ?string $number = null,
    ): self {
        $self = new self;

        null !== $sandbox && $self['sandbox'] = $sandbox;
        null !== $agentID && $self['agentID'] = $agentID;
        null !== $areaCode && $self['areaCode'] = $areaCode;
        null !== $callbackURL && $self['callbackURL'] = $callbackURL;
        null !== $defaultForAppCalls && $self['defaultForAppCalls'] = $defaultForAppCalls;
        null !== $number && $self['number'] = $number;

        return $self;
    }

    /**
     * Sandbox flag - when true, the operation is simulated without side effects
     * Useful for testing integrations without actual execution.
     */
    public function withSandbox(bool $sandbox): self
    {
        $self = clone $this;
        $self['sandbox'] = $sandbox;

        return $self;
    }

    /**
     * One of your voice agents (GET /v3/voice/agents), such as
     * agent_9f2ab000-0000-4000-8000-000000000001, to answer calls to this number. It wins over
     * callback_url for calls to the number, and both may be sent; calls your app places from the
     * number still follow your app. Send it instead of callback_url for a number only an agent answers.
     */
    public function withAgentID(?string $agentID): self
    {
        $self = clone $this;
        $self['agentID'] = $agentID;

        return $self;
    }

    /**
     * The US area code a new number should be in, as 212. Only for a request that leaves
     * number out — sending both says two different things about which number to use, and is
     * refused. Omit it too and the number comes from anywhere in the country.
     */
    public function withAreaCode(?string $areaCode): self
    {
        $self = clone $this;
        $self['areaCode'] = $areaCode;

        return $self;
    }

    /**
     * Where Sent asks what to do with each call on this number: an absolute HTTP or HTTPS URL on a public
     * host. A signed question is POSTed here when a call arrives or a caller presses a key, and the answer
     * decides the call. Every question is signed with the callback_secret the response returns, the
     * same way your webhooks are signed. Turning the number on again with a different URL replaces it and
     * keeps the secret. Required unless agent_id is sent.
     */
    public function withCallbackURL(?string $callbackURL): self
    {
        $self = clone $this;
        $self['callbackURL'] = $callbackURL;

        return $self;
    }

    /**
     * Make this the line app-originated calls are placed from when a voice token names no number.
     * Omit it and your first voice number takes that role; a later one leaves it where it is.
     */
    public function withDefaultForAppCalls(?bool $defaultForAppCalls): self
    {
        $self = clone $this;
        $self['defaultForAppCalls'] = $defaultForAppCalls;

        return $self;
    }

    /**
     * One of your phone numbers, in E.164 format. Leave the field out entirely to be given a new one
     * instead; sending it empty is a refused request rather than a request for a new number. A new
     * number carries calls only, with no SMS campaign: to call and text from one number, get it on one of your campaigns with POST /v3/channels/sms/US/TEN_DLC/numbers
     * first and send it here once it has a sender_value.
     */
    public function withNumber(?string $number): self
    {
        $self = clone $this;
        $self['number'] = $number;

        return $self;
    }
}
