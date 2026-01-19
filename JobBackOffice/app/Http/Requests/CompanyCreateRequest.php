<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompanyCreateRequest extends FormRequest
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
            'name' => 'required|string|max:255|unique:companies,name',
            'address' => 'required|string|max:500',
            'industry' => 'required|string|max:255',
            'website' => 'nullable|url|max:255',

            //owner details
            'owner_name' => 'required|string|max:255',
            'owner_email' => 'required|email|max:255',
            'owner_password' => 'required|string|min:8',
        ];
    }


    public function messages(): array
    {
        return [
            'name.required' => 'The company name is required.',
            'name.unique' => 'The company name must be unique.',
            'name.max' => 'The company name must not be greater than 255 characters.',
            'name.string' => 'The company name must be a string.',
            'address.required' => 'The address is required.',
            'address.max' => 'The address must not be greater than 500 characters.',
            'address.string' => 'The address must be a string.',
            'industry.required' => 'The industry is required.',
            'industry.max' => 'The industry must not be greater than 255 characters.',
            'industry.string' => 'The industry must be a string.',
            'website.url' => 'The website must be a valid URL.',
            'website.max' => 'The website must not be greater than 255 characters.',
            'owner_name.required' => 'The owner name is required.',
            'owner_name.max' => 'The owner name must not be greater than 255 characters.',
            'owner_name.string' => 'The owner name must be a string.',
            'owner_email.required' => 'The owner email is required.',
            'owner_email.email' => 'The owner email must be a valid email address.',
            'owner_email.max' => 'The owner email must not be greater than 255 characters.',
            'owner_password.required' => 'The owner password is required.',
            'owner_password.min' => 'The owner password must be at least 8 characters.',
            'owner_password.string' => 'The owner password must be a string.',
        ];
    }
}
