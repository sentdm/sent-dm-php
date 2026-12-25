<?php

declare(strict_types=1);

namespace SentDm\Channels\SMS;

use SentDm\Channels\SMS\MarketCompliance\Brand;
use SentDm\Channels\SMS\MarketCompliance\Campaign;
use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * The compliance values a market registers with. `brand` and `campaign` apply to US `TEN_DLC`; other markets use keys from their own requirements for answers. Upload files separately.
 *
 * @phpstan-import-type BrandShape from \SentDm\Channels\SMS\MarketCompliance\Brand
 * @phpstan-import-type CampaignShape from \SentDm\Channels\SMS\MarketCompliance\Campaign
 *
 * @phpstan-type MarketComplianceShape = array{
 *   brand?: null|Brand|BrandShape, campaign?: null|Campaign|CampaignShape
 * }
 */
final class MarketCompliance implements BaseModel
{
    /** @use SdkModel<MarketComplianceShape> */
    use SdkModel;

    /**
     * Business identity. A US 10DLC registration requires a brand. Supply the business identity or use { "inherit": true } on a profile to inherit the organization's brand.
     */
    #[Optional]
    public ?Brand $brand;

    /**
     * Messaging campaign. Describe what the campaign sends and how recipients consented. To inherit the organization's campaign and brand on a profile, send { "inherit": true } in both objects. Required when `compliance.campaign.inherit != true`.
     */
    #[Optional]
    public ?Campaign $campaign;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Brand|BrandShape|null $brand
     * @param Campaign|CampaignShape|null $campaign
     */
    public static function with(
        Brand|array|null $brand = null,
        Campaign|array|null $campaign = null
    ): self {
        $self = new self;

        null !== $brand && $self['brand'] = $brand;
        null !== $campaign && $self['campaign'] = $campaign;

        return $self;
    }

    /**
     * Business identity. A US 10DLC registration requires a brand. Supply the business identity or use { "inherit": true } on a profile to inherit the organization's brand.
     *
     * @param Brand|BrandShape $brand
     */
    public function withBrand(Brand|array $brand): self
    {
        $self = clone $this;
        $self['brand'] = $brand;

        return $self;
    }

    /**
     * Messaging campaign. Describe what the campaign sends and how recipients consented. To inherit the organization's campaign and brand on a profile, send { "inherit": true } in both objects. Required when `compliance.campaign.inherit != true`.
     *
     * @param Campaign|CampaignShape $campaign
     */
    public function withCampaign(Campaign|array $campaign): self
    {
        $self = clone $this;
        $self['campaign'] = $campaign;

        return $self;
    }
}
