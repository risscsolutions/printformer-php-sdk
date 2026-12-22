<?php
/**
 * Luca Perna - Webdeveloper
 * Team Dementia
 * luc@rissc.com
 *
 * Date: 27.03.22
 */

namespace Rissc\Printformer;

use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\UriFactoryInterface;
use Rissc\Printformer\Acl\Handler;
use Rissc\Printformer\Builder\ConcreteFactory as ConcreteBuilderFactory;
use Rissc\Printformer\Builder\Factory as BuilderFactory;
use Rissc\Printformer\Client\Factory as ClientFactory;
use Rissc\Printformer\Client\ConcreteFactory as ConcreteClientFactory;
use Rissc\Printformer\Url\GeneratorFactory;
use Rissc\Printformer\Url\TokenBuilder;
use JetBrains\PhpStorm\Pure;

final class Printformer implements IPrintformer
{
    /**
     * @param array{base_uri: string, identifier: string, api_key: string} $config
     * @param ClientInterface|null $httpClient a PSR-18 HTTP client implementation, falls back to guzzlehttp/guzzle if omitted
     * @param RequestFactoryInterface|null $requestFactory a PSR-17 request factory, falls back to guzzlehttp/guzzle if omitted
     * @param StreamFactoryInterface|null $streamFactory a PSR-17 stream factory, falls back to guzzlehttp/guzzle if omitted
     * @param UriFactoryInterface|null $uriFactory a PSR-17 URI factory, falls back to guzzlehttp/guzzle if omitted
     */
    public function __construct(
        private array $config,
        private readonly ?ClientInterface $httpClient = null,
        private readonly ?RequestFactoryInterface $requestFactory = null,
        private readonly ?StreamFactoryInterface $streamFactory = null,
        private readonly ?UriFactoryInterface $uriFactory = null
    )
    {
    }

    #[Pure]
    public function tokenBuilder(): TokenBuilder
    {
        return new TokenBuilder($this->config);
    }

    #[Pure]
    public function urlGenerator(): GeneratorFactory
    {
        return new GeneratorFactory($this->config);
    }

    public function clientFactory(): ClientFactory
    {
        return new ConcreteClientFactory(
            $this->config,
            $this->httpClient,
            $this->requestFactory,
            $this->streamFactory,
            $this->uriFactory
        );
    }

    #[Pure]
    public function acl(): Handler
    {
        return new Handler();
    }

    #[Pure]
    public function builderFactory(): BuilderFactory
    {
        return new ConcreteBuilderFactory($this);
    }

    public function validateConfiguration(): bool
    {
        return $this->clientFactory()->tenant()->show()->identifier === $this->config->get('identifier');
    }
}
