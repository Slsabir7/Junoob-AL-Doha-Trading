<?php
require_once '../includes/db.php';
header('Content-Type: application/json');
if($_SERVER['REQUEST_METHOD']!=='POST'){echo json_encode(['success'=>false,'message'=>'Method not allowed']);exit;}
if(!$isLoggedIn){echo json_encode(['success'=>false,'message'=>'Please login first']);exit;}
$cart = json_decode($_POST['cart']??'[]',true);
if(empty($cart)){echo json_encode(['success'=>false,'message'=>'Cart is empty']);exit;}
$name=sanitize($_POST['shipping_name']??'');
$phone=sanitize($_POST['shipping_phone']??'');
$address=sanitize($_POST['shipping_address']??'');
$city=sanitize($_POST['shipping_city']??'');
$payment=sanitize($_POST['payment_method']??'cod');
$notes=sanitize($_POST['notes']??'');
$subtotal=floatval($_POST['subtotal']??0);
$shipping=floatval($_POST['shipping']??10);
$discount=floatval($_POST['discount']??0);
$total=floatval($_POST['total']??0);
if(!$name||!$phone||!$address){echo json_encode(['success'=>false,'message'=>'Please fill all required fields']);exit;}
try{
  $pdo->beginTransaction();
  $orderNum=generateOrderNumber();
  $stmt=$pdo->prepare("INSERT INTO orders (user_id,order_number,total_price,discount,shipping_fee,final_price,payment_method,shipping_name,shipping_phone,shipping_address,shipping_city,notes) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
  $stmt->execute([$_SESSION['user_id'],$orderNum,$subtotal,$discount,$shipping,$total,$payment,$name,$phone,$address,$city,$notes]);
  $orderId=$pdo->lastInsertId();
  $itemStmt=$pdo->prepare("INSERT INTO order_items (order_id,product_id,product_name,product_image,quantity,unit_price,total_price) VALUES (?,?,?,?,?,?,?)");
  foreach($cart as $item){
    $prod=$pdo->prepare("SELECT name,image,price,sale_price FROM products WHERE id=?");
    $prod->execute([$item['id']]); $prod=$prod->fetch();
    $unitPrice=$prod?($prod['sale_price']??$prod['price']):$item['price'];
    $itemStmt->execute([$orderId,$item['id'],$item['name'],$item['image']??'',$item['qty'],$unitPrice,$unitPrice*$item['qty']]);
  }
  $pdo->commit();
  echo json_encode(['success'=>true,'order_id'=>$orderId,'order_number'=>$orderNum]);
}catch(Exception $e){
  $pdo->rollBack();
  echo json_encode(['success'=>false,'message'=>'Order failed: '.$e->getMessage()]);
}
