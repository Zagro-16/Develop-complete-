<?php
require_once __DIR__ . '/../_init.php';
use App\Models\User; use App\Services\Api; use App\Services\Auth;
$data=Api::body(); $u=(new User())->findByEmail(filter_var($data['email']??'', FILTER_SANITIZE_EMAIL));
if(!$u || !password_verify($data['password']??'', $u['password'])) Api::json(['error'=>'Credenziali non valide'],401);
Auth::login(['id'=>$u['id'],'email'=>$u['email'],'role'=>$u['role_name']]); Api::json(['ok'=>true,'user'=>Auth::user()]);
