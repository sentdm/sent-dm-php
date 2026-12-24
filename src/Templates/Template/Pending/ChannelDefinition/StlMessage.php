<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition;

use SentDm\Core\Attributes\Optional;
use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Auth;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Button;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Card;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Contact;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Format;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Link;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\List_;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Location;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Media1 as Media;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Offer;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\StlVersion;
use SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Template;

/**
 * One message written in STL. Shared properties work on every channel that has the feature; x_<channel> blocks hold features only one channel has. Channel limits live in the descriptions, not in the shared properties, because they differ per channel. Extension blocks do encode their channel's limits.
 *
 * @phpstan-import-type AuthShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Auth
 * @phpstan-import-type ButtonShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Button
 * @phpstan-import-type CardShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Card
 * @phpstan-import-type CarouselShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Carousel
 * @phpstan-import-type ContactShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Contact
 * @phpstan-import-type LinkShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Link
 * @phpstan-import-type ListShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\List_
 * @phpstan-import-type LocationShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Location
 * @phpstan-import-type Media1Shape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Media1
 * @phpstan-import-type OfferShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Offer
 * @phpstan-import-type TemplateShape from \SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Template
 *
 * @phpstan-type StlMessageShape = array{
 *   body: string,
 *   stlVersion: StlVersion|value-of<StlVersion>,
 *   auth?: null|Auth|AuthShape,
 *   buttons?: list<Button|ButtonShape>|null,
 *   card?: null|Card|CardShape,
 *   carousel?: null|Carousel|CarouselShape,
 *   contact?: null|Contact|ContactShape,
 *   footer?: string|null,
 *   format?: null|Format|value-of<Format>,
 *   header?: string|null,
 *   link?: null|Link|LinkShape,
 *   list?: null|List_|ListShape,
 *   location?: null|Location|LocationShape,
 *   media?: list<Media|Media1Shape>|null,
 *   offer?: null|Offer|OfferShape,
 *   subject?: string|null,
 *   template?: null|Template|TemplateShape,
 * }
 */
final class StlMessage implements BaseModel
{
    /** @use SdkModel<StlMessageShape> */
    use SdkModel;

    /**
     * Aliases: Body, SMS body, Text, Caption, Content, Description, Prompt, Paragraph. Group: Text and length limits. Usage: Map it to the channel's main text field (body, text, caption, card description or list prompt). Show the main message text; every channel supports it, so never remove it.
     */
    #[Required]
    public string $body;

    /**
     * Aliases: none. Group: none (document). Usage: Read it first to choose the parsing rules for the rest of the message. Never remove it.
     *
     * @var value-of<StlVersion> $stlVersion
     */
    #[Required(enum: StlVersion::class)]
    public string $stlVersion;

    /**
     * Aliases: Authentication template. Group: Payments and authentication. Usage: Map it to the WhatsApp authentication template or an RCS one-time code read by the SMS Retriever API. Give the recipient a one-time code; where a channel has no code feature, a good candidate to fall back to a code in the body.
     */
    #[Optional]
    public ?Auth $auth;

    /**
     * Aliases: Buttons, Suggestions, Suggested actions, Keyboards, CTA. Group: Buttons and suggested replies. Usage: Map each item to the channel's buttons, suggestions, keyboard or quick replies. Let the recipient reply or act in one tap; past a channel's limit, drop the last items first. Where a channel lacks a type, put its link, number or code in the body, or drop it.
     *
     * @var list<Button>|null $buttons
     */
    #[Optional(list: Button::class)]
    public ?array $buttons;

    #[Optional]
    public ?Card $card;

    /**
     * Aliases: Carousel, Media card carousel, Rich media, Slideshow. Group: Carousel. Usage: Map it to the WhatsApp media card carousel, the RCS carousel, the Viber carousel or a Telegram media group or slideshow. Show several cards to swipe through; where a channel has no carousel, a good candidate to cut to its first card or to turn into a list.
     */
    #[Optional]
    public ?Carousel $carousel;

