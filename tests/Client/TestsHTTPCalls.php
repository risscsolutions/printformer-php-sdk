<?php
/**
 * Luca Perna - Webdeveloper
 * Team Dementia
 * luc@rissc.com
 *
 * Date: 10.04.22
 */

namespace Rissc\Printformer\Tests\Client;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\HttpFactory;
use Rissc\Printformer\Util\HTTPClient;

trait TestsHTTPCalls
{
    protected function createMockHTTPClient(array &$container, array $responses, array $headers = []): HTTPClient
    {
        $history = Middleware::history($container);
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push($history);

        $factory = new HttpFactory();

        return new HTTPClient(
            new GuzzleClient(['handler' => $stack]),
            'https://printformer.test/api-ext/',
            array_merge([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer test-token'
            ], $headers),
            $factory,
            $factory,
            $factory
        );
    }
}
