<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function flash($msg,$type='success'){ $_SESSION['flash']=['msg'=>$msg,'type'=>$type]; }
function show_flash(){ if(!empty($_SESSION['flash'])){ $f=$_SESSION['flash']; echo '<div class="flash-wrap wrap"><div class="flash '.e($f['type']).'">'.e($f['msg']).'</div></div>'; unset($_SESSION['flash']); } }
function logged_in(){ return !empty($_SESSION['user_id']); }
function is_admin(){ return ($_SESSION['role'] ?? '') === 'admin'; }
function require_login(){ if(!logged_in()){ flash('Inicia sesión para continuar.','info'); header('Location: login.php'); exit; } }
function require_admin(){ if(!is_admin()){ http_response_code(403); exit('Acceso restringido al administrador.'); } }
function csrf_token(){ if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(24)); return $_SESSION['csrf']; }
function csrf_check(){ if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')){ http_response_code(400); exit('Solicitud no válida. Recarga la página e inténtalo de nuevo.'); } }
$CATS = ['figuritas'=>'Figuritas','mochis'=>'Mochis','ropa'=>'Ropa','dulces'=>'Dulces','mas'=>'Más'];
