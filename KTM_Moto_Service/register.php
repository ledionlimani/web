<?php
require_once __DIR__.'/config/database.php'; require_once __DIR__.'/includes/functions.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $phone=trim($_POST['phone']??''); $pass=$_POST['password']??'';
 if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<8) $error='Plotësoni të dhënat saktë. Fjalëkalimi duhet të ketë së paku 8 karaktere.';
 else {
  $check=$pdo->prepare("SELECT id FROM users WHERE email=?"); $check->execute([$email]);
  if($check->fetch()) $error='Ky email është i regjistruar tashmë.';
  else { $stmt=$pdo->prepare("INSERT INTO users(name,email,phone,password,role) VALUES(?,?,?,?, 'client')"); $stmt->execute([$name,$email,$phone,password_hash($pass,PASSWORD_DEFAULT)]); flash('success','Llogaria u krijua. Tani mund të kyçeni.'); redirect('login.php'); }
 }
}
$pageTitle='Regjistrohu'; include __DIR__.'/includes/header.php'; ?>
<div class="auth-wrap"><div class="auth-card"><div class="eyebrow">Bëhu pjesë e jona</div><h2 class="fw-bold">Krijo llogari</h2><p class="text-secondary">Regjistrohu për të rezervuar dhe përcjellë terminet.</p><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post"><div class="mb-3"><label class="form-label">Emri dhe mbiemri</label><input class="form-control" name="name" required></div><div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div><div class="mb-3"><label class="form-label">Telefoni</label><input class="form-control" name="phone"></div><div class="mb-4"><label class="form-label">Fjalëkalimi (minimum 8 karaktere)</label><input class="form-control" type="password" name="password" minlength="8" required></div><button class="btn btn-orange w-100 py-3">Regjistrohu</button></form><p class="text-center mt-4 mb-0 text-secondary">Ke llogari? <a href="login.php" class="text-orange fw-bold">Kyçu</a></p></div></div>
<?php include __DIR__.'/includes/footer.php'; ?>
