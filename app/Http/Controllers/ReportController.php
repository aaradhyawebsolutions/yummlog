<?php

namespace App\Http\Controllers;

use App\Models\ImageGeneration;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // Store image report
    public function store(Request $request, ImageGeneration $image) {
        $request->validate([
            'reason' => 'required|string|max:255',
        ]);

        // Check whether this user has already reported this image
        $alreadyReported = Report::where('image_generation_id', $image->id)->where('user_id', auth()->id())->exists();
        if($alreadyReported) {
            return back()->with('error', 'You have already reported this image.');
        }

        Report::create([
            'image_generation_id' => $image->id,
            'user_id' => auth()->id(),
            'reason' => $request->reason,
        ]);

        return back()->with('success', 'Image reported successfully. Thank you for helping keep Yummmlog safe.');
    }
}
