<?php

declare(strict_types=1);

namespace RunApi\Kie;

use RunApi\Core\BaseClient;
use RunApi\Core\ClientOptions;
use RunApi\Kie\Resources\UpscaleImage;
use RunApi\Kie\Resources\UpscaleVideo;

/**
 * Provides AI-powered upscaling for both images and videos.
 *
 * Exposes typed model resources plus the universal files and account resources.
 */
final class KieClient extends BaseClient
{
    /**
     * Upscale image operations.
     */
    public readonly UpscaleImage $upscaleImage;
    /**
     * Upscale video operations.
     */
    public readonly UpscaleVideo $upscaleVideo;

    /**
     * Create a Kie client with optional API key, base URL, and transport overrides.
     */
    public function __construct(ClientOptions $options = new ClientOptions())
    {
        parent::__construct($options);
        $this->upscaleImage = UpscaleImage::fromHttp($this->http);
        $this->upscaleVideo = UpscaleVideo::fromHttp($this->http);
    }
}
