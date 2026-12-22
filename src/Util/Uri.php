<?php
/**
 * Luca Perna - Webdeveloper
 * Team Dementia
 * luc@rissc.com
 *
 * Date: 22.12.26
 */

namespace Rissc\Printformer\Util;

/**
 * Minimal immutable value object to build absolute URLs from a base URI,
 * mirroring the path- and query-replacement semantics of PSR-7 URIs.
 *
 * @internal
 */
final class Uri implements \Stringable
{
    private function __construct(
        private readonly string $scheme,
        private readonly string $userInfo,
        private readonly string $host,
        private readonly ?int $port,
        private readonly string $path,
        private readonly string $query
    )
    {
    }

    public static function fromString(string $base): self
    {
        $parts = \parse_url($base);

        if ($parts === false || !isset($parts['scheme'], $parts['host'])) {
            throw new \InvalidArgumentException(sprintf('Invalid base URI: `%s`', $base));
        }

        return new self(
            strtolower($parts['scheme']),
            isset($parts['user']) ? $parts['user'] . (isset($parts['pass']) ? ':' . $parts['pass'] : '') : '',
            strtolower($parts['host']),
            isset($parts['port']) ? (int)$parts['port'] : null,
            $parts['path'] ?? '',
            $parts['query'] ?? ''
        );
    }

    public function withPath(string $path): self
    {
        return new self($this->scheme, $this->userInfo, $this->host, $this->port, '/' . ltrim($path, '/'), $this->query);
    }

    public function withQuery(string $query): self
    {
        return new self($this->scheme, $this->userInfo, $this->host, $this->port, $this->path, $query);
    }

    public function __toString(): string
    {
        $authority = $this->userInfo !== '' ? $this->userInfo . '@' : '';
        $authority .= $this->host;

        $port = $this->port;
        if ($port !== null && (($this->scheme === 'https' && $port !== 443) || ($this->scheme === 'http' && $port !== 80))) {
            $authority .= sprintf(':%d', $port);
        }

        return sprintf('%s://%s%s', $this->scheme, $authority, $this->path)
            . ($this->query !== '' ? '?' . $this->query : '');
    }
}
