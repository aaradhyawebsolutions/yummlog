<?php

namespace App\Http\Controllers;

use App\Services\OpenAIImageService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Throwable;

class ImageController extends Controller
{
    public function index()
    {
        return view('image-generator');
    }

    public function generate(
        Request $request,
        OpenAIImageService $imageService
    ): JsonResponse {

        $validated = $request->validate([
            'prompt' => 'required|string|min:10|max:100|regex:/^[\pL\s\-\'\.,;]+$/u',
            'size' => 'required|in:1024x1024,1024x1536,1536x1024',
            'quality' => 'required|in:low,medium,high',
            'caption' => 'required|string|max:50',
        ], [
            'prompt.regex' => 'The prompt cannot be more than 100 letters and may only contain letters and spaces.',
        ]);

        try {
            $prompt = "generate anime image for prompt: " . $validated['prompt'];

            $image = $imageService->generate(
                $prompt,
                $validated['size'],
                $validated['quality'],
                $validated['caption'],
            );

            return response()->json([
                'success' => true,
                'message' => 'Image generated successfully.',
                'data' => $image,
            ]);

        } catch (Throwable $e) {

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to generate image. Please try again.',
            ], 500);
        }
    }
}
