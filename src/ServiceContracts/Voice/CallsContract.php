<?php

declare(strict_types=1);

namespace SentDm\ServiceContracts\Voice;

use SentDm\CallsPage;
use SentDm\Core\Exceptions\APIException;
use SentDm\RequestOptions;
use SentDm\Voice\Calls\APIResponseOfCall;
use SentDm\Voice\Calls\APIResponseOfCallRecordings;
use SentDm\Voice\Calls\Call;

/**
 * @phpstan-import-type RequestOpts from \SentDm\RequestOptions
 */
interface CallsContract
{
    /**
     * @api
     *
     * @param string $id The call id from the route, as carried by call webhooks and the calls list, for example call_9f2ab000-0000-4000-8000-000000000001
     * @param string $xProfileID An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $id,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfCall;

    /**
     * @api
     *
     * @param string|null $agentID Query param: Optional filter on the voice agent that answered the call, such as agent_9f2ab000-0000-4000-8000-000000000001
     * @param string|null $direction Query param: Optional direction filter: outbound for calls placed from your app, inbound for calls to one of your numbers
     * @param \DateTimeInterface|null $from Query param: Only calls started at or after this time (ISO 8601)
     * @param string|null $mode Query param: Optional mode filter: inapp for calls routed by your number's callback URL, agent for calls one of your voice agents answered
     * @param string|null $number Query param: Optional filter on the number that owns the call, one of your voice-enabled numbers in E.164 format
     * @param int $page Query param: Page number (1-indexed)
     * @param int $pageSize Query param: Number of items per page
     * @param string|null $status Query param: Optional status filter: initiated, ringing, answered, completed, failed, no_answer or rejected
     * @param \DateTimeInterface|null $to Query param: Only calls started at or before this time (ISO 8601)
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @return CallsPage<Call>
     *
     * @throws APIException
     */
    public function list(
        ?string $agentID = null,
        ?string $direction = null,
        ?\DateTimeInterface $from = null,
        ?string $mode = null,
        ?string $number = null,
        ?int $page = null,
        ?int $pageSize = null,
        ?string $status = null,
        ?\DateTimeInterface $to = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): CallsPage;

    /**
     * @api
     *
     * @param string $id Path param: The call id from the route, as carried by call webhooks and the calls list, for example call_9f2ab000-0000-4000-8000-000000000001
     * @param bool $sandbox Body param: Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     * @param string $idempotencyKey Header param: Use a fresh key per operation. Use 1–255 letters, decimal digits, hyphens or underscores (ASCII recommended; the server also accepts Unicode letters and decimal digits in a single UTF-16 unit). Other keys are ignored. Eligible stored successes replay for 24 hours; see Idempotency.
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function hangup(
        string $id,
        ?bool $sandbox = null,
        ?string $idempotencyKey = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;

    /**
     * @api
     *
     * @param string $id The call id from the route, as carried by call webhooks and the calls list, for example call_9f2ab000-0000-4000-8000-000000000001
     * @param string $xProfileID An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function listRecordings(
        string $id,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfCallRecordings;

    /**
     * @api
     *
     * @param string $id Path param: The call id from the route, as carried by call webhooks and the calls list, for example call_9f2ab000-0000-4000-8000-000000000001
     * @param string $action body param: start or stop, trimmed and matched ignoring case
     * @param bool $sandbox Body param: Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     * @param string $idempotencyKey Header param: Use a fresh key per operation. Use 1–255 letters, decimal digits, hyphens or underscores (ASCII recommended; the server also accepts Unicode letters and decimal digits in a single UTF-16 unit). Other keys are ignored. Eligible stored successes replay for 24 hours; see Idempotency.
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function record(
        string $id,
        ?string $action = null,
        ?bool $sandbox = null,
        ?string $idempotencyKey = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): mixed;
}
