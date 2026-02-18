<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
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
            'category_id'      => 'required|exists:project_categories,id',
            'project_code'     => 'required|string|max:255',
            'project_title'    => 'required|string|max:255',
            'client_name'      => 'required|string|max:255',
            'contact_number'   => 'nullable|string|max:20',
            'location'         => 'required|string|max:255',
            'progress_percent' => 'required|integer|between:0,100',
            'status'           => 'required|in:Planned,Ongoing,On Hold,Completed',
            'start_date'       => 'required|date',
            'completed_at'     => 'nullable|date|after_or_equal:start_date',
            'description'      => 'nullable|string',
            'image_one'        => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:150',
            'image_two'        => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:150',
            'image_three'      => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:150',
            'image_four'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:150',
            'is_active'        => 'required|boolean',
        ];
    }
}
