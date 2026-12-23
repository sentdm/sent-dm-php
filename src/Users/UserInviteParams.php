<?php

declare(strict_types=1);

namespace SentDm\Users;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Concerns\SdkParams;
use SentDm\Core\Contracts\BaseModel;

/**
 * Sends an invitation to a user to join the organization or profile with a specific role. Requires an owner, an admin or an admin API key. A successful response records the invitation; email delivery is asynchronous. Tokens expire after 7 days. Reinviting a pending member replaces the token and updates the role, keeping the original ID and creation time. An email that is already an active member is refused with 409, and their role is changed with PATCH /v3/users/{userId}.
 *
 * @see SentDm\Services\UsersService::invite()
 *
 * @phpstan-type UserInviteParamsShape = array{
 *   email?: string|null,
 *   name?: string|null,
 *   role?: string|null,
 *   sandbox?: bool|null,
 *   idempotencyKey?: string|null,
 *   xProfileID?: string|null,
 * }
 */
final class UserInviteParams implements BaseModel
{
    /** @use SdkModel<UserInviteParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * One email address, up to 254 characters after trimming. No display name, internal whitespace, controls, commas or semicolons.
     */
    #[Optional]
    public ?string $email;

    /**
     * User full name (required).
     */
    #[Optional]
    public ?string $name;

    /**
     * Required: admin, billing or developer. Matched ignoring case.
     */
    #[Optional]
    public ?string $role;

    /**
     * Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     */
    #[Optional]
    public ?bool $sandbox;

    #[Optional]
    public ?string $idempotencyKey;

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
        ?string $email = null,
        ?string $name = null,
        ?string $role = null,
        ?bool $sandbox = null,
        ?string $idempotencyKey = null,
        ?string $xProfileID = null,
    ): self {
        $self = new self;

        null !== $email && $self['email'] = $email;
        null !== $name && $self['name'] = $name;
        null !== $role && $self['role'] = $role;
        null !== $sandbox && $self['sandbox'] = $sandbox;
        null !== $idempotencyKey && $self['idempotencyKey'] = $idempotencyKey;
        null !== $xProfileID && $self['xProfileID'] = $xProfileID;

        return $self;
    }

    /**
     * One email address, up to 254 characters after trimming. No display name, internal whitespace, controls, commas or semicolons.
     */
    public function withEmail(string $email): self
    {
        $self = clone $this;
        $self['email'] = $email;

        return $self;
    }

    /**
     * User full name (required).
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Required: admin, billing or developer. Matched ignoring case.
     */
    public function withRole(string $role): self
    {
        $self = clone $this;
        $self['role'] = $role;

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
