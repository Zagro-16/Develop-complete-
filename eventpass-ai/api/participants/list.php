<?php
require_once __DIR__ . '/../_init.php';

use App\Models\Participant;
use App\Services\Api;

$eventId = (int)($_GET['event_id'] ?? 0);
if ($eventId <= 0) {
    Api::json(['error' => 'event_id obbligatorio'], 422);
}
Api::json(['data' => (new Participant())->listByEvent($eventId)]);
