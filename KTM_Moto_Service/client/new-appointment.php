<?php
require_once __DIR__.'/../config/database.php'; require_once __DIR__.'/../includes/functions.php'; requireLogin(); if(isAdmin()) redirect('../admin/dashboard.php');
$services=$pdo->query("SELECT id,name,price FROM services WHERE active=1 ORDER BY name")->fetchAll(); $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $sid=(int)($_POST['service_id']??0); $date=$_POST['appointment_date']??''; $time=$_POST['appointment_time']??''; $notes=trim($_POST['notes']??'');
 $valid=$pdo->prepare("SELECT id FROM services WHERE id=? AND active=1"); $valid->execute([$sid]);
 if(!$valid->fetch()||$date<date('Y-m-d')||!preg_match('/^\d{2}:\d{2}$/',$time)) $error='Kontrolloni shërbimin, datën dhe orën e zgjedhur.';
 else { $stmt=$pdo->prepare("INSERT INTO appointments(user_id,service_id,appointment_date,appointment_time,notes) VALUES(?,?,?,?,?)"); $stmt->execute([$_SESSION['user_id'],$sid,$date,$time,$notes]); flash('success','Kërkesa për termin u dërgua me sukses.'); redirect('dashboard.php'); }
}
$pageTitle='Rezervo termin'; $assetPrefix='../'; include __DIR__.'/../includes/header.php'; ?>
<section class="dashboard-shell"><div class="container"><div class="content-card mx-auto" style="max-width:720px"><div class="eyebrow">Rezervim online</div><h2 class="fw-bold mb-4">Kërko termin</h2><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post"><div class="mb-3"><label class="form-label">Shërbimi</label><select name="service_id" class="form-select" required><option value="">Zgjidh shërbimin</option><?php foreach($services as $s): ?><option value="<?= (int)$s['id'] ?>"><?= e($s['name']) ?> — <?= number_format((float)$s['price'],2) ?> €</option><?php endforeach; ?></select></div><div class="row"><div class="col-md-6 mb-3"><label class="form-label">Data</label><input type="date" name="appointment_date" min="<?= date('Y-m-d') ?>" class="form-control" required></div><div class="col-md-6 mb-3"><label class="form-label">Ora e preferuar</label><input type="time" name="appointment_time" class="form-control" required></div></div><div class="mb-4"><label class="form-label">Shënime shtesë</label><textarea name="notes" class="form-control" rows="4" placeholder="Shkruaj modelin e motorit ose problemin..."></textarea></div><button class="btn btn-orange">Dërgo kërkesën</button> <a href="dashboard.php" class="btn btn-light">Kthehu</a></form></div></div></section>
<?php include __DIR__.'/../includes/footer.php'; ?>
