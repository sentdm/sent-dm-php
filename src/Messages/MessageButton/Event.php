<?php

declare(strict_types=1);

namespace SentDm\Messages\MessageButton;

use SentDm\Core\Concerns\SdkUnion;
use SentDm\Core\Conversion\Contracts\Converter;
use SentDm\Core\Conversion\Contracts\ConverterSource;
use SentDm\Messages\MessageButton\Event\SentDmServicesCommonEntitiesMessageButtonEvent;

/**
 * A calendar button's event, which RCS adds to the phone's calendar; null on every other button.
 *
 * @phpstan-import-type SentDmServicesCommonEntitiesMessageButtonEventShape from \SentDm\Messages\MessageButton\Event\SentDmServicesCommonEntitiesMessageButtonEvent
 *
 * @phpstan-type EventVariants = mixed|null|SentDmServicesCommonEntitiesMessageButtonEvent
 * @phpstan-type EventShape = EventVariants|SentDmServicesCommonEntitiesMessageButtonEventShape
 */
final class Event implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [SentDmServicesCommonEntitiesMessageButtonEvent::class, 'mixed'];
    }
}
