<?php require_once __DIR__ . '/../_init.php'; use App\Services\Api; use App\Services\Auth; Auth::logout(); Api::json(['ok'=>true]);
