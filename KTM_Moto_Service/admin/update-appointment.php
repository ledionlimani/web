<?php
require_once __DIR__.'/../config/database.php'; require_once __DIR__.'/../includes/functions.php'; requireAdmin();
$allowed=['pending','approved','completed','cancelled']; $id=(int)($_POST['id']??0); $status=$_POST['status']??'';
if($id>0 && in_array($status,$allowed,true)){ $stmt=$pdo->prepare("UPDATE appointments SET status=? WHERE id=?"); $stmt->execute([$status,$id]); flash('success','Statusi i terminit u përditësua.'); } else flash('danger','Të dhënat nuk janë valide.');
redirect('dashboard.php');
