<?php
namespace App\Models;
class User extends BaseModel {
  public function findByEmail(string $email): ?array { $s=$this->db->prepare('SELECT u.*, r.name role_name FROM users u LEFT JOIN roles r ON r.id=u.role_id WHERE email=? LIMIT 1'); $s->execute([$email]); return $s->fetch()?:null; }
}
