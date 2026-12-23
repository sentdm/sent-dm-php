<?php

declare(strict_types=1);

namespace SentDm\SenderProfiles;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Concerns\SdkParams;
use SentDm\Core\Contracts\BaseModel;

/**
 * Deletes one of your sender profiles and returns `204`.
 *
 * The delete is **soft**: the profile stops being usable and stops appearing in reads, and its message history is kept, because deleting a profile must not delete the record of what it sent.
 *
 * ## What it releases
 *
 * Resource cleanup is best effort. Released numbers can be reassigned. A number can stay assigned if cleanup fails. WhatsApp deregistration at Meta is attempted only for the last live account using the number and can fail independently.
 *
 * To simulate deletion, send `sandbox: true` in a JSON body or use `?sandbox=true`. True in either place checks profile ownership and skips deletion and cleanup. A successful simulation returns `204` with `X-Sandbox: true`. Omit both for a live deletion.
 *
 * A profile that only inherits from its organization holds nothing of its own and releases nothing.
 *
 * ## When it is refused
 *
 * A number the profile holds that your **WhatsApp Business Account still carries** refuses the delete with a `409 CONFLICT_012`, and nothing is deleted: it would return to our shared inventory while Meta still routes WhatsApp to it, and the next customer given it could not register it at all. Only you can take it off the account — deregister **and** delete it in WhatsApp Manager, then try again. A `409 CONFLICT_013` means we could not read the account, so we cannot tell either way.
 *
 * @see SentDm\Services\SenderProfilesService::delete()
 *
 * @phpstan-type SenderProfileDeleteParamsShape = array{sandbox?: bool|null}
 */
final class SenderProfileDeleteParams implements BaseModel
{
    /** @use SdkModel<SenderProfileDeleteParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     */
    #[Optional]
    public ?bool $sandbox;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(?bool $sandbox = null): self
    {
        $self = new self;

        null !== $sandbox && $self['sandbox'] = $sandbox;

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
}
