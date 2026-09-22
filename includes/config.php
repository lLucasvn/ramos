<?php
session_start();
const DB_HOST='127.0.0.1'; const DB_NAME='kiluamod'; const DB_USER='root'; const DB_PASS='';
const SITE_NAME='Kiluamod';
try { $pdo=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]); } catch(Throwable $e) { http_response_code(503); exit('Database connection unavailable. Configure includes/config.php.'); }
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function csrf(){ if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(){ if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){http_response_code(419);exit('Invalid request token.');} }
function slugify($s){$s=strtolower(trim($s));$s=preg_replace('/[^a-z0-9]+/','-',iconv('UTF-8','ASCII//TRANSLIT',$s));return trim($s,'-')?:'app-'.bin2hex(random_bytes(3));}
function admin(){return !empty($_SESSION['admin_id']);}
function require_admin(){if(!admin()){header('Location: /admin/login.php');exit;}}
function flash($message,$type='success'){$_SESSION['flash']=[$message,$type];}
function take_flash(){ $f=$_SESSION['flash']??null; unset($_SESSION['flash']); return $f; }
function unique_slug($base,$id=0){global $pdo;$s=slugify($base);$q=$pdo->prepare('SELECT id FROM apps WHERE slug=? AND id<>?');$q->execute([$s,$id]);return $q->fetch() ? $s.'-'.bin2hex(random_bytes(2)) : $s;}
function upload_image($field,$old=null){if(empty($_FILES[$field]['name']))return $old;if($_FILES[$field]['error']!==UPLOAD_ERR_OK||$_FILES[$field]['size']>4*1024*1024)throw new Exception('Invalid image upload.');$finfo=new finfo(FILEINFO_MIME_TYPE);$mime=$finfo->file($_FILES[$field]['tmp_name']);$ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;if(!$ext)throw new Exception('Only JPG, PNG, or WEBP images are allowed.');if(!is_dir(__DIR__.'/../uploads'))mkdir(__DIR__.'/../uploads',0755,true);$name=bin2hex(random_bytes(12)).'.'.$ext;move_uploaded_file($_FILES[$field]['tmp_name'],__DIR__.'/../uploads/'.$name);return '/uploads/'.$name;}
function ad_code($placement='download'){global $pdo;$q=$pdo->prepare('SELECT code FROM ads WHERE enabled=1 AND placement=? ORDER BY id DESC LIMIT 1');$q->execute([$placement]);return $q->fetchColumn() ?: '';}
