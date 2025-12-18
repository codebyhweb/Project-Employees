<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class EmployeeController extends Controller
{
    public function index(Request $request, Project $project): JsonResponse
    {
        $this->authorizeOwnership($request->user()->id, $project->user_id);

        $employees = $project->employees()->get();

        return response()->json($employees);
    }

    public function store(Request $request, Project $project): JsonResponse
    {
        $this->authorizeOwnership($request->user()->id, $project->user_id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'role' => 'nullable|string|max:255',
        ]);

        $data['project_id'] = $project->id;

        $employee = Employee::create($data);

        return response()->json($employee, 201);
    }

    public function show(Request $request, Project $project, Employee $employee): JsonResponse
    {
        $this->authorizeOwnership($request->user()->id, $project->user_id);
        if ($employee->project_id !== $project->id) {
            abort(404);
        }

        return response()->json($employee);
    }

    public function update(Request $request, Project $project, Employee $employee): JsonResponse
    {
        $this->authorizeOwnership($request->user()->id, $project->user_id);
        if ($employee->project_id !== $project->id) {
            abort(404);
        }

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|max:255',
            'role' => 'nullable|string|max:255',
        ]);

        $employee->update($data);

        return response()->json($employee);
    }

    public function destroy(Request $request, Project $project, Employee $employee): JsonResponse
    {
        $this->authorizeOwnership($request->user()->id, $project->user_id);
        if ($employee->project_id !== $project->id) {
            abort(404);
        }

        $employee->delete();

        return response()->json(null, 204);
    }

    protected function authorizeOwnership(int $userId, int $ownerId): void
    {
        if ($userId !== $ownerId) {
            abort(403, 'Forbidden');
        }
    }
}
