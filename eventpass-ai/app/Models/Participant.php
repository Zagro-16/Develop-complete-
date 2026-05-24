<?php
namespace App\Models;

class Participant extends BaseModel
{
    public function create(array $d): int
    {
        $stmt = $this->db->prepare('INSERT INTO participants(event_id,first_name,last_name,email,phone,company,profession,notes,privacy_consent,payment_status,checkin_status,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())');
        $stmt->execute([
            $d['event_id'], $d['first_name'], $d['last_name'], $d['email'],
            $d['phone'] ?? null, $d['company'] ?? null, $d['profession'] ?? null,
            $d['notes'] ?? null, (int)($d['privacy_consent'] ?? 0),
            $d['payment_status'] ?? 'free', 'pending'
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT p.*, e.title event_title FROM participants p JOIN events e ON e.id=p.event_id WHERE p.id=? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function listByEvent(int $eventId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM participants WHERE event_id=? ORDER BY created_at DESC');
        $stmt->execute([$eventId]);
        return $stmt->fetchAll();
    }
}
