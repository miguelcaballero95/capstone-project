<?php

namespace App\Http\Requests;

use App\EventCategory;
use App\Models\Event;
use App\OntarioCity;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Event::class) ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'city' => ['required', Rule::enum(OntarioCity::class)],
            'startDate' => ['required', 'date'],
            'endDate' => ['required', 'date', 'after_or_equal:startDate'],
            'category' => ['required', Rule::enum(EventCategory::class)],
            'description' => ['nullable', 'string'],
            'featuredImage' => ['nullable', 'image', 'max:2048'],
            'mapImage' => ['nullable', 'image', 'max:2048'],
            'stands' => ['nullable', 'array'],
            'stands.*.label' => ['required_with:stands', 'string', 'max:100'],
            'stands.*.size' => ['nullable', 'string', 'max:100'],
            'stands.*.description' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'stands.*.label' => 'stand label',
            'stands.*.size' => 'stand size',
            'stands.*.description' => 'stand description',
        ];
    }
}
