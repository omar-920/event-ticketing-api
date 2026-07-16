<?php

namespace App\Http\Controllers;

use App\DTOs\CreateEventDTO;
use App\DTOs\UpdateEventDTO;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Services\EventService;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function __construct(
        private readonly EventService $eventService
    )
    {}

    public function index()
    {
        return response()->json($this->eventService->getAllEvents());
    }

    public function show(int $id)
    {
        return response()->json($this->eventService->getEventById($id));
    }
    public function store(StoreEventRequest $request)
    {
        $dto = CreateEventDTO::fromRequest($request);
        $event = $this->eventService->createEvent($dto);
        return response()->json($event, 201);
    }
    public function update(int $id, UpdateEventRequest $request)
    {
        $dto = UpdateEventDTO::fromRequest($request);
        $event = $this->eventService->updateEvent($id, $dto);
        return response()->json($event,201);
    }
    public function destroy(int $id)
    {
        $this->eventService->deleteEvent($id);
        return response()->json("deleted!!!",204);
    }

}
