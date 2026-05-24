<?php
require_once __DIR__ . '/../_init.php';

use App\Models\Participant;
use App\Services\Api;
use App\Services\Database;
use App\Services\PdfService;
use App\Services\QrService;

$data = Api::body();
foreach (['event_id', 'first_name', 'last_name', 'email', 'privacy_consent'] as $required) {
    if (empty($data[$required])) {
        Api::json(['error' => "Campo obbligatorio: {$required}"], 422);
    }
}

$email = filter_var($data['email'], FILTER_VALIDATE_EMAIL);
if (!$email) {
    Api::json(['error' => 'Email non valida'], 422);
}

$participantModel = new Participant();
$participantId = $participantModel->create([
    'event_id' => (int)$data['event_id'],
    'first_name' => trim($data['first_name']),
    'last_name' => trim($data['last_name']),
    'email' => $email,
    'phone' => trim($data['phone'] ?? ''),
    'company' => trim($data['company'] ?? ''),
    'profession' => trim($data['profession'] ?? ''),
    'notes' => trim($data['notes'] ?? ''),
    'privacy_consent' => 1,
    'payment_status' => !empty($data['is_paid']) ? 'pending' : 'free',
]);

$participant = $participantModel->find($participantId);
$code = hash('sha256', $participantId . '|' . $participant['event_id'] . '|' . microtime(true));
$qrRelPath = 'storage/qrcodes/' . $code . '.png';
$qrAbsPath = dirname(__DIR__, 2) . '/' . $qrRelPath;
if (!is_dir(dirname($qrAbsPath))) {
    mkdir(dirname($qrAbsPath), 0775, true);
}
QrService::generate($code, $qrAbsPath);

$db = Database::connect();
$stmt = $db->prepare('INSERT INTO qr_codes(participant_id,event_id,code,image_path,is_used,created_at,updated_at) VALUES(?,?,?,?,0,NOW(),NOW())');
$stmt->execute([$participantId, $participant['event_id'], $code, $qrRelPath]);

$ticketRelPath = 'storage/tickets/ticket_' . $participantId . '.pdf';
$ticketAbsPath = dirname(__DIR__, 2) . '/' . $ticketRelPath;
if (!is_dir(dirname($ticketAbsPath))) {
    mkdir(dirname($ticketAbsPath), 0775, true);
}
PdfService::generateTicket($participant, $qrRelPath, $ticketAbsPath);

$db->prepare('INSERT INTO tickets(participant_id,event_id,type,price,pdf_path,created_at,updated_at) VALUES(?,?,?,?,?,NOW(),NOW())')
   ->execute([$participantId, $participant['event_id'], $data['ticket_type'] ?? 'Gratuito', $data['price'] ?? 0, $ticketRelPath]);

Api::json([
    'ok' => true,
    'participant_id' => $participantId,
    'qr_code' => $code,
    'qr_image' => $qrRelPath,
    'ticket_pdf' => $ticketRelPath
], 201);
