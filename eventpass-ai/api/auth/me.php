<?php require_once __DIR__ . '/../_init.php'; use App\Services\Api; use App\Services\Auth; Api::json(['user'=>Auth::user()]);
