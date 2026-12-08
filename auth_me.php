<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config/auth.php';

$u = auth_user();
if(!$u) json_out(["ok"=>false, "user"=>null], 200);
json_out(["ok"=>true, "user"=>$u]);
