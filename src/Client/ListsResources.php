<?php
/**
 * Luca Perna - Webdeveloper
 * Team Dementia
 * luc@rissc.com
 *
 * Date: 15.04.22
 */

namespace Rissc\Printformer\Client;

use Psr\Http\Message\ResponseInterface;

/**
 * @template T
 */
trait ListsResources
{
    /**
     * @param int $page
     * @param int $perPage
     * @return Paginator<T>
     */
    public function list(int $page, int $perPage = 25): Paginator
    {
        $queryParams = ['page' => $page === 0 ? 1 : $page, 'per_page' => $perPage];
        $response = $this->get($this->path . '?' . self::buildQuery($queryParams));

        return $this->resourcePaginatorFromResponse($response);
    }

    /**
     * @param ResponseInterface $response
     * @return Paginator<T>
     */
    protected function resourcePaginatorFromResponse(ResponseInterface $response): Paginator
    {
        $responseBody = json_decode($response->getBody()->getContents(), true, 512, JSON_THROW_ON_ERROR);
        return new Paginator(
            array_map(static fn(array $object) => static::$resource::fromArray($object), $responseBody['data']),
            PaginationMeta::fromArray($responseBody['meta']),
            $this,
        );
    }
}
