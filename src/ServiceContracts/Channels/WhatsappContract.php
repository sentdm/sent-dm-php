<?php

declare(strict_types=1);

namespace SentDm\ServiceContracts\Channels;

use SentDm\Channels\Whatsapp\APIResponseOfWhatsappChannel;
use SentDm\Core\Exceptions\APIException;
use SentDm\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \SentDm\RequestOptions
 */
interface WhatsappContract
{
    /**
     * @api
     *
     * @param string|null $phoneNumberID Body param: The Meta phone-number id of the number on WabaId, which assigns it to this profile as the
     * number it sends from. It is not checked against the account here, so name the account's number; it is
     * refused if another profile already uses it.
     *
     * Optional: omit it to connect the account and settle the number later. Nothing picks one on your
     * behalf.
     * @param bool $sandbox Body param: Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     * @param string $wabaID Body param: WhatsApp Business Account id — one of the accounts shared into your organization. Required: the
     * organization holds one per client, and nothing but the caller says which is meant here.
     * @param string $idempotencyKey Header param: Use a fresh key per operation. Use 1–255 letters, decimal digits, hyphens or underscores (ASCII recommended; the server also accepts Unicode letters and decimal digits in a single UTF-16 unit). Other keys are ignored. Eligible stored successes replay for 24 hours; see Idempotency.
     * @param string $xProfileID Header param: An organization can select one of its profiles. The caller's own UUID leaves scope unchanged. A profile key cannot select another account.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        ?string $phoneNumberID = null,
        ?bool $sandbox = null,
        ?string $wabaID = null,
        ?string $idempotencyKey = null,
        ?string $xProfileID = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIResponseOfWhatsappChannel;
}
