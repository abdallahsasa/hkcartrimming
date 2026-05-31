<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of projects.
     */
    public function index(Request $request)
    {
        $services = Service::where('is_active', true)->orderBy('sort_order', 'asc')->get();

        $query = Project::where('is_active', true)->with('service');

        if ($request->filled('service')) {
            $query->whereHas('service', function ($q) use ($request) {
                $q->where('slug', $request->service);
            });
        }

        $projects = $query->latest('completion_date')->paginate(12)->withQueryString();

        return view('projects.index', compact('projects', 'services'));
    }

    /**
     * Display a single project.
     */
    public function show(string $slug)
    {
        $project = Project::where('slug', $slug)
            ->where('is_active', true)
            ->with('service')
            ->firstOrFail();

        // Recommend up to 3 related projects in the same service category, or general latest projects if not enough
        $relatedProjects = Project::where('is_active', true)
            ->where('id', '!=', $project->id)
            ->where('service_id', $project->service_id)
            ->latest()
            ->limit(3)
            ->get();

        if ($relatedProjects->count() < 3) {
            $excludeIds = $relatedProjects->pluck('id')->push($project->id)->toArray();
            $extraProjects = Project::where('is_active', true)
                ->whereNotIn('id', $excludeIds)
                ->latest()
                ->limit(3 - $relatedProjects->count())
                ->get();
            $relatedProjects = $relatedProjects->concat($extraProjects);
        }

        return view('projects.show', compact('project', 'relatedProjects'));
    }
}
