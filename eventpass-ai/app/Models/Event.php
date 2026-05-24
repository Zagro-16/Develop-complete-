<?php
namespace App\Models;
class Event extends BaseModel {
  public function list(): array { return $this->db->query('SELECT * FROM events ORDER BY created_at DESC')->fetchAll(); }
  public function create(array $d): int { $q='INSERT INTO events(user_id,category_id,title,description,address,place,map_url,start_date,end_date,start_time,end_time,is_multiday,capacity,status,visibility,is_paid,price,ecm_enabled,ecm_credits,public_slug,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())';
$s=$this->db->prepare($q);$s->execute([$d['user_id'],$d['category_id']??null,$d['title'],$d['description']??null,$d['address']??null,$d['place']??null,$d['map_url']??null,$d['start_date']??null,$d['end_date']??null,$d['start_time']??null,$d['end_time']??null,$d['is_multiday']??0,$d['capacity']??0,$d['status']??'draft',$d['visibility']??'public',$d['is_paid']??0,$d['price']??0,$d['ecm_enabled']??0,$d['ecm_credits']??0,$d['public_slug']??bin2hex(random_bytes(6))]); return (int)$this->db->lastInsertId(); }
}
