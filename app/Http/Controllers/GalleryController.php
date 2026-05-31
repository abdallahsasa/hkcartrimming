<?php

namespace App\Http\Controllers;

use App\Models\GalleryImage;
use App\Models\Service;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display the gallery page.
     */
    public function index(Request $request)
    {
        $services = Service::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();

        $query = GalleryImage::where('is_active', true)
            ->with(['service', 'project']);

        if ($request->filled('service')) {
            $query->whereHas('service', function ($q) use ($request) {
                $q->where('slug', $request->service);
            });
        }

        $galleryImages = $query->orderBy('sort_order', 'asc')->get();

        return view('gallery', compact('galleryImages', 'services'));
    }
}
