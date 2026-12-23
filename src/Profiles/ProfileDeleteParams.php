<?php

declare(strict_types=1);

namespace SentDm\Profiles;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Concerns\SdkParams;
use SentDm\Core\Contracts\BaseModel;

/**
 * **Deprecated.** This endpoint is replaced by `/v3/sender-profiles` and will be removed in a future release. It still behaves exactly as before, so nothing needs to change today — but new integrations should use `/v3/sender-profiles`, which models a profile's markets, compliance, brand, campaigns and billing explicitly.
 *
 * Soft deletes a sender profile. The profile will be marked as deleted but data is retained. Resource cleanup is best effort. Numbers may remain assigned. WhatsApp deregistration is attempted only for the last live account using the number. Requires admin role in the organization: a signed-in admin, or an API key issued with the admin role.
 *
 * A number it holds that your WhatsApp Business Account still carries refuses the delete with a `409 CONFLICT_012`, and nothing is deleted: the number would return to our shared inventory while Meta still routes WhatsApp to it, and only you can take it off the account — deregister **and** delete it in WhatsApp Manager, then try again. A `409 CONFLICT_013` means the account could not be read, so we cannot tell.
 *
 * @deprecated
 * @see SentDm\Services\ProfilesService::delete()
 *
 * @phpstan-type ProfileDeleteParamsShape = array{
 *   sandbox?: bool|null, xProfileID?: string|null
 * }
 */
final class ProfileDeleteParams implements BaseModel
{
    /** @use SdkModel<ProfileDeleteParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     */
    #[Optional]
    public ?bool $sandbox;

    #[Optional]
    public ?string $xProfileID;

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
        ?string $xProfileID = null
    ): self {
        $self = new self;

        null !== $sandbox && $self['sandbox'] = $sandbox;
        null !== $xProfileID && $self['xProfileID'] = $xProfileID;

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

    public function withXProfileID(string $xProfileID): self
    {
        $self = clone $this;
        $self['xProfileID'] = $xProfileID;

        return $self;
    }
}
