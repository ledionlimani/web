<?php
require_once __DIR__.'/../config/database.php'; require_once __DIR__.'/../includes/functions.php'; requireLogin();
$id=(int)($_GET['id']??0); $stmt=$pdo->prepare("UPDATE appointments SET status='cancelled' WHERE id=? AND user_id=? AND status='pending'"); $stmt->execute([$id,$_SESSION['user_id']]); flash('info',$stmt->rowCount()?'Termini u anulua.':'Termini nuk mund të anulohet.'); redirect('dashboard.php');
