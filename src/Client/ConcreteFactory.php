<?php
/**
 * Luca Perna - Webdeveloper
 * Team Dementia
 * luc@rissc.com
 *
 * Date: 26.03.22
 */

namespace Rissc\Printformer\Client;

use GuzzleHttp\Client as GuzzleHTTPClient;
use GuzzleHttp\Psr7\HttpFactory;
use Rissc\Printformer\Client\Declaration\Client as DeclarationClient;
use Rissc\Printformer\Client\Declaration\DeclarationClient as DeclarationClientContract;
use Rissc\Printformer\Client\Declaration\Ingredient\Client as IngredientClient;
use Rissc\Printformer\Client\Declaration\Ingredient\IngredientClient as IngredientClientContract;
use Rissc\Printformer\Client\Declaration\Ingredient\Proxy as IngredientProxy;
use Rissc\Printformer\Client\Declaration\Proxy as DeclarationProxy;
use Rissc\Printformer\Client\Derivative\Client as DerivativeClient;
use Rissc\Printformer\Client\Derivative\DerivativeClient as DerivativeClientContract;
use Rissc\Printformer\Client\Derivative\Proxy as DerivativeProxy;
use Rissc\Printformer\Client\Draft\Client as DraftClient;
use Rissc\Printformer\Client\Draft\Draft;
use Rissc\Printformer\Client\Draft\DraftClient as DraftClientContract;
use Rissc\Printformer\Client\Draft\Proxy as DraftProxy;
use Rissc\Printformer\Client\Feed\Client as FeedClient;
use Rissc\Printformer\Client\Feed\FeedClient as FeedClientContract;
use Rissc\Printformer\Client\Feed\Proxy as FeedProxy;
use Rissc\Printformer\Client\File\Client as FileClient;
use Rissc\Printformer\Client\File\FileClient as FileClientContract;
use Rissc\Printformer\Client\File\Proxy as FileProxy;
use Rissc\Printformer\Client\MasterTemplate\Client as MasterClient;
use Rissc\Printformer\Client\MasterTemplate\MasterTemplateClient as MasterClientContract;
use Rissc\Printformer\Client\MasterTemplate\Proxy as MasterProxy;
use Rissc\Printformer\Client\Processing\Client as ProcessingClient;
use Rissc\Printformer\Client\Processing\ProcessingClient as ProcessingClientContract;
use Rissc\Printformer\Client\Processing\Proxy as ProcessingProxy;
use Rissc\Printformer\Client\Review\Client as ReviewClient;
use Rissc\Printformer\Client\Review\Proxy as ReviewProxy;
use Rissc\Printformer\Client\Review\ReviewClient as ReviewClientContract;
use Rissc\Printformer\Client\Tenant\Client as TenantClient;
use Rissc\Printformer\Client\Tenant\Proxy as TenantProxy;
use Rissc\Printformer\Client\Tenant\TenantClient as TenantClientContract;
use Rissc\Printformer\Client\Theme\Client as ThemeClient;
use Rissc\Printformer\Client\Theme\Proxy as ThemeProxy;
use Rissc\Printformer\Client\Theme\ThemeClient as ThemeClientContract;
use Rissc\Printformer\Client\User\Client as UserClient;
use Rissc\Printformer\Client\User\Proxy as UserProxy;
use Rissc\Printformer\Client\User\UserClient as UserClientContract;
use Rissc\Printformer\Client\UserGroup\Client as UserGroupClient;
use Rissc\Printformer\Client\UserGroup\Proxy as UserGroupProxy;
use Rissc\Printformer\Client\UserGroup\UserGroupClient as UserGroupClientContract;
use Rissc\Printformer\Client\Util\UtilClient as UtilClientContract;
use Rissc\Printformer\Client\Util\Proxy as UtilProxy;
use Rissc\Printformer\Client\Util\Client as UtilClient;
use Rissc\Printformer\Client\VariableData\Client as VariableDataClient;
use Rissc\Printformer\Client\VariableData\Proxy as VariableDataProxy;
use Rissc\Printformer\Client\VariableData\VariableDataClient as VariableDataClientContract;
use Rissc\Printformer\Client\Variant\VariantClient as VariantClientContract;
use Rissc\Printformer\Client\Variant\Client as VariantClient;
use Rissc\Printformer\Client\Variant\Proxy as VariantProxy;
use Rissc\Printformer\Client\Workflow\Client as WorkflowClient;
use Rissc\Printformer\Client\Workflow\Proxy as WorkflowProxy;
use Rissc\Printformer\Client\Workflow\WorkflowClient as WorkflowClientContract;
use Rissc\Printformer\Util\HTTPClient;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\UriFactoryInterface;

