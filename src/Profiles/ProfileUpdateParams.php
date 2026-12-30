<?php

declare(strict_types=1);

namespace SentDm\Profiles;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Concerns\SdkParams;
use SentDm\Core\Contracts\BaseModel;

/**
 * **Deprecated.** This endpoint is replaced by `/v3/sender-profiles` and will be removed in a future release. New integrations should use `/v3/sender-profiles`, which models a profile's markets, compliance, brand, campaigns and billing explicitly.
 *
 * Updates a profile's configuration and settings. Requires admin role in the organization: a signed-in admin, or an API key issued with the admin role. Supply at least one supported change. An SMS number can be changed on its own. Number transfers involve separate operations. If release or association fails, other profile edits may already be saved and the old number may have been released. Check assignments before retrying. Replace an existing US SMS sender with a US number. Without a US sender, a first non-US assignment adds a sender in that market and `sending_phone_number` stays null. Check `GET /v3/channels/sms` for market senders. A number being released cannot be the final sender on the other channel. A WhatsApp-only change cannot release a number used by SMS in any market, MMS or voice. Configure WhatsApp on the profile before assigning a WhatsApp number. Changing the number clears its old Meta phone number ID. The new number needs registration before it can send. An empty `sending_phone_number` releases the current US sender when paired with another supported edit. Empty input alone returns 400. Whitespace alone is ignored. Set `short_name` to `""` to clear it. Omission, null and whitespace-only input leave it unchanged.
 *
 * ## Brand Management
 *
 * Include the optional `brand` field to create or update the brand associated with this profile. The brand holds KYC and TCR compliance data (legal business info, contact details, messaging vertical). Once a brand has been submitted to TCR it cannot be modified. Setting `inherit_tcr_brand: true` and providing `brand` in the same request is not allowed.
 *
 * ## Payment Details
 *
 * Only `billing_model` changes billing. Switching to `profile` or `profile_and_organization` requires `billing_contact`. It is validated for compatibility but does not change the invoice recipient. A change of payer returns `400` while the current payer has a negative balance. Sandbox checks billing transitions only for an existing profile you administer in this organization, and does not check the payer's balance: a change it accepts can still return `400` live. A request with only `billing_contact` returns `400`. Do not send `payment_details`: this route does not register a card. Manage payment methods in the dashboard.
 *
 * ## Deprecated fields
 *
 * `sending_phone_number_profile_id` and `sending_whatsapp_number_profile_id` are **accepted and ignored**. Sender borrowing is gone: a profile cannot send from another profile's number, because two profiles behind one sender makes an inbound reply and a delivery receipt ambiguous about whose they are.
 *
 * Neither field counts as a change. Sending only retired fields returns `400`. Both read back as `null`.
 *
 * Give the profile a sender of its own instead — `POST /v3/channels/sms` or `POST /v3/channels/whatsapp`, sent with the `x-profile-id` header naming it.
 *
 * @deprecated
 * @see SentDm\Services\ProfilesService::update()
 *
 * @phpstan-import-type BillingContactInfoShape from \SentDm\Profiles\BillingContactInfo
 * @phpstan-import-type BrandsBrandDataShape from \SentDm\Profiles\BrandsBrandData
 * @phpstan-import-type PaymentDetailsShape from \SentDm\Profiles\PaymentDetails
 *
 * @phpstan-type ProfileUpdateParamsShape = array{
 *   allowContactSharing?: bool|null,
 *   allowNumberChangeDuringOnboarding?: bool|null,
 *   allowTemplateSharing?: bool|null,
 *   billingContact?: null|BillingContactInfo|BillingContactInfoShape,
 *   billingModel?: string|null,
 *   brand?: null|BrandsBrandData|BrandsBrandDataShape,
 *   description?: string|null,
 *   icon?: string|null,
 *   inheritContacts?: bool|null,
 *   inheritTcrBrand?: bool|null,
 *   inheritTcrCampaign?: bool|null,
 *   inheritTemplates?: bool|null,
 *   name?: string|null,
 *   paymentDetails?: null|PaymentDetails|PaymentDetailsShape,
 *   sandbox?: bool|null,
 *   sendingPhoneNumber?: string|null,
 *   sendingPhoneNumberProfileID?: string|null,
 *   sendingWhatsappNumberProfileID?: string|null,
 *   shortName?: string|null,
 *   whatsappPhoneNumber?: string|null,
 *   idempotencyKey?: string|null,
 *   xProfileID?: string|null,
 * }
 */
