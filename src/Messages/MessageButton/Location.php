<?php

declare(strict_types=1);

namespace SentDm\Messages\MessageButton;

use SentDm\Core\Concerns\SdkUnion;
use SentDm\Core\Conversion\Contracts\Converter;
use SentDm\Core\Conversion\Contracts\ConverterSource;
use SentDm\Messages\MessageButton\Location\SentDmServicesCommonEntitiesMessageButtonLocation;

/**
 * A view_location button's place, which RCS opens in the phone's maps app; null on every other button.
 *
 * @phpstan-import-type SentDmServicesCommonEntitiesMessageButtonLocationShape from \SentDm\Messages\MessageButton\Location\SentDmServicesCommonEntitiesMessageButtonLocation
 *
 * @phpstan-type LocationVariants = mixed|null|SentDmServicesCommonEntitiesMessageButtonLocation
 * @phpstan-type LocationShape = LocationVariants|SentDmServicesCommonEntitiesMessageButtonLocationShape
 */
final class Location implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [SentDmServicesCommonEntitiesMessageButtonLocation::class, 'mixed'];
    }
}
