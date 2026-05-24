<?php require_once __DIR__ . '/../_init.php'; use App\Services\Api; use App\Models\Event; Api::json(['data'=>(new Event())->list()]);
