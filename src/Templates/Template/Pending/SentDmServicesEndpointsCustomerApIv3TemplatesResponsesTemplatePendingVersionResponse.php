<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * An edit of a template that is not what the template sends yet.
 *
 * @phpstan-type SentDmServicesEndpointsCustomerApIv3TemplatesResponsesTemplatePendingVersionResponseShape = array{
 *   reason?: string|null, status?: string|null, version?: int|null
 * }
 */
final class SentDmServicesEndpointsCustomerApIv3TemplatesResponsesTemplatePendingVersionResponse implements BaseModel
{
    /**
     * @use SdkModel<SentDmServicesEndpointsCustomerApIv3TemplatesResponsesTemplatePendingVersionResponseShape>
     */
    use SdkModel;

    /**
     * Why it was rejected.
     */
    #[Optional(nullable: true)]
    public ?string $reason;

    /**
     * PENDING while it is in review, REJECTED once it was rejected.
     */
    #[Optional]
    public ?string $status;

    /**
     * The edit's version number.
     */
    #[Optional]
    public ?int $version;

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
        ?string $reason = null,
        ?string $status = null,
        ?int $version = null
    ): self {
        $self = new self;

        null !== $reason && $self['reason'] = $reason;
        null !== $status && $self['status'] = $status;
        null !== $version && $self['version'] = $version;

        return $self;
    }

    /**
     * Why it was rejected.
     */
    public function withReason(?string $reason): self
    {
        $self = clone $this;
        $self['reason'] = $reason;

        return $self;
    }

    /**
     * PENDING while it is in review, REJECTED once it was rejected.
     */
    public function withStatus(string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * The edit's version number.
     */
    public function withVersion(int $version): self
    {
        $self = clone $this;
        $self['version'] = $version;

        return $self;
    }
}