final class ProfileUpdateParams implements BaseModel
{
    /** @use SdkModel<ProfileUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * @deprecated
     *
     * Deprecated. Accepted and ignored. Contact and template sharing between sender profiles is gone
     * — a profile sees only what it owns, and the organization still sees all of its profiles' contacts and
     * templates through read-time widening. The four columns behind these flags were dropped by
     * M260720120000.
     *
     * Retired the same way as SendingPhoneNumberProfileId, and for the same reason: the
     * properties stay bound so an SDK that assigns them keeps compiling, and a 400 would break a
     * working integration over a capability that is gone regardless. Every profile reports all four as
     * false, so a caller that checks its own write can see it did not take.
     */
    #[Optional('allow_contact_sharing', nullable: true)]
    public ?bool $allowContactSharing;

    /**
     * Whether number changes are allowed during onboarding (optional).
     */
    #[Optional('allow_number_change_during_onboarding', nullable: true)]
    public ?bool $allowNumberChangeDuringOnboarding;

    /**
     * @deprecated
     */
    #[Optional('allow_template_sharing', nullable: true)]
    public ?bool $allowTemplateSharing;

    /**
     * Legacy contact validated on explicit profile billing selections at creation and on
     * switches to profile billing. Supplying a contact does not update invoice delivery.
     */
    #[Optional('billing_contact', nullable: true)]
    public ?BillingContactInfo $billingContact;

    /**
     * Billing model: profile, organization, or profile_and_organization (optional).
     * Switching to either profile billing model requires billing_contact.
     * - "organization": the organization's billing details are used; no profile-level billing info needed.
     * - "profile": the profile is billed independently.
     * - "profile_and_organization": the profile is billed first with the organization as fallback.
     */
    #[Optional('billing_model', nullable: true)]
    public ?string $billingModel;

    /**
     * Brand and KYC data grouped into contact, business, and compliance sections.
     */
    #[Optional(nullable: true)]
    public ?BrandsBrandData $brand;

    /**
     * Profile description (optional).
     */
    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * HTTP or HTTPS icon URL. On PATCH, an empty string clears it.
     */
    #[Optional(nullable: true)]
    public ?string $icon;

    /**
     * @deprecated
     */
    #[Optional('inherit_contacts', nullable: true)]
    public ?bool $inheritContacts;

    /**
     * Whether this profile inherits TCR brand from organization (optional).
     */
    #[Optional('inherit_tcr_brand', nullable: true)]
    public ?bool $inheritTcrBrand;

    /**
     * Whether this profile inherits TCR campaign from organization (optional).
     */
    #[Optional('inherit_tcr_campaign', nullable: true)]
    public ?bool $inheritTcrCampaign;

    /**
     * @deprecated
     */
    #[Optional('inherit_templates', nullable: true)]
    public ?bool $inheritTemplates;

    /**
     * Profile name (optional).
     */
    #[Optional(nullable: true)]
    public ?string $name;

    /**
     * @deprecated
     *
     * Deprecated. Omit this field. No card is registered or forwarded to a payment processor.
     */
    #[Optional('payment_details', nullable: true)]
    public ?PaymentDetails $paymentDetails;

    /**
     * Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     */
    #[Optional]
    public ?bool $sandbox;

