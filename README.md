# KIE PHP SDK for RunAPI

[![Packagist](https://img.shields.io/packagist/v/runapi-ai/kie)](https://packagist.org/packages/runapi-ai/kie)
[![License](https://img.shields.io/github/license/runapi-ai/kie-php)](https://github.com/runapi-ai/kie-php/blob/main/LICENSE)

The KIE PHP SDK is the language-specific package for KIE
on RunAPI. Use this package when your application needs Composer installs,
associative-array request bodies, task status lookup, and consistent RunAPI
errors in PHP.

This README is the PHP package guide for the public `kie-php` split
repository. For model details, use https://runapi.ai/models/kie; for API
reference, use https://runapi.ai/docs/api/kie/upscale-image; for SDK docs, use
https://runapi.ai/docs/resources/sdks.

## Install

```bash
composer require runapi-ai/kie
```

## Quick start

```php
<?php

require __DIR__ . "/vendor/autoload.php";

use RunApi\Kie\KieClient;

$client = new KieClient(); // reads RUNAPI_API_KEY

$upscaleVideoTask = $client->upscaleVideo->create([
    'model' => 'kie-upscale-video',
    'source_video_url' => 'https://cdn.runapi.ai/public/samples/video.mp4',
    'resolution' => '2K',
]);

$task = $client->upscaleImage->create([
    'model' => 'kie-upscale-image',
    'source_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
    'upscale_factor' => '1',
]);

$status = $client->upscaleImage->get($task->id);

$result = $client->upscaleImage->run([
    'model' => 'kie-upscale-image',
    'source_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
    'upscale_factor' => '1',
]);

echo $result->images[0]->url . PHP_EOL;
```

Use `create()` to submit a task and return quickly, `get()` to fetch the latest
task state, and `run()` when a script should create and poll until completion.
In web request handlers, prefer `create()` plus webhook or later `get()`
polling so a worker is not held open.


RunAPI-generated file URLs are temporary. Download and store generated files
in your own durable storage within the retention window; do not treat returned
URLs as long-term assets.

## Language notes

Pass request parameters as associative arrays with snake_case keys. The
available resources are `upscaleImage`, `upscaleVideo`. Keep `RUNAPI_API_KEY` in the environment
or your secret manager; never commit API keys or callback secrets.

## Links

- Model page: https://runapi.ai/models/kie
- SDK docs: https://runapi.ai/docs/resources/sdks
- Product docs: https://runapi.ai/docs/api/kie/upscale-image
- Pricing and rate limits: https://runapi.ai/models/kie/upscale-image
- Full catalog: https://runapi.ai/models
- GitHub repository: https://github.com/runapi-ai/kie-php
- Multi-language SDK repository: https://github.com/runapi-ai/kie-sdk

## License

Licensed under the Apache License, Version 2.0.
