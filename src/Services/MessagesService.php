<?php

declare(strict_types=1);

namespace SentDm\Services;

use SentDm\Client;
use SentDm\Core\Exceptions\APIException;
use SentDm\Core\Util;
use SentDm\Messages\APIResponseOfCancelledMessage;
use SentDm\Messages\APIResponseOfMessage;
use SentDm\Messages\APIResponseOfMessageActivities;
use SentDm\Messages\MessageChannelOptions;
use SentDm\Messages\MessageSendResponse;
use SentDm\RequestOptions;
use SentDm\ServiceContracts\MessagesContract;
use SentDm\Templates\TemplateRef;

/**
 * Send a message and follow what happened to it.
 *
 * One endpoint sends on any channel: pass `channel: "sent"` and we pick between SMS, WhatsApp and RCS per recipient using your routing rules, or name a channel to pin it. A send is accepted asynchronously — `POST /v3/messages` returns an id, and delivery is reported through `GET /v3/messages/{id}`, its activities, or a webhook.
 *
 * **A message needs a sender.** What you can send, where, and at what cost is decided by the markets under **Channels**. A `202` can be followed by a routing failure if there is no sender for the destination. Check the individual message status.
 *
 * **A message can be resent.** `POST /v3/messages/{id}/resend` sends a finished message — typically one BLOCKED for insufficient balance — again, as a new message with its own id. It is a new send, not a free retry: every policy runs again, the new message is billed, and its status webhooks fire for its own id. A FILTERED message is never resendable.
 *
 * **A scheduled message can be called off.** `POST /v3/messages/{id}/cancel` cancels a send you scheduled with `scheduled_at`, as long as it has not been released yet. Cancelling is free, fires `message.cancelled`, and is final — a cancelled message cannot be resent.
 *
 * @phpstan-import-type MessageChannelOptionsShape from \SentDm\Messages\MessageChannelOptions
 * @phpstan-import-type TemplateRefShape from \SentDm\Templates\TemplateRef
 * @phpstan-import-type RequestOpts from \SentDm\RequestOptions
 */