    /**
     * Direct phone number for SMS sending (optional). Replace a US sender with another US number.
     * With no US sender, a first non-US assignment appears in GET /v3/channels/sms
     * and leaves the profile's US sending_phone_number null.
     * An empty string alongside another supported edit releases the current US sender.
     * Empty input alone returns 400. Omission, null and whitespace leave the number unchanged.
     */
    #[Optional('sending_phone_number', nullable: true)]
    public ?string $sendingPhoneNumber;

    /**
     * @deprecated
     *
     * Deprecated. Accepted and ignored. Sender borrowing is gone: a profile cannot send from another
     * profile's SMS number. This field reads back as null. A request with only retired fields returns 400.
     *
     * Give the profile a sender of its own instead: POST /v3/channels/sms with the
     * x-profile-id header naming it.
     */
    #[Optional('sending_phone_number_profile_id', nullable: true)]
    public ?string $sendingPhoneNumberProfileID;

    /**
     * @deprecated
     */
    #[Optional('sending_whatsapp_number_profile_id', nullable: true)]
    public ?string $sendingWhatsappNumberProfileID;

    /**
     * Set to an empty string to clear. Omit or send null to leave unchanged. A new name must be
     * 3–11 ASCII letters, digits and spaces, including at least one letter. Whitespace alone is ignored.
     */
    #[Optional('short_name', nullable: true)]
    public ?string $shortName;

    /**
     * Direct phone number for WhatsApp sending (optional). An empty string clears it.
     * The profile changes after the inventory transfer succeeds. A replacement needs
     * its own Meta registration before it can send.
     */
    #[Optional('whatsapp_phone_number', nullable: true)]
    public ?string $whatsappPhoneNumber;

    #[Optional]
    public ?string $idempotencyKey;

    #[Optional]
    public ?string $xProfileID;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param BillingContactInfo|BillingContactInfoShape|null $billingContact
     * @param BrandsBrandData|BrandsBrandDataShape|null $brand
     * @param PaymentDetails|PaymentDetailsShape|null $paymentDetails
     */
    public static function with(
        ?bool $allowContactSharing = null,
        ?bool $allowNumberChangeDuringOnboarding = null,
        ?bool $allowTemplateSharing = null,
        BillingContactInfo|array|null $billingContact = null,
        ?string $billingModel = null,
        BrandsBrandData|array|null $brand = null,
        ?string $description = null,
        ?string $icon = null,
        ?bool $inheritContacts = null,
        ?bool $inheritTcrBrand = null,
        ?bool $inheritTcrCampaign = null,
        ?bool $inheritTemplates = null,
        ?string $name = null,
        PaymentDetails|array|null $paymentDetails = null,
        ?bool $sandbox = null,
        ?string $sendingPhoneNumber = null,
        ?string $sendingPhoneNumberProfileID = null,
        ?string $sendingWhatsappNumberProfileID = null,
        ?string $shortName = null,
        ?string $whatsappPhoneNumber = null,
        ?string $idempotencyKey = null,
        ?string $xProfileID = null,
    ): self {
        $self = new self;

        null !== $allowContactSharing && $self['allowContactSharing'] = $allowContactSharing;
        null !== $allowNumberChangeDuringOnboarding && $self['allowNumberChangeDuringOnboarding'] = $allowNumberChangeDuringOnboarding;
        null !== $allowTemplateSharing && $self['allowTemplateSharing'] = $allowTemplateSharing;
        null !== $billingContact && $self['billingContact'] = $billingContact;
        null !== $billingModel && $self['billingModel'] = $billingModel;
        null !== $brand && $self['brand'] = $brand;
        null !== $description && $self['description'] = $description;
        null !== $icon && $self['icon'] = $icon;
        null !== $inheritContacts && $self['inheritContacts'] = $inheritContacts;
        null !== $inheritTcrBrand && $self['inheritTcrBrand'] = $inheritTcrBrand;
        null !== $inheritTcrCampaign && $self['inheritTcrCampaign'] = $inheritTcrCampaign;
        null !== $inheritTemplates && $self['inheritTemplates'] = $inheritTemplates;
        null !== $name && $self['name'] = $name;
        null !== $paymentDetails && $self['paymentDetails'] = $paymentDetails;
        null !== $sandbox && $self['sandbox'] = $sandbox;
        null !== $sendingPhoneNumber && $self['sendingPhoneNumber'] = $sendingPhoneNumber;
        null !== $sendingPhoneNumberProfileID && $self['sendingPhoneNumberProfileID'] = $sendingPhoneNumberProfileID;
        null !== $sendingWhatsappNumberProfileID && $self['sendingWhatsappNumberProfileID'] = $sendingWhatsappNumberProfileID;
        null !== $shortName && $self['shortName'] = $shortName;
        null !== $whatsappPhoneNumber && $self['whatsappPhoneNumber'] = $whatsappPhoneNumber;
        null !== $idempotencyKey && $self['idempotencyKey'] = $idempotencyKey;
        null !== $xProfileID && $self['xProfileID'] = $xProfileID;

        return $self;
    }

