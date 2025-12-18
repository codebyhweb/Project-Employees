<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Project;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use App\Jobs\SendWelcomeEmail;

class EmployeeController extends Controller
{
    public function index(Project $project)
    {
        Gate::authorize('view', $project);
        return redirect()->route('projects.show', $project);

    }

    public function create(Project $project)
    {
        Gate::authorize('update', $project);

        return view('employees.create', compact('project'));
    }

    public function store(StoreEmployeeRequest $request, Project $project)
    {
        Gate::authorize('update', $project);

        $employee = $project->employees()->create($request->validated());

        SendWelcomeEmail::dispatch($employee);


        $this->clearDashboardCache();

        return redirect()->route('projects.show', $project)->with('success', 'Employee created successfully.');
    }

    public function edit(Employee $employee)
    {
        Gate::authorize('update', $employee);
        return view('employees.edit', compact('employee'));
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        Gate::authorize('update', $employee);

        $employee->update($request->validated());

        $this->clearDashboardCache();

        return redirect()->route('projects.show', $employee->project_id)->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        Gate::authorize('delete', $employee);

        $projectId = $employee->project_id;
        $employee->delete();

        $this->clearDashboardCache();

        return redirect()->route('projects.show', $projectId)->with('success', 'Employee deleted successfully.');
    }

    public function restore($id)
    {


        
        $employee = Employee::withTrashed()->findOrFail($id);
        
        Gate::authorize('restore', $employee);

        $employee->restore();

        $this->clearDashboardCache();

        return redirect()->route('projects.show', $employee->project_id)->with('success', 'Employee restored successfully.');
    }

    protected function clearDashboardCache()
    {
        Cache::forget("dashboard_stats_" . auth()->id());
    }
}
