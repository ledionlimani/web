<?php
require_once __DIR__.'/config/database.php';
$message='';
$count=(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
if($_SERVER['REQUEST_METHOD']==='POST' && $count===0){
 $name=trim($_POST['name']??'Administrator'); $email=trim($_POST['email']??''); $password=$_POST['password']??'';
 if(filter_var($email,FILTER_VALIDATE_EMAIL)&&strlen($password)>=8){
  $st=$pdo->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'admin')");
  $st->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
  $message='Administratori u krijua. Për siguri, fshijeni setup_admin.php nga projekti.';
  $count=1;
 } else $message='Vendosni email valid dhe fjalëkalim me së paku 8 karaktere.';
}
?>
<!doctype html><html lang="sq"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Konfigurimi i administratorit</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/css/style.css" rel="stylesheet"></head><body class="bg-light"><div class="container py-5"><div class="content-card mx-auto" style="max-width:520px"><h2 class="fw-bold">Krijo administratorin</h2><?php if($message): ?><div class="alert alert-info"><?= htmlspecialchars($message) ?></div><?php endif; ?><?php if($count===0): ?><form method="post"><div class="mb-3"><label class="form-label">Emri</label><input class="form-control" name="name" required></div><div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div><div class="mb-3"><label class="form-label">Fjalëkalimi</label><input class="form-control" type="password" name="password" minlength="8" required></div><button class="btn btn-orange">Krijo administratorin</button></form><?php else: ?><p>Administratori është krijuar ose ekziston tashmë.</p><a href="login.php" class="btn btn-orange">Shko te kyçja</a><?php endif; ?></div></div></body></html>
