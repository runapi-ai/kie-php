<?php

declare(strict_types=1);

namespace RunApi\Kie\Resources;

use RunApi\Core\Http\HttpClient;
use RunApi\Core\Models\TaskCreateResponse;
use RunApi\Core\RequestOptions;
use RunApi\Core\Resources\TypedConfiguredResource;
use RunApi\Kie\Models\CompletedVideoTaskResponse;
use RunApi\Kie\Models\VideoTaskResponse;

/**
 * Increases video resolution using AI enhancement. Targets 1080P, 2K, or 4K.
 */
readonly class UpscaleVideo extends TypedConfiguredResource
{
    /**
     * Submits a video-upscale task and returns immediately with a task id.
     *
     * @param array{
     *   model: string,
     *   source_video_url: string,
     *   callback_url?: string,
     *   resolution?: string
     * } $params
     */
    public function create(array $params, ?RequestOptions $options = null): TaskCreateResponse
    {
        return parent::create($params, $options);
    }

    /**
     * Fetches the current status of a video-upscale task by id.
     */
    public function get(string $id, ?RequestOptions $options = null): VideoTaskResponse
    {
        $response = parent::get($id, $options);

        /** @var VideoTaskResponse $response */
        return $response;
    }

    /**
     * Submits a video-upscale task and polls until it completes.
     *
     * @param array{
     *   model: string,
     *   source_video_url: string,
     *   callback_url?: string,
     *   resolution?: string
     * } $params
     */
    public function run(array $params, ?RequestOptions $options = null): CompletedVideoTaskResponse
    {
        $response = parent::run($params, $options);

        /** @var CompletedVideoTaskResponse $response */
        return $response;
    }

    /**
     * Create the resource using the shared RunAPI HTTP transport.
     */
    public static function fromHttp(HttpClient $http): self
    {
        return new self(
            $http,
            '/api/v1/kie/upscale_video',
            VideoTaskResponse::class,
            CompletedVideoTaskResponse::class,
            'upscale-video',
            VideoTaskResponse::class,
            CompletedVideoTaskResponse::class,
        );
    }
}
