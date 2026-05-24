<?php
require_once __DIR__ . '/../_init.php';

use App\Services\Api;
use App\Services\Database;

$data = Api::body();
$code = trim($data['code'] ?? '');
$operatorId = (int)($data['operator_id'] ?? 0);
if ($code === '') Api::json(['error' => 'code obbligatorio'], 422);

$db = Database::connect();
$stmt = $db->prepare('SELECT * FROM qr_codes WHERE code=? LIMIT 1');
$stmt->execute([$code]);
$qr = $stmt->fetch();
if (!$qr) Api::json(['status' => 'invalid', 'color' => 'red']);
if ((int)$qr['is_used'] === 1) Api::json(['status' => 'used', 'color' => 'yellow']);

$db->prepare('UPDATE qr_codes SET is_used=1, updated_at=NOW() WHERE id=?')->execute([$qr['id']]);
$db->prepare("UPDATE participants SET checkin_status='checked_in', updated_at=NOW() WHERE id=?")->execute([$qr['participant_id']]);
$db->prepare('INSERT INTO checkins(participant_id,event_id,operator_id,checked_in_at,result,created_at,updated_at) VALUES(?,?,?,?,?,NOW(),NOW())')
   ->execute([$qr['participant_id'], $qr['event_id'], $operatorId ?: null, date('Y-m-d H:i:s'), 'valid']);

Api::json(['status' => 'valid', 'color' => 'green', 'message' => 'Check-in registrato']);
