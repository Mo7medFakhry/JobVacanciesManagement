<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobVacancyCreateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0',
            'type' => 'required|in:full-time,hybrid,contract,remote',
            'description' => 'required|string|max:1000',
            'jobCategoryId' => 'required|string|max:255',
            'companyId' => 'required|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Job Vacancy Title is required.',
            'title.max' => 'Job Vacancy Title must not exceed 255 characters.',
            'title.string' => 'Job Vacancy Title must be a string.',
            'location.required' => 'Location is required.',
            'location.max' => 'Location must not exceed 255 characters.',
            'location.string' => 'Location must be a string.',
            'salary.required' => 'Salary is required.',
            'salary.numeric' => 'Salary must be a number.',
            'salary.min' => 'Salary must be at least 0.',
            'type.required' => 'Type is required.',
            'type.in' => 'Type must be full-time, hybrid, contract, or remote.',
            'description.required' => 'Description is required.',
            'jobCategoryId.required' => 'Job Category is required.',
            'companyId.required' => 'Company is required.',

        ];
    }
}
