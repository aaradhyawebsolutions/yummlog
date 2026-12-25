<?php

namespace Tests\Feature;

use App\Http\Controllers\ImageController;
use App\Services\OpenAIImageService;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;

class ImageControllerTest extends TestCase
{
    public function test_generate_normalizes_a_missing_caption_to_an_empty_string(): void
    {
        $imageService = Mockery::mock(OpenAIImageService::class);
        $imageService
            ->shouldReceive('generate')
            ->once()
            ->with(
                Mockery::type('string'),
                '1024x1024',
                'low',
                ''
            )
            ->andReturn([
                'filename' => 'image.png',
                'path' => 'generated-images/image.png',
                'url' => '/storage/generated-images/image.png',
                'usage' => [],
            ]);

        $request = Request::create('/generate-image', 'POST', [
            'prompt' => 'A valid prompt',
            'size' => '1024x1024',
            'quality' => 'low',
        ]);

        $response = (new ImageController)->generate($request, $imageService);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame([
            'success' => true,
            'message' => 'Image generated successfully.',
            'data' => [
                'filename' => 'image.png',
                'path' => 'generated-images/image.png',
                'url' => '/storage/generated-images/image.png',
                'usage' => [],
            ],
        ], $response->getData(true));
    }
}
