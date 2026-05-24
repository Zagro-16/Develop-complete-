<?php
require_once __DIR__ . '/../_init.php';

use App\Services\Api;
use App\Services\Database;

$data = Api::body();
$code = trim($data['code'] ?? '');
if ($code === '') Api::json(['status' => 'invalid', 'message' => 'QR mancante'], 422);

$db = Database::connect();
$stmt = $db->prepare('SELECT q.*, p.first_name, p.last_name, p.email FROM qr_codes q JOIN participants p ON p.id=q.participant_id WHERE q.code=? LIMIT 1');
$stmt->execute([$code]);
$row = $stmt->fetch();
if (!$row) Api::json(['status' => 'invalid', 'color' => 'red', 'message' => 'QR non valido']);
if ((int)$row['is_used'] === 1) Api::json(['status' => 'used', 'color' => 'yellow', 'message' => 'QR già usato', 'participant' => $row]);
Api::json(['status' => 'valid', 'color' => 'green', 'message' => 'QR valido', 'participant' => $row]);
