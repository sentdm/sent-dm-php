<?php

declare(strict_types=1);

namespace SentDm\Messages\MessageButton\Location;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * The place a view_location button shows: its coordinates, and the label on the pin.
 *
 * @phpstan-type SentDmServicesCommonEntitiesMessageButtonLocationShape = array{
 *   label?: string|null, latitude?: string|null, longitude?: string|null
 * }
 */
final class SentDmServicesCommonEntitiesMessageButtonLocation implements BaseModel
{
    /** @use SdkModel<SentDmServicesCommonEntitiesMessageButtonLocationShape> */
    use SdkModel;

    #[Optional(nullable: true)]
    public ?string $label;

    #[Optional]
    public ?string $latitude;

    #[Optional]
    public ?string $longitude;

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
        ?string $label = null,
        ?string $latitude = null,
        ?string $longitude = null
    ): self {
        $self = new self;

        null !== $label && $self['label'] = $label;
        null !== $latitude && $self['latitude'] = $latitude;
        null !== $longitude && $self['longitude'] = $longitude;

        return $self;
    }

    public function withLabel(?string $label): self
    {
        $self = clone $this;
        $self['label'] = $label;

        return $self;
    }

    public function withLatitude(string $latitude): self
    {
        $self = clone $this;
        $self['latitude'] = $latitude;

        return $self;
    }

    public function withLongitude(string $longitude): self
    {
        $self = clone $this;
        $self['longitude'] = $longitude;

        return $self;
    }
}
