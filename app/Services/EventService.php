<?php

namespace App\Services;

use App\DTOs\CreateEventDTO;
use App\DTOs\UpdateEventDTO;
use App\Interfaces\EventServiceInterface;
use App\Models\Event;

class EventService implements EventServiceInterface
{
    public function getAllEvents()
    {
        return Event::orderBy('created_at', 'asc')->get();
    }
    public function getEventById(int $id){
        $event = Event::findOrFail($id);
        return $event;
    }
    public function createEvent(CreateEventDTO $dto){
        return Event::Create([
            'title'=>$dto->title,
            'event_date' => $dto->event_date,
            'price' => $dto->price,
            'available_tickets' => $dto->available_tickets,
        ]);
    }
    public function updateEvent(int $id ,UpdateEventDTO $dto){
        $event = Event::findOrFail($id);

        $event->update([
            'title' => $dto->title,
            'event_date' => $dto->event_date,
            'price' => $dto->price,
            'available_tickets' => $dto->available_tickets,
        ]);

        return $event;
    }
    public function deleteEvent(int $id){
        $event = Event::findOrFail($id);
        return $event->delete();
    }
}
