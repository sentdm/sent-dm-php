<?php

declare(strict_types=1);

namespace SentDm\Templates\Template\Pending\ChannelDefinition\StlMessage\Auth;

use SentDm\Core\Attributes\Required;
use SentDm\Core\Concerns\SdkModel;
use SentDm\Core\Contracts\BaseModel;

/**
 * @phpstan-type AppShape = array{packageName: string, signatureHash: string}
 */
final class App implements BaseModel
{
    /** @use SdkModel<AppShape> */
    use SdkModel;

    /**
     * Aliases: Package name. Group: Payments and authentication. Usage: Map it to the Android package name of the app that fills in the code. Name the app; never remove it.
     */
    #[Required]
    public string $packageName;

    /**
     * Aliases: App signature hash. Group: Payments and authentication. Usage: Map it to the app's 11-character signing-key hash, the one Android's SMS Retriever uses. Prove the app is the one named; never remove it.
     */
    #[Required]
    public string $signatureHash;

    /**
     * `new App()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * App::with(packageName: ..., signatureHash: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new App)->withPackageName(...)->withSignatureHash(...)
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
     */
    public static function with(
        string $packageName,
        string $signatureHash
    ): self {
        $self = new self;

        $self['packageName'] = $packageName;
        $self['signatureHash'] = $signatureHash;

        return $self;
    }

    /**
     * Aliases: Package name. Group: Payments and authentication. Usage: Map it to the Android package name of the app that fills in the code. Name the app; never remove it.
     */
    public function withPackageName(string $packageName): self
    {
        $self = clone $this;
        $self['packageName'] = $packageName;

        return $self;
    }

    /**
     * Aliases: App signature hash. Group: Payments and authentication. Usage: Map it to the app's 11-character signing-key hash, the one Android's SMS Retriever uses. Prove the app is the one named; never remove it.
     */
    public function withSignatureHash(string $signatureHash): self
    {
        $self = clone $this;
        $self['signatureHash'] = $signatureHash;

        return $self;
    }
}