final class MessagesService implements MessagesContract
{
    /**
     * @api
     */
    public MessagesRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new MessagesRawService($client);
    }

    /**
     * @api
     *
     * Calls off a message you scheduled with `scheduled_at`, before it is released for sending. The message moves to `CANCELLED`, which is terminal, and it is never sent.
     *
     * **Only a SCHEDULED message can be cancelled.** A message that has already been released — queued, in flight, or finished — returns 409. The release sweeper runs continuously, so a cancellation sent within about a minute of the scheduled instant can lose that race and be refused; cancel with time to spare.
     *
     * **One message per call.** A send to many recipients, or on several channels, becomes one message per recipient × channel, each with its own id; cancel the ones you want stopped. There is no bulk cancellation.
     *
     * **Cancelling is free**, and nothing was charged for the hold in the first place — a scheduled message is only priced and billed at release.
     *
     * **The `message.cancelled` event** carries the original `scheduled_at`. Repeating the cancellation returns `200` without creating another event. Webhook delivery can retry. `Idempotency-Key` is honoured.
     *
     * A cancelled message cannot be resent — send a new one.
     *
     * The response is the message itself, in the same shape `GET /v3/messages/{id}` returns, so the `status` you read back is the one now stored on the row, and `scheduled_at` is the time it would have gone out. `GET /v3/messages/{id}` keeps reporting both afterwards.
     *
     * Sent writes CANCELLED before reading the timeline, so the returned `events` includes the cancellation. A separate cached message lookup can briefly show the previous state.
     *
     * @param string $id Path param: Message ID
     * @param bool $sandbox Body param: Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     * @param string $idempotencyKey Header param: Use a fresh key per operation. Use 1–255 letters, decimal digits, hyphens or underscores (ASCII recommended; the server also accepts Unicode letters and decimal digits in a single UTF-16 unit). Other keys are ignored. Eligible stored successes replay for 24 hours; see Idempotency.
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function cancel(
        string $id,
        ?bool $sandbox = null,
        ?string $idempotencyKey = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfCancelledMessage {
        $params = Util::removeNulls(
            [
                'sandbox' => $sandbox,
                'idempotencyKey' => $idempotencyKey,
                'xProfileID' => $xProfileID,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->cancel($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Resends a message you already sent, as a new message, without rebuilding the request. The typical use is recovering a BLOCKED message — for example one refused for insufficient balance — after the account has been topped up.
     *
     * **A resend is a new message.** It gets its own message id, returned in `recipients[0].message_id`, with its own status, delivery attempts and charge. The message you resent is left exactly as it was. Each accepted resend is billed; a client that resends on every failure is charged on every loop.
     *
     * **Every policy runs again.** The resend goes back through the full send pipeline — consent, balance, KYC and channel quota, template approval, quiet hours and channel health — so it can land on BLOCKED, FILTERED or SCHEDULED again rather than being sent, exactly as a fresh send would. Status webhooks (message.queued, message.sent, message.delivered, message.blocked, message.filtered, message.failed) fire for the new message id.
     *
     * **What can be resent.** A message in a terminal state — DELIVERED, FAILED, READ or BLOCKED — or one stuck at SENT for more than 15 minutes. A FILTERED message can never be resent: the recipient opted out or a routing rule refused the send. A message still in flight (QUEUED, PROCESSED, ROUTED), held for quiet hours (SCHEDULED), or SENT less than 15 minutes ago returns 409. A message can be resent more than once, one resend at a time: while an earlier resend of it is still in flight, a new resend returns 409. Each accepted resend is another new message. A resend can itself be resent; the new message's parent is still the original.
     *
     * The resend keeps the channel the message was originally requested on; the channel cannot be changed on a resend. To change channels, send a new message. An identical retry with the same `Idempotency-Key` can replay a stored success. Check the outcome before retrying to avoid duplicate sends.
     *
     * The response has the same shape as `POST /v3/messages`: `recipients` has a single entry whose `message_id` is the new message's id.
     *
     * @param string $id Path param: Message ID
     * @param bool $sandbox Body param: Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     * @param string $idempotencyKey Header param: Use a fresh key per operation. Use 1–255 letters, decimal digits, hyphens or underscores (ASCII recommended; the server also accepts Unicode letters and decimal digits in a single UTF-16 unit). Other keys are ignored. Eligible stored successes replay for 24 hours; see Idempotency.
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function resend(
        string $id,
        ?bool $sandbox = null,
        ?string $idempotencyKey = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): MessageSendResponse {
        $params = Util::removeNulls(
            [
                'sandbox' => $sandbox,
                'idempotencyKey' => $idempotencyKey,
                'xProfileID' => $xProfileID,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->resend($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Retrieves the activity log for a specific message. Activities track the message lifecycle including acceptance, processing, sending, delivery, and any errors. Only the newest entry per status is returned, including SCHEDULED, CANCELLED, FILTERED and BLOCKED. SCHEDULED and CANCELLED can carry scheduled_at, the latest hold's due time. Prices are message totals repeated on each activity.
     *
     * @param string $id Message ID from route parameter
     * @param string $xProfileID An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveActivities(
        string $id,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfMessageActivities {
        $params = Util::removeNulls(['xProfileID' => $xProfileID]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveActivities($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Retrieves the current status and details of a message by ID. Includes delivery status, timestamps, and error information if applicable. A message that is or was held for a later time (a send you scheduled with scheduled_at, a quiet-hours hold, or a message you cancelled while it was held) is returned as a ScheduledMessageResponse: the same fields plus scheduled_at, the instant it is held for in UTC — or, on a CANCELLED message, the instant that was called off. A message sent immediately has no scheduled_at key.
     *
     * @param string $id Message ID
     * @param string $xProfileID An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieveStatus(
        string $id,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfMessage {
        $params = Util::removeNulls(['xProfileID' => $xProfileID]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieveStatus($id, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Sends a template or plain text to one or more recipients. A `202` confirms acceptance. A missing SMS route can cause a later delivery failure. Supports multi-channel broadcast — when multiple channels are specified (e.g. ["sms", "whatsapp"]), a separate message is created for each distinct (recipient, channel) pair: a recipient or channel listed twice is sent once. To choose which of your own numbers a send goes out from, use 'channels': {"sms": [{"from": ["+12125550000", "+14155550000"]}]}. Each channel holds a list of entries, each with 'from' and optionally 'country' and 'strategy'; 'country' and 'strategy' are stored but not acted on yet, so every entry's numbers apply to every recipient on that channel. Every number listed must be an active sender on your account. Like the other account-level preconditions below, that is checked per message rather than when the request is received: the request is still accepted with 202, and each affected message is reported as BLOCKED with error code BUSINESS_029 on GET /v3/messages/{id} and the message.blocked webhook. Each channel's numbers restrict which numbers that channel may use; it does not choose channels — 'channel' does, and the two can be combined. With 'channel' left at auto-detect, a recipient best served by a channel you listed no numbers for still goes out on it. Where several of the listed numbers could serve a recipient, routing prefers the one whose area code matches theirs. Keys: sms, whatsapp, rcs, mms. Returns immediately with per-recipient message IDs for async tracking via webhooks or the GET /v3/messages/{id} endpoint. Use sandbox: true to simulate without template lookup, message storage, queueing, callbacks or charges. An omitted or false flag allows delivery. On a live send, an unknown template returns 404 (RESOURCE_002), and an explicitly requested channel without template approval can return 400 (BUSINESS_012). Later preconditions include insufficient balance, a template not approved for sending, or free-form content with no open conversation with the contact. These later gates can produce BLOCKED after 202 on GET /v3/messages/{id} and the message.blocked webhook. To send later, set scheduled_at (ISO-8601 with an explicit UTC offset; a value without one is rejected) between 1 minute and 30 days ahead: the response is a ScheduledSendMessageResponse (the same fields plus scheduled_at; status is still QUEUED). A message held as SCHEDULED becomes eligible for asynchronous release at that time, and a message.scheduled webhook fires once it is held. Balance and template approval are evaluated at release, not at acceptance. Quiet hours are not checked when the request is accepted: if the time falls inside a legally protected quiet-hours window for a recipient, that message is moved to the next allowed time at release and a second message.scheduled webhook reports the new scheduled_at. An account may hold at most 1,000,000 scheduled messages at once: a message scheduled past that is reported as BLOCKED (LIMIT_001) instead of being held. Pass an optional agent_id (UUID of one of your non-retired Sent Agents) to hand off each recipient to that agent once their message is accepted by the provider (SENT). For scheduled messages, enrollment runs after release when the message is sent; cancelled, blocked, or failed sends (including carrier failures received before enrollment runs) are not enrolled, and a carrier failure arriving after enrollment ends the newly created instance if no turn has started yet. The agent's configured mode governs routing and wakes, and the transactional send does not count against the agent's spend cap.
     *
     * @param string|null $agentID Body param: Optional Sent Agent ID to hand this conversation off to. The agent must belong to your account
     * and must not be stopped or archived. Each recipient is enrolled with the agent asynchronously
     * once their message is accepted by the provider (SENT), including when a scheduled message
     * is released, and the agent's configured mode governs routing and wakes. Cancelled, blocked, or
     * failed sends (including carrier failures received before enrollment runs) are not enrolled, and
     * a carrier failure arriving after enrollment ends the newly created instance if no turn has started yet.
     * Transactional sends with agent_id do not count against the agent's spend cap or billing.
     * @param list<string>|null $channel Body param: Channels to broadcast on, e.g. ["whatsapp", "sms"].
     * Each channel produces a separate message per recipient.
     * A channel listed more than once is sent on once, so each recipient gets at most one
     * message per distinct channel.
     * "sent" = auto-detect.
     * Defaults to ["sent"] (auto-detect) if omitted.
     * @param array<string,list<MessageChannelOptions|MessageChannelOptionsShape>>|null $channels Body param: Which of your own numbers to send from, keyed by channel, each channel holding a list of entries:
     * {"sms": [{"country": "US", "from": ["+12125550000", "+14155550000"]}, {"from": ["+447700800001"]}]}.
     * Any real channel may be a key; sent, which is auto-detect rather than a channel, is rejected.
     * country and strategy are accepted and stored but not acted on yet: every entry's
     * numbers apply to every recipient on that channel.
     *
     * This does not choose channels — Channel does, and the two combine:
     * "channel": ["sms"] with an sms list sends on SMS from those numbers. Each list only
     * narrows which of its own channel's routes may win, so with Channel left at
     * auto-detect a recipient best served by a channel with no list still goes out on it. Routing itself
     * is unchanged: the same rules are scored and ranked the same way, with routes pinned to numbers you
     * did not list removed from the running.
     *
     * Each channel's list is independent: an sms list does not restrict MMS. To choose the
     * numbers a message may go out from as MMS, name them under mms. MMS sends from your SMS numbers, so
     * an mms list may name any of your active SMS numbers whose market carries MMS — the ones listed under
     * mms in your channels.
     *
     * Every number must be an active sender on your account. The request itself is still
     * accepted (202) if one is not — like every other send-time rule, that is decided per message, so
     * each affected message is recorded BLOCKED with error code BUSINESS_029 and reported on
     * GET /v3/messages and the status webhook.
     * @param list<string>|null $mediaURLs Body param: Attachments for this send, as publicly fetchable https URLs. Used by the MMS channel and ignored
     * by every other one.
     *
     * Supplying these replaces the media on the template's mms body rather than
     * adding to it, so a template can hold a default creative while a caller still sends something
     * recipient-specific.
     *
     * Their presence is also what makes a message eligible for MMS on an auto-detect send: a
     * message with nothing attached is delivered as SMS, because an MMS with no media is a more
     * expensive text message. For the same reason a send that names mms in channel with
     * nothing attached, here or on the template, is refused with a 400.
     *
     * The recipient's carrier fetches each URL after the send is accepted, so it must stay
     * publicly reachable — a link that expires, or one behind auth, arrives as a failed message.
     * @param bool $sandbox Body param: Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     * @param \DateTimeInterface|null $scheduledAt Body param: Optional future send time as an ISO-8601 timestamp with an explicit UTC offset, e.g.
     * 2026-10-01T09:00:00+02:00 or 2026-10-01T07:00:00Z. A value without an offset is rejected
     * (400) rather than read in the server's zone. The offset only fixes the instant: it is stored and echoed
     * in UTC as scheduled_at. Omit to send now. Must be at least one minute ahead and at most 30 days
     * ahead. The initial response is QUEUED. A held message becomes SCHEDULED and eligible for asynchronous release at that time. Quiet hours,
     * balance and template approval are evaluated at release, not at acceptance: a message whose time
     * falls inside a recipient's protected quiet-hours window is moved to the next allowed time and a second
     * message.scheduled webhook reports the new scheduled_at.
     * @param string|null $subject Body param: Subject line for this send, overriding the template's. MMS only; ignored on every other channel.
     * Most handsets render it above the body, some ignore it entirely.
     * @param TemplateRef|TemplateRefShape|null $template body param: SDK-style template reference: resolve by id, by slug or by name (exactly one), with optional parameters
     * @param string|null $text Body param: Plain-text (free-form) message body, at most 4,096 characters. Provide either Template or this.
     * @param list<string> $to Body param: Recipient numbers that can be normalized to E.164. Responses can echo the input without a leading plus.
     * A number listed more than once, in any format, is sent to once. The deployment's recipient limit applies (default 1,000 per request).
     * @param string $idempotencyKey Header param: Use a fresh key per operation. Use 1–255 letters, decimal digits, hyphens or underscores (ASCII recommended; the server also accepts Unicode letters and decimal digits in a single UTF-16 unit). Other keys are ignored. Eligible stored successes replay for 24 hours; see Idempotency.
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function send(
        ?string $agentID = null,
        ?array $channel = null,
        ?array $channels = null,
        ?array $mediaURLs = null,
        ?bool $sandbox = null,
        ?\DateTimeInterface $scheduledAt = null,
        ?string $subject = null,
        TemplateRef|array|null $template = null,
        ?string $text = null,
        ?array $to = null,
        ?string $idempotencyKey = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): MessageSendResponse {
        $params = Util::removeNulls(
            [
                'agentID' => $agentID,
                'channel' => $channel,
                'channels' => $channels,
                'mediaURLs' => $mediaURLs,
                'sandbox' => $sandbox,
                'scheduledAt' => $scheduledAt,
                'subject' => $subject,
                'template' => $template,
                'text' => $text,
                'to' => $to,
                'idempotencyKey' => $idempotencyKey,
                'xProfileID' => $xProfileID,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->send(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