    /**
     * Deprecated. Accepted and ignored. Contact and template sharing between sender profiles is gone
     * — a profile sees only what it owns, and the organization still sees all of its profiles' contacts and
     * templates through read-time widening. The four columns behind these flags were dropped by
     * M260720120000.
     *
     * Retired the same way as SendingPhoneNumberProfileId, and for the same reason: the
     * properties stay bound so an SDK that assigns them keeps compiling, and a 400 would break a
     * working integration over a capability that is gone regardless. Every profile reports all four as
     * false, so a caller that checks its own write can see it did not take.
     */
    public function withAllowContactSharing(?bool $allowContactSharing): self
    {
        $self = clone $this;
        $self['allowContactSharing'] = $allowContactSharing;

        return $self;
    }

    /**
     * Whether number changes are allowed during onboarding (optional).
     */
    public function withAllowNumberChangeDuringOnboarding(
        ?bool $allowNumberChangeDuringOnboarding
    ): self {
        $self = clone $this;
        $self['allowNumberChangeDuringOnboarding'] = $allowNumberChangeDuringOnboarding;

        return $self;
    }

    public function withAllowTemplateSharing(?bool $allowTemplateSharing): self
    {
        $self = clone $this;
        $self['allowTemplateSharing'] = $allowTemplateSharing;

        return $self;
    }

    /**
     * Legacy contact validated on explicit profile billing selections at creation and on
     * switches to profile billing. Supplying a contact does not update invoice delivery.
     *
     * @param BillingContactInfo|BillingContactInfoShape|null $billingContact
     */
    public function withBillingContact(
        BillingContactInfo|array|null $billingContact
    ): self {
        $self = clone $this;
        $self['billingContact'] = $billingContact;

        return $self;
    }

    /**
     * Billing model: profile, organization, or profile_and_organization (optional).
     * Switching to either profile billing model requires billing_contact.
     * - "organization": the organization's billing details are used; no profile-level billing info needed.
     * - "profile": the profile is billed independently.
     * - "profile_and_organization": the profile is billed first with the organization as fallback.
     */
    public function withBillingModel(?string $billingModel): self
    {
        $self = clone $this;
        $self['billingModel'] = $billingModel;

        return $self;
    }

    /**
     * Brand and KYC data grouped into contact, business, and compliance sections.
     *
     * @param BrandsBrandData|BrandsBrandDataShape|null $brand
     */
    public function withBrand(BrandsBrandData|array|null $brand): self
    {
        $self = clone $this;
        $self['brand'] = $brand;

        return $self;
    }

    /**
     * Profile description (optional).
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * HTTP or HTTPS icon URL. On PATCH, an empty string clears it.
     */
    public function withIcon(?string $icon): self
    {
        $self = clone $this;
        $self['icon'] = $icon;

        return $self;
    }

    public function withInheritContacts(?bool $inheritContacts): self
    {
        $self = clone $this;
        $self['inheritContacts'] = $inheritContacts;

        return $self;
    }

