<?php
namespace App\Http\Controllers;

use App\Models\ImageGeneration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ImageLikeController extends Controller
{
    public function update(Request $request, ImageGeneration $image)
    {
        $request->validate([
            'liked' => 'required|boolean'
        ]);

        $userId = $request->user()->id;
        $liked = $request->boolean('liked');

        if ($liked) {

            DB::table('image_likes')->upsert(
                [
                    [
                        'image_generation_id' => $image->id,
                        'user_id' => $userId,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]
                ],
                ['image_generation_id', 'user_id'],
                ['updated_at']
            );

        } else {

            DB::table('image_likes')
                ->where('image_generation_id', $image->id)
                ->where('user_id', $userId)
                ->delete();
        }

        return response()->json([
            'success' => true,
            'is_liked' => $liked,
            'likes_count' => $image->likes()->count()
        ]);
    }
}