final class ConcreteFactory implements Factory
{
    private HTTPClient $http;
    private BadRequestHandler $badRequestHandler;

    /**
     * @param array{base_uri: string, identifier: string, api_key: string} $config
     * @param ClientInterface|null $httpClient a PSR-18 HTTP client implementation
     * @param RequestFactoryInterface|null $requestFactory a PSR-17 request factory
     * @param StreamFactoryInterface|null $streamFactory a PSR-17 stream factory
     * @param UriFactoryInterface|null $uriFactory a PSR-17 URI factory
     */
    public function __construct(
        private array $config,
        ?ClientInterface $httpClient = null,
        ?RequestFactoryInterface $requestFactory = null,
        ?StreamFactoryInterface $streamFactory = null,
        ?UriFactoryInterface $uriFactory = null
    )
    {
        $dependencies = [$httpClient, $requestFactory, $streamFactory, $uriFactory];
        $allProvided = !in_array(null, $dependencies, true);
        $anyProvided = !$allProvided && array_filter($dependencies);

        if (!$allProvided && $anyProvided) {
            throw new \InvalidArgumentException(
                'Either provide all four dependencies (a PSR-18 HTTP client and PSR-17 request, stream and URI factories) or none of them.'
            );
        }

        if (!$allProvided) {
            if (!class_exists(GuzzleHTTPClient::class)) {
                throw new \RuntimeException(
                    'No HTTP client implementation found. The config-based factory requires a PSR-7/PSR-18 implementation: '
                    . 'install guzzlehttp/guzzle, see composer suggest, or pass a PSR-18 client and PSR-17 factories explicitly.'
                );
            }

            $httpClient ??= new GuzzleHTTPClient();
            $requestFactory ??= new HttpFactory();
            $streamFactory ??= new HttpFactory();
            $uriFactory ??= new HttpFactory();
        }

        $this->http = new HTTPClient(
            $httpClient,
            sprintf('%s/api-ext/', $this->config['base_uri']),
            [
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'Authorization' => sprintf('Bearer %s', $this->config['api_key'])
            ],
            $requestFactory,
            $streamFactory,
            $uriFactory
        );
        $this->badRequestHandler = new BadRequestHandler();
    }

    public function user(): UserClientContract
    {
        return new UserProxy($this->badRequestHandler, new UserClient($this->http));
    }

    public function userGroup(): UserGroupClientContract
    {
        return new UserGroupProxy($this->badRequestHandler, new UserGroupClient($this->http));
    }

    public function masterTemplate(): MasterClientContract
    {
        return new MasterProxy($this->badRequestHandler, new MasterClient($this->http));
    }

    public function draft(): DraftClientContract
    {
        return new DraftProxy($this->badRequestHandler, new DraftClient($this->http));
    }

    public function workflow(): WorkflowClientContract
    {
        return new WorkflowProxy($this->badRequestHandler, new WorkflowClient($this->http));
    }

    public function processing(): ProcessingClientContract
    {
        return new ProcessingProxy($this->badRequestHandler, new ProcessingClient($this->http));
    }

    public function review(): ReviewClientContract
    {
        return new ReviewProxy($this->badRequestHandler, new ReviewClient($this->http));
    }

    public function feed(): FeedClientContract
    {
        return new FeedProxy($this->badRequestHandler, new FeedClient($this->http));
    }

    public function file(): FileClientContract
    {
        return new  FileProxy($this->badRequestHandler, new FileClient($this->http));
    }

    public function tenant(): TenantClientContract
    {
        return new TenantProxy($this->badRequestHandler, new TenantClient($this->http));
    }

    public function theme(): ThemeClientContract
    {
        return new ThemeProxy($this->badRequestHandler, new ThemeClient($this->http));
    }

    public function variableData(string|Draft $draft): VariableDataClientContract
    {
        return new VariableDataProxy($this->badRequestHandler, new VariableDataClient($this->http, $draft));
    }

    public function derivative(Resource $owner): DerivativeClientContract
    {
        return new DerivativeProxy($this->badRequestHandler, new DerivativeClient($this->http, $owner));
    }

    public function variant(): VariantClientContract
    {
        return new VariantProxy($this->badRequestHandler, new VariantClient($this->http));
    }

    public function declaration(): DeclarationClientContract
    {
        return new DeclarationProxy($this->badRequestHandler, new DeclarationClient($this->http));
    }

    public function ingredient(): IngredientClientContract
    {
        return new IngredientProxy($this->badRequestHandler, new IngredientClient($this->http));
    }

    public function util(): UtilClientContract
    {
        return new UtilProxy($this->badRequestHandler, new UtilClient($this->http));
    }
}
