<?php
namespace App\Services;
class Auth {
  public static function user(): ?array { return $_SESSION['user'] ?? null; }
  public static function login(array $user): void { $_SESSION['user']=$user; }
  public static function logout(): void { session_destroy(); }
  public static function csrf(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
  public static function verifyCsrf(?string $token): bool { return hash_equals($_SESSION['csrf']??'', $token??''); }
}
