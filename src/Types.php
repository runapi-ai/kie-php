<?php

declare(strict_types=1);

namespace RunApi\Kie;

/**
 * Constants for model slugs supported by the Kie PHP SDK.
 */
final class Types
{
    /** @var list<string> */
    public const UPSCALE_IMAGE_MODELS = ['kie-upscale-image'];

    /** @var list<string> */
    public const UPSCALE_VIDEO_MODELS = ['kie-upscale-video'];

    private function __construct()
    {
    }
}
