<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display service listing.
     */
    public function index()
    {
        $services = Service::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();

        return view('services.index', compact('services'));
    }

    /**
     * Display a single service details.
     */
    public function show(string $slug)
    {
        $service = Service::where('slug', $slug)
            ->where('is_active', true)
            ->with(['faqs' => function ($query) {
                $query->where('is_active', true)->orderBy('sort_order', 'asc');
            }, 'projects' => function ($query) {
                $query->where('is_active', true)->latest();
            }])
            ->firstOrFail();

        return view('services.show', compact('service'));
    }
}
