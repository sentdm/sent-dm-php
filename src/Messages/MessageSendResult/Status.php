<?php

declare(strict_types=1);

namespace SentDm\Messages\MessageSendResult;

/**
 * QUEUED: the batch is accepted. A request that carried scheduled_at is QUEUED
 *             here too; each message moves to SCHEDULED once it is held, as GET /v3/messages/{id} and the
 *             message.scheduled webhook report.
 */
enum Status: string
{
    case QUEUED = 'QUEUED';
}
