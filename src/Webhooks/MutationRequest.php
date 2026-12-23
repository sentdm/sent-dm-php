<?php

declare(strict_types=1);

namespace SentDm\Webhooks;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * Base request for mutations that support sandbox mode, including DELETE.
 *
 * @phpstan-type MutationRequestShape = array{sandbox?: bool|null}
 */
final class MutationRequest implements BaseModel
{
    /** @use SdkModel<MutationRequestShape> */
    use SdkModel;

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