    #[Optional]
    public ?Contact $contact;

    /**
     * Aliases: Footer. Group: Footer. Usage: Map it to the WhatsApp footer. Show a short static note under the body; a good candidate for removal, or for folding into the body, elsewhere.
     */
    #[Optional]
    public ?string $footer;

    /**
     * Aliases: Formatting; Markdown (markdown). Group: Text formatting. Usage: Read it to turn STL marks in the text into the channel's markup. Where a channel has no formatting, strip the marks and keep the words; a good candidate to simplify to plain.
     *
     * @var value-of<Format>|null $format
     */
    #[Optional(enum: Format::class)]
    public ?string $format;

    /**
     * Aliases: Header, Bubble title. Group: Header. Usage: Map it to the WhatsApp text header, the RCS card title, or the Apple bubble title (on a text message, its bold subject). Show a short title above the body; a good candidate to fold into the first line of the body where a channel has no header.
     */
    #[Optional]
    public ?string $header;

    /**
     * Aliases: Link preview, Rich link, URL message. Group: Other message types. Usage: Map it to an RCS link preview, an Apple rich link or a Viber URL message. Show a web page as a tappable preview; elsewhere a good candidate to simplify into the URL in the body.
     */
    #[Optional]
    public ?Link $link;

    /**
     * Aliases: List message, List picker. Group: Lists and pickers. Usage: Map it to the Viber list message or the Apple list picker; the body is the list's prompt. Let the recipient pick from a menu; elsewhere a good candidate to simplify into reply buttons or numbered lines in the body.
     */
    #[Optional]
    public ?List_ $list;

    #[Optional]
    public ?Location $location;

    /**
     * Aliases: Media, Attachments, Header media, Media group. Group: Media attachments. Usage: Map each item to the channel's media field (header media, attachment, picture, file, or a Telegram media group). Show files with the message; where a channel takes fewer items, send the rest as messages of their own or drop them.
     *
     * @var list<Media>|null $media
     */
    #[Optional(list: Media::class)]
    public ?array $media;

    /**
     * Aliases: Limited-time offer. Group: Commerce and offers. Usage: Map it to the WhatsApp limited-time offer's expiry date and countdown timer; elsewhere write the expiry as a date in the body. Show how long an offer lasts; elsewhere a good candidate to simplify into a date in the body.
     */
    #[Optional]
    public ?Offer $offer;

    /**
     * Aliases: Subject, MMS subject. Group: Header. Usage: Map it to the MMS subject line. Show a short line above the message where the channel has a subject; channels without one ignore it, so never fold it into the body.
     */
    #[Optional]
    public ?string $subject;

    /**
     * Aliases: Message template, Templates. Group: Approved templates and free-form messages. Usage: Map it to the channel's template object where one exists (WhatsApp; Viber in Russia, Ukraine and Belarus) to submit for approval; free-form channels read only its variables. Leave it out for a free-form message.
     */
    #[Optional]
    public ?Template $template;

