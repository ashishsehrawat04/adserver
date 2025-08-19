<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use GuzzleHttp\Client;


class VideoController extends BaseController
{
   
      public function fetchVideo(Request $request)
    {
          // Validate the incoming request to ensure 'url' is provided
        $request->validate([
            'url' => 'required|url',
        ]);

        $videoUrl = $request->url;

        // Initialize Guzzle client
        $client = new Client();

       try {
            // Send a GET request to the video URL
            $response = $client->request('GET', $videoUrl);
            $html = (string)$response->getBody();
          
            // Extract video title
            preg_match('/<title>(.*?)<\/title>/', $html, $matches);
            $title = isset($matches[1]) ? html_entity_decode($matches[1]) : 'Title not found';

            // Extract video description
            preg_match('/<meta name="description" content="(.*?)"/', $html, $matches);
            $description = isset($matches[1]) ? html_entity_decode($matches[1]) : 'Description not found';

            // Extract video thumbnail URL
            preg_match('/<link rel="image_src" href="(.*?)"/', $html, $matches);
            $thumbnailUrl = isset($matches[1]) ? $matches[1] : 'Thumbnail not found';

            // Extract video ID
            preg_match('/watch\?v=([^&]*)/', $videoUrl, $matches);
            $videoId = isset($matches[1]) ? $matches[1] : 'Video ID not found';

            // Construct the video URL
            $videoEmbedUrl = "https://www.youtube.com/embed/" . $videoId;

            // Optionally extract other details (like duration) - may require more parsing
            // For example, extracting from a script tag (not recommended without proper parsing):
            preg_match('/"lengthSeconds":"(.*?)"/', $html, $matches);
            $duration = isset($matches[1]) ? gmdate("H:i:s", $matches[1]) : 'Duration not found';

            return response()->json([
                'title' => $title,
                'description' => $description,
                'thumbnail' => $thumbnailUrl,
                'video_url' => $videoEmbedUrl,
                'duration' => $duration,
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Unable to fetch video details: ' . $e->getMessage()], 500);
        }
    }
}