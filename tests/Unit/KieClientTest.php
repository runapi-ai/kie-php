<?php

declare(strict_types=1);

namespace RunApi\Kie\Tests\Unit;

use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use RunApi\Core\ClientOptions;
use RunApi\Core\Errors\ValidationException;
use RunApi\Core\Tests\Fixtures\QueueHttpClient;
use RunApi\Kie\KieClient;
use RunApi\Kie\Models\CompletedImageTaskResponse;
use RunApi\Kie\Resources\UpscaleImage;
use RunApi\Kie\Resources\UpscaleVideo;

final class KieClientTest extends TestCase
{
    public function testExposesTypedResources(): void
    {
        $client = new KieClient(new ClientOptions(apiKey: 'k', httpClient: new QueueHttpClient([]), maxRetries: 0));

        self::assertInstanceOf(UpscaleImage::class, $client->upscaleImage);
        self::assertInstanceOf(UpscaleVideo::class, $client->upscaleVideo);
    }

    public function testCreatePostsCompactedBodyToCorrectPath(): void
    {
        $transport = new QueueHttpClient([
            new Response(200, [], '{"id":"task_1"}')]);
        $client = new KieClient(new ClientOptions(apiKey: 'k', httpClient: $transport, maxRetries: 0));

        $task = $client->upscaleImage->create([
            'model' => 'kie-upscale-image',
            'source_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
            'upscale_factor' => '1',
            'callback_url' => '',
            'seed' => null]);

        $body = json_decode((string) $transport->requests[0]->getBody(), true, flags: JSON_THROW_ON_ERROR);

        self::assertSame('task_1', $task->id);
        self::assertSame('/api/v1/kie/upscale_image', $transport->requests[0]->getUri()->getPath());
        self::assertSame('POST', $transport->requests[0]->getMethod());
        self::assertSame('kie-upscale-image', $body['model']);
        self::assertSame('https://cdn.runapi.ai/public/samples/image.jpg', $body['source_image_url']);
        self::assertSame('1', $body['upscale_factor']);
        self::assertArrayNotHasKey('callback_url', $body);
        self::assertArrayNotHasKey('seed', $body);
    }

    public function testRunReturnsTypedCompletedResponseAndPreservesUnknownFields(): void
    {
        $transport = new QueueHttpClient([
            new Response(200, [], '{"id":"task_1"}'),
            new Response(200, [], '{"id":"task_1","status":"completed","images":[{"url":"https://file.runapi.ai/result"}],"extra_field":"kept","usage":{"cost":0.05}}')]);
        $client = new KieClient(new ClientOptions(apiKey: 'k', httpClient: $transport, maxRetries: 0));

        $result = $client->upscaleImage->run([
            'model' => 'kie-upscale-image',
            'source_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
            'upscale_factor' => '1']);

        self::assertInstanceOf(CompletedImageTaskResponse::class, $result);
        self::assertSame('https://file.runapi.ai/result', $result->images[0]->url);
        self::assertSame('kept', $result->toArray()['extra_field']);
        self::assertSame('/api/v1/kie/upscale_image/task_1', $transport->requests[1]->getUri()->getPath());
    }

    public function testCompletedResponseRequiresResultFiles(): void
    {
        $transport = new QueueHttpClient([
            new Response(200, [], '{"id":"task_1"}'),
            new Response(200, [], '{"id":"task_1","status":"completed","usage":{"cost":0.05}}')]);
        $client = new KieClient(new ClientOptions(apiKey: 'k', httpClient: $transport, maxRetries: 0));

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('images is required');

        $client->upscaleImage->run([
            'model' => 'kie-upscale-image',
            'source_image_url' => 'https://cdn.runapi.ai/public/samples/image.jpg',
            'upscale_factor' => '1']);
    }



    public function testSecondaryResourceUsesItsOwnPath(): void
    {
        $transport = new QueueHttpClient([
            new Response(200, [], '{"id":"task_2"}')]);
        $client = new KieClient(new ClientOptions(apiKey: 'k', httpClient: $transport, maxRetries: 0));

        $client->upscaleVideo->create([
            'model' => 'kie-upscale-video',
            'source_video_url' => 'https://cdn.runapi.ai/public/samples/video.mp4',
            'resolution' => '1080P']);

        self::assertSame('POST', $transport->requests[0]->getMethod());
        self::assertSame('/api/v1/kie/upscale_video', $transport->requests[0]->getUri()->getPath());
        $body = json_decode((string) $transport->requests[0]->getBody(), true, flags: JSON_THROW_ON_ERROR);
        self::assertSame('kie-upscale-video', $body['model']);
        self::assertSame('https://cdn.runapi.ai/public/samples/video.mp4', $body['source_video_url']);
        self::assertSame('1080P', $body['resolution']);
    }

    public function testVideoGetDecodesResult(): void
    {
        $transport = new QueueHttpClient([
            new Response(200, [], '{"id":"video_1","status":"completed","videos":[{"url":"https://file.runapi.ai/video.mp4"}]}')]);
        $client = new KieClient(new ClientOptions(apiKey: 'k', httpClient: $transport, maxRetries: 0));
        $result = $client->upscaleVideo->get('video_1');

        self::assertSame('GET', $transport->requests[0]->getMethod());
        self::assertSame('/api/v1/kie/upscale_video/video_1', $transport->requests[0]->getUri()->getPath());
        self::assertSame('https://file.runapi.ai/video.mp4', $result->videos[0]->url);
    }

}
