<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProjectController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $projects = Project::where('user_id', $request->user()->id)
            ->withCount('employees')
            ->get();

        return response()->json($projects);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:planned,active,on_hold,completed,cancelled',
        ]);

        $data['user_id'] = $request->user()->id;

        $project = Project::create($data);

        return response()->json($project, 201);
    }

    public function show(Request $request, Project $project): JsonResponse
    {
        $this->authorizeOwnership($request->user()->id, $project->user_id);

        $project->load('employees');

        return response()->json($project);
    }

    public function update(Request $request, Project $project): JsonResponse
    {
        $this->authorizeOwnership($request->user()->id, $project->user_id);

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:planned,active,on_hold,completed,cancelled',
        ]);

        $project->update($data);

        return response()->json($project);
    }

    public function destroy(Request $request, Project $project): JsonResponse
    {
        $this->authorizeOwnership($request->user()->id, $project->user_id);

        $project->delete();

        return response()->json(null, 204);
    }

    protected function authorizeOwnership(int $userId, int $ownerId): void
    {
        if ($userId !== $ownerId) {
            abort(403, 'Forbidden');
        }
    }
}
