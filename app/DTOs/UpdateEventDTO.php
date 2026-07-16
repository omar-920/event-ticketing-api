<?php

namespace App\DTOs;

use App\Http\Requests\UpdateEventRequest;

class UpdateEventDTO
{
    public function __construct(
        public ?string $title,
        public ?string $event_date,
        public ?float $price,
        public ?int $available_tickets,
    ) {}

    public static function fromRequest(UpdateEventRequest $request): self
    {
        return new self(
            title: $request->validated('title') ?? null,
            event_date: $request->validated('event_date') ?? null,
            price: $request->has('price') ? (float) $request->validated('price') : null,
            available_tickets: $request->has('available_tickets') ? (int) $request->validated('available_tickets') : null,
        );
    }
}
