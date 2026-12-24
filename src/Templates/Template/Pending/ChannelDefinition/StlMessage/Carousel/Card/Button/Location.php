<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Button;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type LatitudeVariants from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Button\Location\Latitude
 * @phpstan-import-type LongitudeVariants from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Button\Location\Longitude
 * @phpstan-import-type LatitudeShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Button\Location\Latitude
 * @phpstan-import-type LongitudeShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel\Card\Button\Location\Longitude
 *
 * @phpstan-type LocationShape = array{
 *   latitude: LatitudeShape,
 *   longitude: LongitudeShape,
 *   address?: string|null,
 *   name?: string|null,
 * }
 */
final class Location implements BaseModel
{
    /** @use SdkModel<LocationShape> */
    use SdkModel;

    /**
     * Aliases: none. Group: Location and contact. Usage: Map it to the location's latitude. Place the pin; never remove it. May be a variable ({{name}}) filled with a number per send.
     *
     * @var LatitudeVariants $latitude
     */
    #[Required]
    public float|string $latitude;

    /**
     * Aliases: none. Group: Location and contact. Usage: Map it to the location's longitude. Place the pin; never remove it. May be a variable ({{name}}) filled with a number per send.
     *
     * @var LongitudeVariants $longitude
     */
    #[Required]
    public float|string $longitude;

    /**
     * Aliases: Venue address. Group: Location and contact. Usage: Map it to the place's address (a Telegram venue's address). Describe where the place is; drop it where a channel shows the pin only.
     */
    #[Optional]
    public ?string $address;

    /**
     * Aliases: Place name, Venue title. Group: Location and contact. Usage: Map it to the place's name (a Telegram venue's title). Name the place; drop it where a channel shows the pin only.
     */
    #[Optional]
    public ?string $name;

    /**
     * `new Location()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Location::with(latitude: ..., longitude: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Location)->withLatitude(...)->withLongitude(...)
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
     * @param LatitudeShape $latitude
     * @param LongitudeShape $longitude
     */
    public static function with(
        float|string $latitude,
        float|string $longitude,
        ?string $address = null,
        ?string $name = null,
    ): self {
        $self = new self;

        $self['latitude'] = $latitude;
        $self['longitude'] = $longitude;

        null !== $address && $self['address'] = $address;
        null !== $name && $self['name'] = $name;

        return $self;
    }

    /**
     * Aliases: none. Group: Location and contact. Usage: Map it to the location's latitude. Place the pin; never remove it. May be a variable ({{name}}) filled with a number per send.
     *
     * @param LatitudeShape $latitude
     */
    public function withLatitude(float|string $latitude): self
    {
        $self = clone $this;
        $self['latitude'] = $latitude;

        return $self;
    }

    /**
     * Aliases: none. Group: Location and contact. Usage: Map it to the location's longitude. Place the pin; never remove it. May be a variable ({{name}}) filled with a number per send.
     *
     * @param LongitudeShape $longitude
     */
    public function withLongitude(float|string $longitude): self
    {
        $self = clone $this;
        $self['longitude'] = $longitude;

        return $self;
    }

    /**
     * Aliases: Venue address. Group: Location and contact. Usage: Map it to the place's address (a Telegram venue's address). Describe where the place is; drop it where a channel shows the pin only.
     */
    public function withAddress(string $address): self
    {
        $self = clone $this;
        $self['address'] = $address;

        return $self;
    }

    /**
     * Aliases: Place name, Venue title. Group: Location and contact. Usage: Map it to the place's name (a Telegram venue's title). Name the place; drop it where a channel shows the pin only.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }
}
