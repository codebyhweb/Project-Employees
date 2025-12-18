<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;

class ProjectController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $cacheKey = "dashboard_stats_{$user->id}";

        $stats = Cache::remember($cacheKey, 60, function () use ($user) {


            $activeProjectsCount = $user->projects()->where('status', 'active')->count();
            
            $employeesCount = $user->projects()
                ->where('status', 'active')
                ->withCount('employees')
                ->get()
                ->sum('employees_count');

            $projectsByStatus = $user->projects()
                ->selectRaw('status, count(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status');

            $recentProjects = $user->projects()
                ->orderBy('updated_at', 'desc')
                ->take(5)
                ->get();

            return compact('activeProjectsCount', 'employeesCount', 'projectsByStatus', 'recentProjects');
        });

        return view('dashboard', $stats);
    }

    public function index(Request $request)
    {
        $query = auth()->user()->projects()->withCount('employees');

        if ($request->filled('status')) {
            $query->status($request->status);
        }

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->has('trashed')) {
            $query->withTrashed()->whereNotNull('deleted_at');
        }

        $projects = $query->latest()->paginate(10);

        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(StoreProjectRequest $request)
    {
        $project = auth()->user()->projects()->create($request->validated());
        
        $this->clearDashboardCache();

        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        Gate::authorize('view', $project);

        $employees = $project->employees()
            ->when(request('search'), function ($query, $term) {
                $query->search($term);
            })
            ->latest()
            ->paginate(10);

        return view('projects.show', compact('project', 'employees'));
    }

    public function edit(Project $project)
    {
        Gate::authorize('update', $project);
        return view('projects.edit', compact('project'));
    }

    public function update(UpdateProjectRequest $request, Project $project)
    {
        Gate::authorize('update', $project);


        $project->update($request->validated());

        $this->clearDashboardCache();

        return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        Gate::authorize('delete', $project);

        $project->delete();

        $this->clearDashboardCache();

        return redirect()->route('projects.index')->with('success', 'Project deleted successfully.');
    }

    public function restore($id)
    {
        $project = auth()->user()->projects()->onlyTrashed()->findOrFail($id);
        
        Gate::authorize('restore', $project);

        $project->restore();

        $this->clearDashboardCache();

        return redirect()->route('projects.index')->with('success', 'Project restored successfully.');
    }

    protected function clearDashboardCache()
    {
        Cache::forget("dashboard_stats_" . auth()->id());
    }
}
