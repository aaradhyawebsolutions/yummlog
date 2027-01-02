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

        $user = $request->user();
        $countryCode = $request->header('CF-IPCountry'); // e.g., "IN", "US"

        $validated = $request->validate([
            'prompt' => 'required|string|min:10|max:500|regex:/^[\pL\pN\s\-\'\.,;]+$/u',
            'size' => 'required|in:1024x1024,1024x1536,1536x1024',
            'quality' => 'required|in:low,medium,high',
            'caption' => 'nullable|string|max:50',
        ], [
            'prompt.regex' => 'The prompt can only contain letters and numbers.',
            'prompt.max' => 'The prompt cannot exceed 250 characters.',
            'caption.max' => 'The caption cannot exceed 50 characters.',
        ]);

        try {
            
            $image = $imageService->generate(
                $validated['prompt'],
                $validated['size'],
                $validated['quality'],
                $validated['caption'] ?? '',
                (string) ($user->gender ?? ''),
                $user->date_of_birth?->format('Y-m-d') ?? '',
                (string) ($countryCode ?? 'IN')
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
