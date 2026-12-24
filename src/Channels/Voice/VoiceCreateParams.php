<?php

declare(strict_types=1);

namespace SentDm\Channels\Voice;

use SentDm\Channels\Voice\VoiceCreateParams\Body;
use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Concerns\SdkParams;
use SentDm\Core\Contracts\BaseModel;

/**
 * Adds voice to one of the numbers you hold, or gives you a new one. Send `number` for a number that is already yours (see `GET /v3/channels`); leave it out to be given a new US number, optionally in a particular `area_code`. Sending both is refused. Nothing registers, so the number can carry calls as soon as this returns.
 *
 * A number given to you this way carries calls only: it is not on an SMS campaign and cannot send messages. To call and text from the same US number, get it on one of your campaigns with `POST /v3/channels/sms/US/TEN_DLC/numbers` (`campaign_id`) first and, once it has a `sender_value` in `GET /v3/channels/sms/US/TEN_DLC/numbers`, send it here as `number`. Turning calls on for a number you already hold leaves its SMS as it was.
 *
 * What happens on a call is decided by your `callback_url`: when a call arrives on the number, or a caller presses a key on a menu, Sent POSTs a signed question there and follows the answer. The response carries the `callback_secret` the questions are signed with, the one time it is shown without rotating; verify a question the way you verify a webhook. `POST /v3/channels/voice/{number}/test` sends a test question and reports the verdict.
 *
 * Send `agent_id` instead of `callback_url`, or with it, to have one of your voice agents (`GET /v3/voice/agents`) answer calls to the number. The agent wins over the callback URL for calls to the number; calls your app places from it still follow your app. `routes_to` in the response says which answers, and reads `agent_pending` while the number is still being moved to the agent. Calls follow the move within about an hour, as the provider applies it on its own clock. While numbers cannot be bound to agents, a request with `agent_id` is refused with `502` before any number is obtained or anything is written; send `callback_url` instead.
 *
 * Your first voice number becomes the line app-originated calls are placed from when a voice token names no number; send `default_for_app_calls: true` to give that role to another number. A number you turned off earlier is turned back on, and the same number with a different `callback_url` has its URL replaced and keeps its secret.
 *
 * Read the number's settings with `GET /v3/channels/voice` and change them with `PATCH /v3/channels/voice/{number}`.
 *
 * With `sandbox: true` the request is validated and a simulated number reported with `202`; nothing is written and no number is bought.
 *
 * @see SentDm\Services\Channels\VoiceService::create()
 *
 * @phpstan-import-type BodyShape from \SentDm\Channels\Voice\VoiceCreateParams\Body
 *
 * @phpstan-type VoiceCreateParamsShape = array{
 *   body: Body|BodyShape, idempotencyKey?: string|null, xProfileID?: string|null
 * }
 */
final class VoiceCreateParams implements BaseModel
{
    /** @use SdkModel<VoiceCreateParamsShape> */
    use SdkModel;
    use SdkParams;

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
     */
    #[Required]
    public Body $body;

    #[Optional]
    public ?string $idempotencyKey;

    #[Optional]
    public ?string $xProfileID;

    /**
     * `new VoiceCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * VoiceCreateParams::with(body: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new VoiceCreateParams)->withBody(...)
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
