<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use App\Services\ImageService;
use Illuminate\Http\Request;

class ImageController extends Controller
{
    protected ImageService $image_service;

    public function __construct(ImageService $image_service)
    {
        $this->image_service = $image_service;
    }

    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:4048'
        ]);

        try {
            $path = $this->image_service->store(
                $request->file('image'),
                'uploads', // Changed from 'images' to 'uploads'
                1200
            );

            return response()->json([
                'success' => true,
                'url'     => $this->image_service->url($path),
                'path'    => $path
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload image: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request): JsonResponse
    {
        $request->validate([
            'image'    => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:4048',
            'old_path' => 'nullable|string'
        ]);

        try {
            $path = $this->image_service->update(
                $request->file('image'),
                $request->old_path,
                'uploads', // Changed from 'images' to 'uploads'
                1200
            );

            return response()->json([
                'success' => true,
                'url'     => $this->image_service->url($path),
                'path'    => $path
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update image: ' . $e->getMessage()
            ], 500);
        }
    }

    public function delete(Request $request): JsonResponse
    {
        $request->validate([
            'path' => 'required|string'
        ]);

        try {
            $this->image_service->delete($request->path);

            return response()->json([
                'success' => true,
                'message' => 'Image deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete image: ' . $e->getMessage()
            ], 500);
        }
    }

    public function all(): JsonResponse
    {
        try {
            $files = $this->image_service->images();

            $data = array_map(function ($path) {
                return [
                    'path' => $path,
                    'url'  => $this->image_service->url($path) // Use the url method to get the proper URL
                ];
            }, $files);

            return response()->json([
                'success' => true,
                'images'  => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch images: ' . $e->getMessage()
            ], 500);
        }
    }
}
