<?php

declare(strict_types=1);

namespace SentDm\Profiles;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Concerns\SdkParams;
use SentDm\Core\Contracts\BaseModel;

/**
 * **Deprecated.** This endpoint is replaced by `/v3/sender-profiles` and will be removed in a future release. It still behaves exactly as before, so nothing needs to change today — but new integrations should use `/v3/sender-profiles`, which models a profile's markets, compliance, brand, campaigns and billing explicitly.
 *
 * Checks setup prerequisites in order. A failure returns 400 at that step; correct it and retry to check the remaining steps. An already onboarded profile that passes the initial checks returns 200. Otherwise a successful request returns 202 and starts background provisioning. Sent attempts to report the outcome to `webHookUrl`. A 202 does not guarantee activation or callback delivery.
 *
 * Requires admin role: a signed-in admin, or an API key issued with the admin role. The key can be the organization's or the profile's own, and its account must be an admin or owner of the profile, or of the organization it belongs to. The key a new profile is issued is a developer key and is refused.
 *
 * Live setup checks the following prerequisites. The last check applies only to profiles that still need onboarding. Sandbox returns a simulated 202 after access checks and skips provisioning.
 *
 * - Profile must have a name, short name, and description (short name max 50 characters, description max 5000)
 * - webHookUrl must be supplied on the request
 * - A KYC form submission is required
 * - A brand is required, either on the profile or inherited from the parent organization
 * - TCR applications must have at least one campaign, own or inherited
 * - Main destinations outside the US must satisfy the applicable document groups
 * - TCR applications must state whether they inherit the organization's TCR brand and campaign
 *
 * Outcome:
 * - Successful onboarding sets the profile's public status to `approved`. Check the brand, campaigns and channels separately for registration and availability.
 * - A profile can complete setup without WhatsApp.
 * - If the callback does not arrive, read the profile before retrying. A failed attempt can leave some setup steps complete.
 *
 * @deprecated
 * @see SentDm\Services\ProfilesService::complete()
 *
 * @phpstan-type ProfileCompleteParamsShape = array{
 *   webHookURL: string,
 *   sandbox?: bool|null,
 *   idempotencyKey?: string|null,
 *   xProfileID?: string|null,
 * }
 */
final class ProfileCompleteParams implements BaseModel
{
    /** @use SdkModel<ProfileCompleteParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Public HTTPS callback. Local and private destinations, numeric host shortcuts and restricted ports are rejected.
     */
    #[Required('webHookUrl')]
    public string $webHookURL;

    /**
     * Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     */
    #[Optional]
    public ?bool $sandbox;

    #[Optional]
    public ?string $idempotencyKey;

    #[Optional]
    public ?string $xProfileID;

    /**
     * `new ProfileCompleteParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ProfileCompleteParams::with(webHookURL: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ProfileCompleteParams)->withWebHookURL(...)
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
     */
    public static function with(
        string $webHookURL,
        ?bool $sandbox = null,
        ?string $idempotencyKey = null,
        ?string $xProfileID = null,
    ): self {
        $self = new self;

        $self['webHookURL'] = $webHookURL;

        null !== $sandbox && $self['sandbox'] = $sandbox;
        null !== $idempotencyKey && $self['idempotencyKey'] = $idempotencyKey;
        null !== $xProfileID && $self['xProfileID'] = $xProfileID;

        return $self;
    }

    /**
     * Public HTTPS callback. Local and private destinations, numeric host shortcuts and restricted ports are rejected.
     */
    public function withWebHookURL(string $webHookURL): self
    {
        $self = clone $this;
        $self['webHookURL'] = $webHookURL;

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
