<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;

    }

    public function rules(): array
    {
        return [
            'name' => [
                'required', 
                'string', 
                'max:255', 
                Rule::unique('projects')->where('user_id', $this->user()->id)->ignore($this->project)
            ],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'string', Rule::in(['planned', 'active', 'on_hold', 'completed', 'cancelled'])]
        ];
    }
}
