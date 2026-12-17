<?php
session_start(); date_default_timezone_set('Asia/Jakarta');
$db=__DIR__.'/data'; if(!is_dir($db)) mkdir($db,0750,true);
$pdo=new PDO('sqlite:'.$db.'/bismo.sqlite'); $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$pdo->exec("CREATE TABLE IF NOT EXISTS regs(id INTEGER PRIMARY KEY,code TEXT,leader TEXT,phone TEXT,email TEXT,hike_date TEXT,return_date TEXT,trip_type TEXT,emergency TEXT,notes TEXT,status TEXT DEFAULT 'Menunggu',created TEXT DEFAULT CURRENT_TIMESTAMP)");
$pdo->exec("CREATE TABLE IF NOT EXISTS hikers(id INTEGER PRIMARY KEY,reg_id INTEGER,name TEXT,age INTEGER,gender TEXT)");
$pdo->exec("CREATE TABLE IF NOT EXISTS gear(reg_id INTEGER,item TEXT,checked INTEGER DEFAULT 0)");
$pdo->exec("CREATE TABLE IF NOT EXISTS news(id INTEGER PRIMARY KEY,title TEXT,body TEXT,published INTEGER DEFAULT 1,created TEXT DEFAULT CURRENT_TIMESTAMP)");
$pdo->exec("CREATE TABLE IF NOT EXISTS admins(id INTEGER PRIMARY KEY,username TEXT UNIQUE,hash TEXT)");
if(!$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn()){$s=$pdo->prepare('INSERT INTO admins(username,hash) VALUES(?,?)');$s->execute(['admin',password_hash('GantiPassword!123',PASSWORD_DEFAULT)]);}
function e($x){return htmlspecialchars((string)$x,ENT_QUOTES,'UTF-8');}
function token(){if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(24));return $_SESSION['csrf'];}
function checktoken(){if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){http_response_code(419);exit('Token tidak valid. Muat ulang.');}}
function admin(){return !empty($_SESSION['admin']);}
function needadmin(){if(!admin()){header('Location: admin.php');exit;}}
