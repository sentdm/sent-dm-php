<?php

declare(strict_types=1);

namespace SentDm\Webhooks\WebhookDelivery;

use SentDm\Core\Concerns\SdkUnion;
use SentDm\Core\Conversion\Contracts\Converter;
use SentDm\Core\Conversion\Contracts\ConverterSource;
use SentDm\Webhooks\AgentEvent;
use SentDm\Webhooks\CallEvent;
use SentDm\Webhooks\ChannelEvent;
use SentDm\Webhooks\ContactEvent;
use SentDm\Webhooks\InboundMessageEvent;
use SentDm\Webhooks\LinkEvent;
use SentDm\Webhooks\MessageEvent;
use SentDm\Webhooks\TemplateEvent;

/**
 * The original event body, or null when the delivery provider no longer has it. One of the eight
 * webhook envelopes:
 *
 * message — an outbound message changed status.
 * message with event: message.received — someone replied to you.
 * templates — a template was approved, rejected, paused or similar.
 * channel — one of your markets moved in provisioning or compliance.
 * contact — a consent signal: opt-in, opt-out or help.
 * link — a tracked short link was clicked or a hosted file downloaded, or one
 *   expired or was revoked.
 * call — a phone call changed state or a recording became available.
 * agent — a Sent agent changed status, performed an activity, or awaits a
 *   decision.
 *
 * Read field and event to tell which, the same way your endpoint does.
 * The two message envelopes are the reason that is two fields and not one: they share
 * a field and differ by event.
 *
 * Treat the list as open. New families are added over time, and a handler that rejects an
 * envelope it does not recognise will break on the next addition rather than ignore it.
 *
 * @phpstan-import-type MessageEventShape from \SentDm\Webhooks\MessageEvent
 * @phpstan-import-type InboundMessageEventShape from \SentDm\Webhooks\InboundMessageEvent
 * @phpstan-import-type TemplateEventShape from \SentDm\Webhooks\TemplateEvent
 * @phpstan-import-type ChannelEventShape from \SentDm\Webhooks\ChannelEvent
 * @phpstan-import-type ContactEventShape from \SentDm\Webhooks\ContactEvent
 * @phpstan-import-type LinkEventShape from \SentDm\Webhooks\LinkEvent
 * @phpstan-import-type CallEventShape from \SentDm\Webhooks\CallEvent
 * @phpstan-import-type AgentEventShape from \SentDm\Webhooks\AgentEvent
 *
 * @phpstan-type EventDataVariants = MessageEvent|InboundMessageEvent|TemplateEvent|ChannelEvent|ContactEvent|LinkEvent|CallEvent|AgentEvent
 * @phpstan-type EventDataShape = EventDataVariants|MessageEventShape|InboundMessageEventShape|TemplateEventShape|ChannelEventShape|ContactEventShape|LinkEventShape|CallEventShape|AgentEventShape
 */
final class EventData implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [
            MessageEvent::class,
            InboundMessageEvent::class,
            TemplateEvent::class,
            ChannelEvent::class,
            ContactEvent::class,
            LinkEvent::class,
            CallEvent::class,
            AgentEvent::class,
        ];
    }
}
