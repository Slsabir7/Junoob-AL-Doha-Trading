<?php
require_once '../includes/db.php';
if(!$isLoggedIn){header('Location: ../login.php');exit;}
$pid=intval($_POST['product_id']??0);
$rating=intval($_POST['rating']??5);
$title=sanitize($_POST['title']??'');
$comment=sanitize($_POST['comment']??'');
if($pid&&$rating>=1&&$rating<=5&&$comment){
  $stmt=$pdo->prepare("INSERT INTO reviews (product_id,user_id,rating,title,comment) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE rating=?,title=?,comment=?");
  $stmt->execute([$pid,$_SESSION['user_id'],$rating,$title,$comment,$rating,$title,$comment]);
}
header("Location: ../product.php?id=$pid");exit;
