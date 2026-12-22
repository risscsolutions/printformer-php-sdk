<?php
/**
 * Luca Perna - Webdeveloper
 * Team Dementia
 * luc@rissc.com
 *
 * Date: 14.04.22
 */

namespace Rissc\Printformer\Client\Feed;

use Rissc\Printformer\Util\AccessPropertiesAsArray;

/**
 * @implements \ArrayAccess<string, bool|int|string>
 */
final class Polling implements \ArrayAccess
{
    use AccessPropertiesAsArray;

    public function __construct(
        public bool       $enabled,
        public int|string $interval,
        public bool       $dropBeforeImport,
    )
    {
    }

    /** @param array{enabled: bool, interval: int|string, dropBeforeImport: bool} $data */
    public static function fromArray(array $data): static
    {
        return new static(
            $data['enabled'],
            $data['interval'],
            $data['dropBeforeImport'],
        );
    }

    /**
     * @return array<string, string|int|bool>
     */
    public function toArray(): array
    {
        return [
            'enabled' => $this->enabled,
            'interval' => $this->interval,
            'dropBeforeImport' => $this->dropBeforeImport,
        ];
    }
}
