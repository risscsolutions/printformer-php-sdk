<?php
/**
 * Luca Perna - Webdeveloper
 * Team Dementia
 * luc@rissc.com
 *
 * Date: 22.12.26
 */

namespace Rissc\Printformer\Exceptions;

use Psr\Http\Message\ResponseInterface;

/** Thrown when the printformer API responds with an unexpected error status code. */
class BadResponseException extends \RuntimeException
{
    public function __construct(string $message, int $code, private readonly ResponseInterface $response)
    {
        parent::__construct($message, $code);
    }

    public function getResponse(): ResponseInterface
    {
        return $this->response;
    }
}
