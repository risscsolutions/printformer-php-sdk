<?php
/**
 * Luca Perna - Webdeveloper
 * Team Dementia
 * luc@rissc.com
 *
 * Date: 29.03.22
 */

namespace Rissc\Printformer\Client;

use Rissc\Printformer\Exceptions\FeatureNotEnabledException;
use Rissc\Printformer\Exceptions\BadResponseException;
use Rissc\Printformer\Exceptions\MaintenanceException;
use Rissc\Printformer\Exceptions\NotFoundException;
use Rissc\Printformer\Exceptions\TooManyRequestsException;
use Rissc\Printformer\Exceptions\ValidationException;
use Psr\Http\Message\ResponseInterface;

final class BadRequestHandler
{
    /** @return never-returns */
    public function responseToException(BadResponseException $exception): void
    {
        $response = $exception->getResponse();
        $responseBody = json_decode($response->getBody()->getContents(), true);

        throw match ($response->getStatusCode()) {
            422 => (new ValidationException($exception->getMessage(), $response->getStatusCode(), $exception))->setErrors($responseBody['errors'] ?? [$responseBody['message'] ?? null]),
            403 => new FeatureNotEnabledException($responseBody['message'] ?? null, $response->getStatusCode(), $exception),
            404 => new NotFoundException($responseBody['message'] ?? null, $response->getStatusCode(), $exception),
            429 => new TooManyRequestsException($responseBody['message'] ?? null, $response->getStatusCode(), $exception),
            502, 503 => new MaintenanceException($exception->getMessage(), $response->getStatusCode(), $exception),
            default => $exception,
        };
    }
}
