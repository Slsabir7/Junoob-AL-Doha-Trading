<?php
session_start(); require_once '../../includes/db.php';
header('Content-Type: application/json');
if(!isset($_SESSION['admin_id'])){echo json_encode(['success'=>false,'message'=>'Not authorized']);exit;}
$data=json_decode(file_get_contents('php://input'),true);
$pwd=$data['password']??'';
if(strlen($pwd)<6){echo json_encode(['success'=>false,'message'=>'Password too short']);exit;}
$hash=password_hash($pwd,PASSWORD_DEFAULT);
$pdo->prepare("UPDATE admin SET password=? WHERE id=?")->execute([$hash,$_SESSION['admin_id']]);
echo json_encode(['success'=>true]);