    /**
     * `new StlMessage()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * StlMessage::with(body: ..., stlVersion: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new StlMessage)->withBody(...)->withStlVersion(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param StlVersion|value-of<StlVersion> $stlVersion
     * @param Auth|AuthShape|null $auth
     * @param list<Button|ButtonShape>|null $buttons
     * @param Card|CardShape|null $card
     * @param Carousel|CarouselShape|null $carousel
     * @param Contact|ContactShape|null $contact
     * @param Format|value-of<Format>|null $format
     * @param Link|LinkShape|null $link
     * @param List_|ListShape|null $list
     * @param Location|LocationShape|null $location
     * @param list<Media|Media1Shape>|null $media
     * @param Offer|OfferShape|null $offer
     * @param Template|TemplateShape|null $template
     */
    public static function with(
        string $body,
        StlVersion|string $stlVersion,
        Auth|array|null $auth = null,
        ?array $buttons = null,
        Card|array|null $card = null,
        Carousel|array|null $carousel = null,
        Contact|array|null $contact = null,
        ?string $footer = null,
        Format|string|null $format = null,
        ?string $header = null,
        Link|array|null $link = null,
        List_|array|null $list = null,
        Location|array|null $location = null,
        ?array $media = null,
        Offer|array|null $offer = null,
        ?string $subject = null,
        Template|array|null $template = null,
    ): self {
        $self = new self;

        $self['body'] = $body;
        $self['stlVersion'] = $stlVersion;

        null !== $auth && $self['auth'] = $auth;
        null !== $buttons && $self['buttons'] = $buttons;
        null !== $card && $self['card'] = $card;
        null !== $carousel && $self['carousel'] = $carousel;
        null !== $contact && $self['contact'] = $contact;
        null !== $footer && $self['footer'] = $footer;
        null !== $format && $self['format'] = $format;
        null !== $header && $self['header'] = $header;
        null !== $link && $self['link'] = $link;
        null !== $list && $self['list'] = $list;
        null !== $location && $self['location'] = $location;
        null !== $media && $self['media'] = $media;
        null !== $offer && $self['offer'] = $offer;
        null !== $subject && $self['subject'] = $subject;
        null !== $template && $self['template'] = $template;

        return $self;
    }

    /**
     * Aliases: Body, SMS body, Text, Caption, Content, Description, Prompt, Paragraph. Group: Text and length limits. Usage: Map it to the channel's main text field (body, text, caption, card description or list prompt). Show the main message text; every channel supports it, so never remove it.
     */
    public function withBody(string $body): self
    {
        $self = clone $this;
        $self['body'] = $body;

        return $self;
    }

    /**
     * Aliases: none. Group: none (document). Usage: Read it first to choose the parsing rules for the rest of the message. Never remove it.
     *
     * @param StlVersion|value-of<StlVersion> $stlVersion
     */
    public function withStlVersion(StlVersion|string $stlVersion): self
    {
        $self = clone $this;
        $self['stlVersion'] = $stlVersion;

        return $self;
    }

    /**
     * Aliases: Authentication template. Group: Payments and authentication. Usage: Map it to the WhatsApp authentication template or an RCS one-time code read by the SMS Retriever API. Give the recipient a one-time code; where a channel has no code feature, a good candidate to fall back to a code in the body.
     *
     * @param Auth|AuthShape $auth
     */
    public function withAuth(Auth|array $auth): self
    {
        $self = clone $this;
        $self['auth'] = $auth;

        return $self;
    }

    /**
     * Aliases: Buttons, Suggestions, Suggested actions, Keyboards, CTA. Group: Buttons and suggested replies. Usage: Map each item to the channel's buttons, suggestions, keyboard or quick replies. Let the recipient reply or act in one tap; past a channel's limit, drop the last items first. Where a channel lacks a type, put its link, number or code in the body, or drop it.
     *
     * @param list<Button|ButtonShape> $buttons
     */
    public function withButtons(array $buttons): self
    {
        $self = clone $this;
        $self['buttons'] = $buttons;

        return $self;
    }

    /**
     * @param Card|CardShape $card
     */
    public function withCard(Card|array $card): self
    {
        $self = clone $this;
        $self['card'] = $card;

        return $self;
    }

    /**
     * Aliases: Carousel, Media card carousel, Rich media, Slideshow. Group: Carousel. Usage: Map it to the WhatsApp media card carousel, the RCS carousel, the Viber carousel or a Telegram media group or slideshow. Show several cards to swipe through; where a channel has no carousel, a good candidate to cut to its first card or to turn into a list.
     *
     * @param Carousel|CarouselShape $carousel
     */
    public function withCarousel(Carousel|array $carousel): self
    {
        $self = clone $this;
        $self['carousel'] = $carousel;

        return $self;
    }

    /**
     * @param Contact|ContactShape $contact
     */
    public function withContact(Contact|array $contact): self
    {
        $self = clone $this;
        $self['contact'] = $contact;

        return $self;
    }

