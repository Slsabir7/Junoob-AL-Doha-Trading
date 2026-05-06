<?php
if(session_status()===PHP_SESSION_NONE) session_start();

define('DB_HOST','localhost');
define('DB_USER','root');
define('DB_PASS','');
define('DB_NAME','junoob_store');
define('SITE_URL','http://localhost/junoob-store');
define('SITE_NAME','Junoob AL Doha Trading');
define('CURRENCY','QAR');
define('CURRENCY_SYMBOL','ر.ق');
define('WHATSAPP','97455123456');

try {
  $pdo = new PDO(
    "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4",
    DB_USER, DB_PASS,
    [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]
  );
} catch(PDOException $e) {
  die('<div style="font-family:sans-serif;padding:40px;text-align:center;"><h2>⚠️ Database Connection Failed</h2><p>Please make sure MySQL is running and the database is imported.</p><p style="color:red;">'.$e->getMessage().'</p></div>');
}

function getSetting($pdo,$key){static $cache=[];if(!isset($cache[$key])){$s=$pdo->prepare("SELECT setting_value FROM settings WHERE setting_key=?");$s->execute([$key]);$r=$s->fetch();$cache[$key]=$r?$r['setting_value']:null;}return $cache[$key];}
function sanitize($i){return htmlspecialchars(strip_tags(trim($i)),ENT_QUOTES,'UTF-8');}
function formatPrice($p){return CURRENCY_SYMBOL.' '.number_format($p,2);}
function generateOrderNumber(){return 'JND-'.strtoupper(substr(uniqid(),5)).'-'.rand(100,999);}
function uploadImage($file,$folder='products'){
  $allowed=['jpg','jpeg','png','webp','gif'];
  $ext=strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));
  if(!in_array($ext,$allowed)||$file['error']!==0) return false;
  if($file['size']>5*1024*1024) return false;
  $filename=uniqid().'_'.time().'.'.$ext;
  $dir=dirname(__DIR__).'/uploads/'.$folder.'/';
  if(!is_dir($dir)) mkdir($dir,0755,true);
  if(move_uploaded_file($file['tmp_name'],$dir.$filename)) return 'uploads/'.$folder.'/'.$filename;
  return false;
}
function redirect($url){header("Location: $url");exit;}

$isLoggedIn=isset($_SESSION['user_id']);
$userName=$_SESSION['user_name']??'';