    /**
     * Whether this profile inherits TCR brand from organization (optional).
     */
    public function withInheritTcrBrand(?bool $inheritTcrBrand): self
    {
        $self = clone $this;
        $self['inheritTcrBrand'] = $inheritTcrBrand;

        return $self;
    }

    /**
     * Whether this profile inherits TCR campaign from organization (optional).
     */
    public function withInheritTcrCampaign(?bool $inheritTcrCampaign): self
    {
        $self = clone $this;
        $self['inheritTcrCampaign'] = $inheritTcrCampaign;

        return $self;
    }

    public function withInheritTemplates(?bool $inheritTemplates): self
    {
        $self = clone $this;
        $self['inheritTemplates'] = $inheritTemplates;

        return $self;
    }

    /**
     * Profile name (optional).
     */
    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Deprecated. Omit this field. No card is registered or forwarded to a payment processor.
     *
     * @param PaymentDetails|PaymentDetailsShape|null $paymentDetails
     */
    public function withPaymentDetails(
        PaymentDetails|array|null $paymentDetails
    ): self {
        $self = clone $this;
        $self['paymentDetails'] = $paymentDetails;

        return $self;
    }

    /**
     * Set to true to simulate this change. Validation can read live data. Rate limits and replay handling still apply.
     */
    public function withSandbox(bool $sandbox): self
    {
        $self = clone $this;
        $self['sandbox'] = $sandbox;

        return $self;
    }

    /**
     * Direct phone number for SMS sending (optional). Replace a US sender with another US number.
     * With no US sender, a first non-US assignment appears in GET /v3/channels/sms
     * and leaves the profile's US sending_phone_number null.
     * An empty string alongside another supported edit releases the current US sender.
     * Empty input alone returns 400. Omission, null and whitespace leave the number unchanged.
     */
    public function withSendingPhoneNumber(?string $sendingPhoneNumber): self
    {
        $self = clone $this;
        $self['sendingPhoneNumber'] = $sendingPhoneNumber;

        return $self;
    }

    /**
     * Deprecated. Accepted and ignored. Sender borrowing is gone: a profile cannot send from another
     * profile's SMS number. This field reads back as null. A request with only retired fields returns 400.
     *
     * Give the profile a sender of its own instead: POST /v3/channels/sms with the
     * x-profile-id header naming it.
     */
    public function withSendingPhoneNumberProfileID(
        ?string $sendingPhoneNumberProfileID
    ): self {
        $self = clone $this;
        $self['sendingPhoneNumberProfileID'] = $sendingPhoneNumberProfileID;

        return $self;
    }

    public function withSendingWhatsappNumberProfileID(
        ?string $sendingWhatsappNumberProfileID
    ): self {
        $self = clone $this;
        $self['sendingWhatsappNumberProfileID'] = $sendingWhatsappNumberProfileID;

        return $self;
    }

    /**
     * Set to an empty string to clear. Omit or send null to leave unchanged. A new name must be
     * 3–11 ASCII letters, digits and spaces, including at least one letter. Whitespace alone is ignored.
     */
    public function withShortName(?string $shortName): self
    {
        $self = clone $this;
        $self['shortName'] = $shortName;

        return $self;
    }

    /**
     * Direct phone number for WhatsApp sending (optional). An empty string clears it.
     * The profile changes after the inventory transfer succeeds. A replacement needs
     * its own Meta registration before it can send.
     */
    public function withWhatsappPhoneNumber(?string $whatsappPhoneNumber): self
    {
        $self = clone $this;
        $self['whatsappPhoneNumber'] = $whatsappPhoneNumber;

        return $self;
    }

    public function withIdempotencyKey(string $idempotencyKey): self
    {
        $self = clone $this;
        $self['idempotencyKey'] = $idempotencyKey;

        return $self;
    }

    public function withXProfileID(string $xProfileID): self
    {
        $self = clone $this;
        $self['xProfileID'] = $xProfileID;

        return $self;
    }
}
