<?php
/**
 * Luca Perna - Webdeveloper
 * Team Dementia
 * luc@rissc.com
 *
 * Date: 27.03.22
 */

namespace Rissc\Printformer\Client;

use Psr\Http\Message\ResponseInterface;
use Rissc\Printformer\Util\BuildsQueryStrings;
use Rissc\Printformer\Util\HTTPClient;

abstract class Client
{
    use BuildsQueryStrings;

    public function __construct(protected HTTPClient $http, protected string $path)
    {
    }

    protected function get(string $uri): ResponseInterface
    {
        return $this->http->get($uri);
    }

    /** @param array<mixed> $data */
    protected function post(string $uri, array $data): ResponseInterface
    {
        return $this->http->postJSON($uri, $data);
    }

    /** @param array<mixed> $data */
    protected function put(string $uri, array $data): ResponseInterface
    {
        return $this->http->putJSON($uri, $data);
    }

    protected function delete(string $uri): ResponseInterface
    {
        return $this->http->delete($uri);
    }

    protected static function assertEmptyResponse(ResponseInterface $response): bool
    {
        return $response->getStatusCode() === 204;
    }
}
