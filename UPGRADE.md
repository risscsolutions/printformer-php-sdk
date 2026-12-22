# Upgrade guide

## 2.0 (PSR-18 decoupling)

### guzzlehttp/guzzle is no longer a hard dependency

The SDK now only depends on the PSR-7 / PSR-17 / PSR-18 interfaces. An HTTP client
implementation is needed at runtime.

**Action required:** add `guzzlehttp/guzzle` to your own `composer.json` (it was previously
pulled in transitively by the SDK), or provide your own PSR-18 client and PSR-17 factories:

```bash
composer require guzzlehttp/guzzle
```

```php
$printformer = new Printformer($config, $psr18Client, $requestFactory, $streamFactory, $uriFactory);
```

### Exception changes

- The SDK now throws `Rissc\Printformer\Exceptions\BadResponseException` for HTTP error
  responses (status >= 400) instead of `GuzzleHttp\Exception\BadResponseException`.
  **Action required:** if you catch `GuzzleHttp\Exception\BadResponseException` around SDK
  calls, catch `Rissc\Printformer\Exceptions\BadResponseException` instead. It exposes the
  same `getResponse(): ResponseInterface` API.
- `BadRequestHandler::responseToException()` no longer accepts Guzzle exceptions. The class
  is `@internal`, so this only affects you if you call it directly.
- Malformed or empty JSON response bodies now throw `JsonException` instead of a Guzzle
  exception. Bodies of mapped HTTP error statuses (403/404/422/429/502/503) remain
  tolerated if they are not JSON: they still map to the corresponding SDK exception.

### PHP / library requirements

- PHP `^8.2` (previously `^8.0`)
- `lcobucci/jwt` `^5.6.2` (previously `^4.1`)
- PHPUnit 11 for development; test annotations (`@dataProvider`, `@depends`) replaced with
  attributes.
