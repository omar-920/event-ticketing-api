<?php

namespace App\DTOs;

use App\Http\Requests\StoreEventRequest;

readonly class CreateEventDTO
{
    public function __construct (
        public string $title,
        public string $event_date,
        public float $price,
        public int $available_tickets,
    )
    {}

    public static function fromRequest(StoreEventRequest $request): CreateEventDTO{
        return new self(
            title: $request->title,
            event_date: $request->event_date,
            price: $request->price,
            available_tickets: $request->available_tickets,
        );
    }
}
