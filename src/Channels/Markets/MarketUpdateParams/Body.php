<?php

declare(strict_types=1);

namespace SentDm\Channels\Markets\MarketUpdateParams;

use SentDm\Channels\SMS\MarketCompliance;
use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * Base for v3 request DTOs. The API key is not bound here: CustomerV3AuthenticationHandler reads it from
 * the headers and endpoints read the customer from the CustomerId claim. An endpoint that takes no input
 * uses FastEndpoints' EmptyRequest, because a request DTO with nothing to bind fails on its first request.
 *
 * @phpstan-import-type MarketComplianceShape from \SentDm\Channels\SMS\MarketCompliance
 *
 * @phpstan-type BodyShape = array{
 *   compliance?: null|MarketCompliance|MarketComplianceShape, sandbox?: bool|null
 * }
 */
final class Body implements BaseModel
{
    /** @use SdkModel<BodyShape> */
    use SdkModel;

    /**
     * The compliance values a market registers with. `brand` and `campaign` apply to US `TEN_DLC`; other markets use keys from their own requirements for answers. Upload files separately.
     */
    #[Optional]
    public ?MarketCompliance $compliance;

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
     *
     * @param MarketCompliance|MarketComplianceShape|null $compliance
     */
    public static function with(
        MarketCompliance|array|null $compliance = null,
        ?bool $sandbox = null
    ): self {
        $self = new self;

        null !== $compliance && $self['compliance'] = $compliance;
        null !== $sandbox && $self['sandbox'] = $sandbox;

        return $self;
    }

    /**
     * The compliance values a market registers with. `brand` and `campaign` apply to US `TEN_DLC`; other markets use keys from their own requirements for answers. Upload files separately.
     *
     * @param MarketCompliance|MarketComplianceShape $compliance
     */
    public function withCompliance(MarketCompliance|array $compliance): self
    {
        $self = clone $this;
        $self['compliance'] = $compliance;

        return $self;
    }

    public function withSandbox(bool $sandbox): self
    {
        $self = clone $this;
        $self['sandbox'] = $sandbox;

        return $self;
    }
}
