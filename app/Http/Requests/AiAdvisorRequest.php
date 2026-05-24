<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AiAdvisorRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'crop_type'           => 'required|string|max:100',
            'soil_type'           => 'required|string|max:100',
            'season'              => 'required|in:Kharif,Rabi,Zaid',
            'district'            => 'required|string|max:100',
            'ndvi_score'          => 'required|numeric|min:0|max:1',
            'severity'            => 'required|in:Mild,Moderate,Severe',
            'problem_description' => 'required|string|min:20|max:1000',
            'farmer_id'           => 'nullable|exists:farmers,id',
            'land_id'             => 'nullable|exists:lands,id',
        ];
    }

    public function messages(): array
    {
        return [
            'problem_description.min' => 'Please describe your problem in at least 20 characters.',
            'ndvi_score.min' => 'NDVI score must be between 0 and 1.',
        ];
    }
}
