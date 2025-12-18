<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {

        $employee = $this->route('employee');

        $projectId = $validationData['project_id'] ?? $employee->project_id; 


        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 
                'email', 
                'max:255', 
                Rule::unique('employees')->where('project_id', $projectId)->ignore($employee->id)
            ],
            'role' => ['nullable', 'string', 'max:255'],
        ];
    }
}