    /**
     * Aliases: Footer. Group: Footer. Usage: Map it to the WhatsApp footer. Show a short static note under the body; a good candidate for removal, or for folding into the body, elsewhere.
     */
    public function withFooter(string $footer): self
    {
        $self = clone $this;
        $self['footer'] = $footer;

        return $self;
    }

    /**
     * Aliases: Formatting; Markdown (markdown). Group: Text formatting. Usage: Read it to turn STL marks in the text into the channel's markup. Where a channel has no formatting, strip the marks and keep the words; a good candidate to simplify to plain.
     *
     * @param Format|value-of<Format> $format
     */
    public function withFormat(Format|string $format): self
    {
        $self = clone $this;
        $self['format'] = $format;

        return $self;
    }

    /**
     * Aliases: Header, Bubble title. Group: Header. Usage: Map it to the WhatsApp text header, the RCS card title, or the Apple bubble title (on a text message, its bold subject). Show a short title above the body; a good candidate to fold into the first line of the body where a channel has no header.
     */
    public function withHeader(string $header): self
    {
        $self = clone $this;
        $self['header'] = $header;

        return $self;
    }

    /**
     * Aliases: Link preview, Rich link, URL message. Group: Other message types. Usage: Map it to an RCS link preview, an Apple rich link or a Viber URL message. Show a web page as a tappable preview; elsewhere a good candidate to simplify into the URL in the body.
     *
     * @param Link|LinkShape $link
     */
    public function withLink(Link|array $link): self
    {
        $self = clone $this;
        $self['link'] = $link;

        return $self;
    }

    /**
     * Aliases: List message, List picker. Group: Lists and pickers. Usage: Map it to the Viber list message or the Apple list picker; the body is the list's prompt. Let the recipient pick from a menu; elsewhere a good candidate to simplify into reply buttons or numbered lines in the body.
     *
     * @param List_|ListShape $list
     */
    public function withList(List_|array $list): self
    {
        $self = clone $this;
        $self['list'] = $list;

        return $self;
    }

    /**
     * @param Location|LocationShape $location
     */
    public function withLocation(Location|array $location): self
    {
        $self = clone $this;
        $self['location'] = $location;

        return $self;
    }

    /**
     * Aliases: Media, Attachments, Header media, Media group. Group: Media attachments. Usage: Map each item to the channel's media field (header media, attachment, picture, file, or a Telegram media group). Show files with the message; where a channel takes fewer items, send the rest as messages of their own or drop them.
     *
     * @param list<Media|Media1Shape> $media
     */
    public function withMedia(array $media): self
    {
        $self = clone $this;
        $self['media'] = $media;

        return $self;
    }

    /**
     * Aliases: Limited-time offer. Group: Commerce and offers. Usage: Map it to the WhatsApp limited-time offer's expiry date and countdown timer; elsewhere write the expiry as a date in the body. Show how long an offer lasts; elsewhere a good candidate to simplify into a date in the body.
     *
     * @param Offer|OfferShape $offer
     */
    public function withOffer(Offer|array $offer): self
    {
        $self = clone $this;
        $self['offer'] = $offer;

        return $self;
    }

    /**
     * Aliases: Subject, MMS subject. Group: Header. Usage: Map it to the MMS subject line. Show a short line above the message where the channel has a subject; channels without one ignore it, so never fold it into the body.
     */
    public function withSubject(string $subject): self
    {
        $self = clone $this;
        $self['subject'] = $subject;

        return $self;
    }

    /**
     * Aliases: Message template, Templates. Group: Approved templates and free-form messages. Usage: Map it to the channel's template object where one exists (WhatsApp; Viber in Russia, Ukraine and Belarus) to submit for approval; free-form channels read only its variables. Leave it out for a free-form message.
     *
     * @param Template|TemplateShape $template
     */
    public function withTemplate(Template|array $template): self
    {
        $self = clone $this;
        $self['template'] = $template;

        return $self;
    }
}
