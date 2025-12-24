<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    public function preview($id)
    {
        $video = Video::findOrFail($id);

        $path = $video->video_path; // misal videos/file.mp4

        if (!Storage::disk('private')->exists($path)) {
            abort(404);
        }

        $stream = Storage::disk('private')->readStream($path);

        return response()->stream(function () use ($stream) {
            fpassthru($stream);
        }, 200, [
            "Content-Type" => "video/mp4", // sesuaikan tipe video
            "Content-Length" => Storage::disk('private')->size($path),
            "Content-Disposition" => "inline; filename=\"" . basename($path) . "\""
        ]);
    }
}
