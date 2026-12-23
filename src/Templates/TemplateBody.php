<?php

declare(strict_types=1);

namespace SentDm\Templates;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Templates\TemplateBody\MultiChannel;
use SentDm\Templates\TemplateBody\Rcs;
use SentDm\Templates\TemplateBody\SMS;
use SentDm\Templates\TemplateBody\Whatsapp;

/**
 * Body section of a message template.
 *
 * A body picks one of two authoring strategies, and mixing them is refused
 * (TemplateDefinitionValidator.HaveValidChannelConfiguration):
 * a shared multiChannel body on its own, or
 * an explicit sms + whatsapp pair, both present.
 *
 * multiChannel together with sms or whatsapp is rejected, and so is
 * sms or whatsapp on its own — every template is expected to be deliverable on every
 * channel. rcs is the one true override: it may accompany either strategy to vary the copy,
 * but cannot stand alone.
 *
 * @phpstan-import-type TemplateMmsBodyContentShape from \SentDm\Templates\TemplateMmsBodyContent
 * @phpstan-import-type MultiChannelShape from \SentDm\Templates\TemplateBody\MultiChannel
 * @phpstan-import-type RcsShape from \SentDm\Templates\TemplateBody\Rcs
 * @phpstan-import-type SMSShape from \SentDm\Templates\TemplateBody\SMS
 * @phpstan-import-type WhatsappShape from \SentDm\Templates\TemplateBody\Whatsapp
 *
 * @phpstan-type TemplateBodyShape = array{
 *   mms?: null|TemplateMmsBodyContent|TemplateMmsBodyContentShape,
 *   multiChannel?: null|MultiChannel|MultiChannelShape,
 *   rcs?: null|Rcs|RcsShape,
 *   sms?: null|SMS|SMSShape,
 *   whatsapp?: null|Whatsapp|WhatsappShape,
 * }
 */
final class TemplateBody implements BaseModel
{
    /** @use SdkModel<TemplateBodyShape> */
    use SdkModel;

    /**
     * MMS-specific content — subject, text and attachments.
     *
     * Like Rcs, an override that cannot stand on its own: a template still needs a
     * MultiChannel body or the Sms + Whatsapp pair to be
     * deliverable at all. Without this slot MMS renders the shared or SMS body, so it is only needed for
     * MMS-specific copy, a subject or attachments. When present it replaces that body on MMS rather than
     * adding to it.
     */
    #[Optional(nullable: true)]
    public ?TemplateMmsBodyContent $mms;

    /**
     * The shared body, used for every channel. One half of the choice described above.
     */
    #[Optional(nullable: true)]
    public ?MultiChannel $multiChannel;

    /**
     * RCS-specific copy that overrides the chosen strategy for RCS only. The one true override:
     * optional on top of either strategy, but it cannot be the only body present. Its length cap is
     * the higher one described on Template.
     */
    #[Optional(nullable: true)]
    public ?Rcs $rcs;

    /**
     * The SMS body. It does not override multiChannel, it replaces it.
     */
    #[Optional(nullable: true)]
    public ?SMS $sms;

    /**
     * The WhatsApp body. It does not override multiChannel, it replaces it.
     */
    #[Optional(nullable: true)]
    public ?Whatsapp $whatsapp;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param TemplateMmsBodyContent|TemplateMmsBodyContentShape|null $mms
     * @param MultiChannel|MultiChannelShape|null $multiChannel
     * @param Rcs|RcsShape|null $rcs
     * @param SMS|SMSShape|null $sms
     * @param Whatsapp|WhatsappShape|null $whatsapp
     */
    public static function with(
        TemplateMmsBodyContent|array|null $mms = null,
        MultiChannel|array|null $multiChannel = null,
        Rcs|array|null $rcs = null,
        SMS|array|null $sms = null,
        Whatsapp|array|null $whatsapp = null,
    ): self {
        $self = new self;

        null !== $mms && $self['mms'] = $mms;
        null !== $multiChannel && $self['multiChannel'] = $multiChannel;
        null !== $rcs && $self['rcs'] = $rcs;
        null !== $sms && $self['sms'] = $sms;
        null !== $whatsapp && $self['whatsapp'] = $whatsapp;

        return $self;
    }

    /**
     * MMS-specific content — subject, text and attachments.
     *
     * Like Rcs, an override that cannot stand on its own: a template still needs a
     * MultiChannel body or the Sms + Whatsapp pair to be
     * deliverable at all. Without this slot MMS renders the shared or SMS body, so it is only needed for
     * MMS-specific copy, a subject or attachments. When present it replaces that body on MMS rather than
     * adding to it.
     *
     * @param TemplateMmsBodyContent|TemplateMmsBodyContentShape|null $mms
     */
    public function withMms(TemplateMmsBodyContent|array|null $mms): self
    {
        $self = clone $this;
        $self['mms'] = $mms;

        return $self;
    }

    /**
     * The shared body, used for every channel. One half of the choice described above.
     *
     * @param MultiChannel|MultiChannelShape|null $multiChannel
     */
    public function withMultiChannel(
        MultiChannel|array|null $multiChannel
    ): self {
        $self = clone $this;
        $self['multiChannel'] = $multiChannel;

        return $self;
    }

    /**
     * RCS-specific copy that overrides the chosen strategy for RCS only. The one true override:
     * optional on top of either strategy, but it cannot be the only body present. Its length cap is
     * the higher one described on Template.
     *
     * @param Rcs|RcsShape|null $rcs
     */
    public function withRcs(Rcs|array|null $rcs): self
    {
        $self = clone $this;
        $self['rcs'] = $rcs;

        return $self;
    }

    /**
     * The SMS body. It does not override multiChannel, it replaces it.
     *
     * @param SMS|SMSShape|null $sms
     */
    public function withSMS(SMS|array|null $sms): self
    {
        $self = clone $this;
        $self['sms'] = $sms;

        return $self;
    }

    /**
     * The WhatsApp body. It does not override multiChannel, it replaces it.
     *
     * @param Whatsapp|WhatsappShape|null $whatsapp
     */
    public function withWhatsapp(Whatsapp|array|null $whatsapp): self
    {
        $self = clone $this;
        $self['whatsapp'] = $whatsapp;

        return $self;
    }
}
