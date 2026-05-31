<?php

namespace App\Http\Controllers;

use App\Models\InstagramPost;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the luxury homepage.
     */
    public function index()
    {
        $services = Service::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();

        $featuredProjects = Project::where('is_active', true)
            ->where('is_featured', true)
            ->with('service')
            ->latest()
            ->get();

        $latestProjects = Project::where('is_active', true)
            ->with('service')
            ->latest()
            ->limit(6)
            ->get();

        $testimonials = Testimonial::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();

        $instagramPosts = InstagramPost::latest()
            ->limit(12)
            ->get();

        return view('home', compact('services', 'featuredProjects', 'latestProjects', 'testimonials', 'instagramPosts'));
    }
}
