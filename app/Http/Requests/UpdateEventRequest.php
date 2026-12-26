<?php

namespace App\Http\Requests;

use App\Models\Event;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class UpdateEventRequest extends StoreEventRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Event $event */
        $event = $this->route('event');

        return [
            ...parent::rules(),
            'removeFeaturedImage' => ['nullable', 'boolean'],
            'removeMapImage' => ['nullable', 'boolean'],
            'stands.*.id' => ['nullable', 'integer', Rule::exists('stands', 'id')->where('event_id', $event->id)],
        ];
    }
}
