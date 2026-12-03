<?php
require_once __DIR__.'/config/database.php'; require_once __DIR__.'/includes/functions.php';
$pageTitle='Shërbimet'; $services=$pdo->query("SELECT * FROM services WHERE active=1 ORDER BY name")->fetchAll();
include __DIR__.'/includes/header.php'; ?>
<section class="page-hero"><div class="container"><div class="eyebrow">Kujdes për motorin tënd</div><h1 class="display-4">Shërbimet tona</h1><p class="text-white-50 mb-0">Zgjidh shërbimin që i përshtatet nevojave të motoçikletës.</p></div></section>
<section class="section-space"><div class="container"><div class="row g-4"><?php foreach($services as $s): ?><div class="col-md-6 col-lg-4"><div class="service-card"><div class="service-icon"><i class="bi <?= e($s['icon']) ?>"></i></div><h4><?= e($s['name']) ?></h4><p class="text-secondary"><?= e($s['description']) ?></p><div class="fw-bold text-orange"><?= number_format((float)$s['price'],2) ?> €</div></div></div><?php endforeach; ?></div><div class="text-center mt-5"><a class="btn btn-orange btn-lg" href="login.php">Rezervo termin</a></div></div></section>
<?php include __DIR__.'/includes/footer.php'; ?>
