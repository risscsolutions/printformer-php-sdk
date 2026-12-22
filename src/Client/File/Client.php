<?php
/**
 * Luca Perna - Webdeveloper
 * Team Dementia
 * luc@rissc.com
 *
 * Date: 29.03.22
 */

namespace Rissc\Printformer\Client\File;

use Psr\Http\Message\ResponseInterface;
use Rissc\Printformer\Client\Resource;
use Rissc\Printformer\Client\ResourceClient;

/**
 * @internal
 * @extends ResourceClient<File>
 */
class Client extends ResourceClient implements FileClient
{
    protected static string $resource = File::class;

    public function create(\SplFileInfo $file): File
    {
        return self::resourceFromResponse($this->http->postMultipart($this->path, [
            [
                'name' => 'file',
                'contents' => fopen($file->getRealPath(), 'rb'),
                'filename' => $file->getFilename()
            ]
        ]));
    }

    /**
     * @return File
     */
    protected static function resourceFromResponse(ResponseInterface $response): Resource
    {
        return File::fromArray(json_decode($response->getBody()->getContents(), true, 512, JSON_THROW_ON_ERROR));
    }
}
