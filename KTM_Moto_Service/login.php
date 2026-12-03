<?php
require_once __DIR__.'/config/database.php'; require_once __DIR__.'/includes/functions.php';
if(isLoggedIn()) redirect(isAdmin()?'admin/dashboard.php':'client/dashboard.php');
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $email=trim($_POST['email']??''); $password=$_POST['password']??'';
 $stmt=$pdo->prepare("SELECT id,name,email,password,role FROM users WHERE email=? LIMIT 1"); $stmt->execute([$email]); $user=$stmt->fetch();
 if($user && password_verify($password,$user['password'])){
  session_regenerate_id(true); $_SESSION['user_id']=$user['id']; $_SESSION['name']=$user['name']; $_SESSION['email']=$user['email']; $_SESSION['role']=$user['role'];
  redirect($user['role']==='admin'?'admin/dashboard.php':'client/dashboard.php');
 } else $error='Emaili ose fjalëkalimi nuk është i saktë.';
}
$pageTitle='Kyçu'; include __DIR__.'/includes/header.php'; ?>
<div class="auth-wrap"><div class="auth-card"><div class="eyebrow">Mirë se u ktheve</div><h2 class="fw-bold mb-2">Kyçu në llogari</h2><p class="text-secondary mb-4">Menaxho terminet dhe shërbimet e tua.</p>
<?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><?php showFlash(); ?>
<form method="post"><div class="mb-3"><label class="form-label">Email adresa</label><input type="email" name="email" class="form-control" required autocomplete="email"></div><div class="mb-4"><label class="form-label">Fjalëkalimi</label><input type="password" name="password" class="form-control" required autocomplete="current-password"></div><button class="btn btn-orange w-100 py-3">Kyçu <i class="bi bi-arrow-right"></i></button></form>
<p class="text-center text-secondary mt-4 mb-0">Nuk ke llogari? <a href="register.php" class="text-orange fw-bold">Regjistrohu</a></p></div></div>
<?php include __DIR__.'/includes/footer.php'; ?>
