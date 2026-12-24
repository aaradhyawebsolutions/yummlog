<?php

namespace App\Services;

use App\Models\ImageGeneration;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class OpenAIImageService
{
    public function generate(
        string $prompt,
        string $size = '1024x1024',
        string $quality = 'low',
        string $caption = ''
    ): array {

        $response = Http::withToken(
                config('services.openai.api_key')
            )
            ->acceptJson()
            ->connectTimeout(15)
            ->timeout(180)
            ->post(
                'https://api.openai.com/v1/images/generations',
                [
                    'model' => config('services.openai.image_model'),
                    'prompt' => $prompt,
                    'size' => $size,
                    'quality' => $quality,
                    'n' => 1,
                    'output_format' => 'webp',
                ]
            );

        $response->throw();

        $base64Image = $response->json('data.0.b64_json');

        if (empty($base64Image)) {
            throw new RuntimeException(
                'No image received from OpenAI.'
            );
        }

        $image = base64_decode($base64Image, true);

        if ($image === false) {
            throw new RuntimeException(
                'Invalid image data received.'
            );
        }

        $filename = Str::uuid() . '.png';

        $path = 'generated-images/' . $filename;

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');
        $saved = $disk->put($path, $image);

        $imageGeneration = ImageGeneration::create([
            'prompt' => $prompt,
            'caption' => $caption,
            'size' => $size,
            'quality' => $quality,
            'image_path' => $path,
            'model' => config('services.openai.image_model'),
            'output_format' => 'webp',
            'n' => 1,
            'usage' => $response->json('usage'),
            'user_id' => \Illuminate\Support\Facades\Auth::id(),
            'is_public' => false,
        ]);

        if (!$saved) {
            throw new RuntimeException('Unable to save image.');
        }

        return [
            'filename' => $filename,
            'path' => $path,
            'url' => $disk->url($path),
            'usage' => $response->json('usage'),
        ];
    }
}
