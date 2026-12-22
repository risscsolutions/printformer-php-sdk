<?php
/**
 * Luca Perna - Webdeveloper
 * Team Dementia
 * luc@rissc.com
 *
 * Date: 27.03.22
 */

namespace Rissc\Printformer\Client\Draft;

use Rissc\Printformer\Client\DestroysResources;
use Rissc\Printformer\Client\ListsResources;
use Rissc\Printformer\Client\Resource;
use Rissc\Printformer\Client\ResourceClient;
use Rissc\Printformer\Client\User\User;

/**
 * @internal
 * @extends ResourceClient<Draft>
 */
class Client extends ResourceClient implements DraftClient
{
    /** @use ListsResources<Draft> */
    use ListsResources;
    use DestroysResources;

    protected static string $resource = Draft::class;

    public function create(array $data): Draft
    {
        return $this->createResource(
            array_map(static fn(mixed $val): mixed => $val instanceof Resource ? $val->getIdentifier() : $val, $data)
        );
    }

    public function show(string|Draft $draft): Draft
    {
        return $this->showResource($draft);
    }

    public function update(string|Draft $draft, array $data): Draft
    {
        return $this->updateResource($draft, $data);
    }

    public function replicate(string|Draft $draft, array $data): Draft
    {
        return self::resourceFromResponse($this->post(
            $this->buildPath($draft, 'replicate'),
            $data
        ));
    }

    public function claim(string|User $user, array $drafts, bool $dryRun = false): array
    {
        return json_decode(
            $this
                ->post($this->buildPath('claim'), [
                    'user_identifier' => static::unwrapResource($user),
                    'drafts' => static::unwrapArray($drafts),
                    'dryRun' => $dryRun
                ])
                ->getBody()
                ->getContents(),
            true,
            512,
            JSON_THROW_ON_ERROR
        );
    }

    public function deliver(string|Draft $draft): void
    {
        $this->post($this->buildPath($draft, 'deliver'), []);
    }

    public function pageInfo(string|Draft $draft, string $usage, ?int $row = null, ?string $unit = null): PageInfo
    {
        $path = implode('/', [Draft::getPath(), static::unwrapResource($draft), $usage, 'page-info']);
        $url = $path . '?' . self::buildQuery(compact('row', 'unit'));
        return PageInfo::fromArray(json_decode($this->get($url)->getBody()->getContents(), true, 512, JSON_THROW_ON_ERROR)['data']);
    }

    public function dataKeyValues(string|Draft $draft, ?int $row = null): array
    {
        $url = $this->buildPath($draft, 'data-key-values');
        if ($row !== null) {
            $url .= '?' . http_build_query(compact('row'));
        }

        return json_decode($this->get($url)->getBody()->getContents(), true, 512, JSON_THROW_ON_ERROR)['data'];
    }

    public function products(string|Draft $draft, string $contentType = 'application/json'): string
    {
        $path = $this->buildPath($draft, 'products');
        return $this->http
            ->get($path, ['Accept' => $contentType])
            ->getBody()
            ->getContents();
    }

    public function requestIdmlPackage(string|Draft $draft, string $callbackURL): bool
    {
        return self::assertEmptyResponse(
            $this->post($this->buildPath($draft, 'request-idml-package'), compact('callbackURL'))
        );
    }
}
