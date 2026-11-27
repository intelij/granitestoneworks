<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreQuoteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => is_string($this->name) ? trim($this->name) : $this->name,
            'whatsapp' => is_string($this->whatsapp) ? trim($this->whatsapp) : $this->whatsapp,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            // Honeypot — must always be empty.
            'website' => ['nullable', 'size:0'],

            'name' => ['required', 'string', 'min:2', 'max:120'],
            'whatsapp' => ['required', 'string', 'min:7', 'max:30', 'regex:/^[0-9+\s\-()]+$/'],
            'email' => ['nullable', 'email', 'max:190'],
            'country' => ['required', 'string', 'max:80'],
            'city' => ['nullable', 'string', 'max:80'],
            'service' => ['required', 'string', Rule::in([
                'kitchen-countertop', 'kitchen-island', 'vanity-bathroom',
                'bar-reception', 'fireplace-custom', 'tombstone-memorial',
                'grave-surround', 'memorial-restoration', 'other-stonework',
            ])],
            'project_location' => ['nullable', 'string', 'max:190'],
            'preferred_stone' => ['nullable', 'string', 'max:120'],
            'dimensions' => ['nullable', 'string', 'max:190'],
            'budget' => ['nullable', 'string', 'max:80'],
            'message' => ['nullable', 'string', 'max:5000'],

            // Memorial-specific details.
            'memorial_type' => ['nullable', 'string', Rule::in(['single', 'double', 'family', 'grave-surround', 'restoration', 'other'])],
            'preferred_design' => ['nullable', 'string', 'max:190'],
            'engraving_requirements' => ['nullable', 'string', 'max:2000'],
            'portrait_required' => ['nullable', 'boolean'],
            'cemetery_location' => ['nullable', 'string', 'max:190'],
            'installation_required' => ['nullable', 'boolean'],

            // Kitchen-specific details.
            'island_required' => ['nullable', 'boolean'],
            'sink_cutout' => ['nullable', 'boolean'],
            'hob_cutout' => ['nullable', 'boolean'],
            'backsplash' => ['nullable', 'boolean'],
            'existing_countertop' => ['nullable', 'boolean'],
            'new_kitchen' => ['nullable', 'boolean'],

            // Uploads — photos and plans/drawings only, never executable.
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'mimes:jpg,jpeg,png,webp,heic,pdf', 'max:10240'],
        ];
    }

    /**
     * Custom attribute names for clearer error messages.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'attachments.*' => 'attachment',
            'whatsapp' => 'WhatsApp number',
            'project_location' => 'project location',
        ];
    }

    /**
     * Whether the request looks like a spam bot submission.
     */
    public function isBot(): bool
    {
        return filled($this->input('website'));
    }

    /**
     * Service-specific detail fields to persist in `details`.
     *
     * @return array<string, mixed>
     */
    public function serviceDetails(): array
    {
        return $this->safe()->only([
            'memorial_type', 'preferred_design', 'engraving_requirements',
            'portrait_required', 'cemetery_location', 'installation_required',
            'island_required', 'sink_cutout', 'hob_cutout', 'backsplash',
            'existing_countertop', 'new_kitchen',
        ]);
    }
}
