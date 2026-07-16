<?php

namespace App\Interfaces;

use App\DTOs\CreateEventDTO;
use App\DTOs\UpdateEventDTO;

interface EventServiceInterface
{
    public function getAllEvents();
    public function getEventById(int $id);
    public function createEvent(CreateEventDTO $dto);
    public function updateEvent(int $id, UpdateEventDTO $dto);
    public function deleteEvent(int $id);
}
