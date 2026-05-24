<?php
namespace App\Models;
use App\Services\Database;
use PDO;
class BaseModel { protected PDO $db; public function __construct(){ $this->db=Database::connect(); } }
