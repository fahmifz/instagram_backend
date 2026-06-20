<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Story;
use Carbon\Carbon;

class StoryController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'image' => 'required|image'
        ]);

        $imageName = time().'.'.$request->image->extension();

        $request->image->move(
            public_path('stories'),
            $imageName
        );

        $story = Story::create([
            'user_id' => $request->user_id,
            'image' => $imageName,
            'expires_at' => Carbon::now()->addDay()
        ]);

        return response()->json([
            'success' => true,
            'story' => $story
        ]);
    }

    public function index()
    {
        $stories = Story::with('user')
            ->where('expires_at', '>', now())
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'stories' => $stories
        ]);
    }

    public function image($filename)
    {
        $path = public_path(
            'stories/' . $filename
        );

        if (!file_exists($path)) {

            return response()->json([
                'message' => 'Image not found'
            ], 404);

        }

        return response()->file(
            $path,
            [
                'Access-Control-Allow-Origin' => '*',
            ]
        );
    }
}