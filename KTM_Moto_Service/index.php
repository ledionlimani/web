<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Ballina';
$services = $pdo->query("SELECT * FROM services WHERE active=1 ORDER BY id ASC LIMIT 3")->fetchAll();
$slides = [
 ['tag'=>'SERVISIM PROFESIONAL','title'=>'FUQI PËR ÇDO RRUGË.','text'=>'Kontroll, mirëmbajtje dhe riparime të motoçikletës me kujdes në çdo detaj.','image'=>'https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=2000&q=90'],
 ['tag'=>'SIGURI NË ÇDO UDHËTIM','title'=>'MOS E LË PAS DORE MIRËMBAJTJEN.','text'=>'Përgatite motorin për sezonin e ri me kontroll të plotë dhe shërbime të besueshme.','image'=>'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?auto=format&fit=crop&w=2000&q=90'],
 ['tag'=>'PËRKUSHTIM DHE EKSPERTIZË','title'=>'MOTORI YT. STANDARDET TONA.','text'=>'Nga servisi periodik deri te diagnostikimi, jemi këtu për motorin tënd.','image'=>'https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?auto=format&fit=crop&w=2000&q=90']
];
include __DIR__ . '/includes/header.php';
?>
<section id="heroSlider" class="carousel slide hero-carousel" data-bs-ride="carousel" data-bs-interval="5500">
 <div class="carousel-indicators">
  <?php for($i=0; $i<count($slides); $i++): ?>
   <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="<?= $i ?>" class="<?= $i===0?'active':'' ?>" aria-label="Sllajdi <?= $i+1 ?>"></button>
  <?php endfor; ?>
 </div>
 <div class="carousel-inner">
  <?php foreach($slides as $i=>$slide): ?>
  <div class="carousel-item <?= $i===0?'active':'' ?>" style="background-image:linear-gradient(90deg,rgba(5,6,8,.96),rgba(5,6,8,.76) 48%,rgba(5,6,8,.25)),url('<?= e($slide['image']) ?>')">
   <div class="container"><div class="hero-content"><div class="eyebrow mb-3"><?= e($slide['tag']) ?></div><h1><?= e($slide['title']) ?></h1><p><?= e($slide['text']) ?></p><div class="d-flex flex-wrap gap-3 mt-4"><a class="btn btn-orange btn-lg" href="login.php">Rezervo termin <i class="bi bi-arrow-up-right"></i></a><a class="btn btn-outline-light btn-lg" href="services.php">Shiko shërbimet</a></div></div></div>
  </div>
  <?php endforeach; ?>
 </div>
 <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span><span class="visually-hidden">Prapa</span></button>
 <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next"><span class="carousel-control-next-icon"></span><span class="visually-hidden">Para</span></button>
</section>

<section class="quick-strip"><div class="container"><div class="row g-3">
 <div class="col-md-4"><div class="quick-item"><i class="bi bi-wrench-adjustable-circle"></i><div><b>Servis i specializuar</b><span>Kujdes për çdo komponent</span></div></div></div>
 <div class="col-md-4"><div class="quick-item"><i class="bi bi-shield-check"></i><div><b>Siguria në plan të parë</b><span>Kontrolle të kujdesshme</span></div></div></div>
 <div class="col-md-4"><div class="quick-item"><i class="bi bi-calendar2-check"></i><div><b>Rezervim i lehtë</b><span>Menaxho terminet online</span></div></div></div>
</div></div></section>

<section class="section-space"><div class="container">
 <div class="row align-items-end mb-4"><div class="col-md-8"><div class="eyebrow">Çfarë ofrojmë</div><h2 class="section-title display-4">SHËRBIME QË MBAJNË MOTORIN NË FORMË.</h2><p class="section-lead mb-0">Zgjidhje praktike për mirëmbajtjen dhe performancën e motoçikletës.</p></div><div class="col-md-4 text-md-end mt-3"><a href="services.php" class="text-orange fw-bold text-decoration-none">Të gjitha shërbimet <i class="bi bi-arrow-right"></i></a></div></div>
 <div class="row g-4"><?php foreach($services as $s): ?><div class="col-md-4"><div class="service-card"><div class="service-icon"><i class="bi <?= e($s['icon']) ?>"></i></div><h4><?= e($s['name']) ?></h4><p><?= e($s['description']) ?></p><div class="d-flex justify-content-between align-items-center mt-3"><span class="text-orange fw-bold"><?= number_format((float)$s['price'],2) ?> €</span><a href="login.php" class="stretched-link text-decoration-none text-light small">Rezervo <i class="bi bi-arrow-up-right text-orange"></i></a></div></div></div><?php endforeach; ?></div>
</div></section>

<section class="dark-band section-space"><div class="container"><div class="row align-items-center g-5"><div class="col-lg-7"><div class="eyebrow">Pse të na zgjedhësh</div><h2 class="section-title display-4">PËRKUSHTIM NË ÇDO DETAJ.</h2><p class="mt-3">Nga kontrolli rutinor deri te riparimet më të ndërlikuara, ekipi ynë punon me kujdes dhe transparencë. Qëllimi ynë është i thjeshtë: motoçikleta jote të jetë në gjendjen më të mirë.</p><a href="about.php" class="btn btn-orange mt-3">Mëso më shumë</a></div><div class="col-lg-5"><div class="row g-3">
<?php $features=[['01','Diagnostikim','Kontroll i detajuar i motorit.'],['02','Ekspertizë','Punë e kujdesshme dhe profesionale.'],['03','Transparencë','Informim para çdo ndërhyrjeje.'],['04','Besueshmëri','Kujdes për çdo motoçikletë.']]; ?>
<?php for($i=0;$i<count($features);$i++): ?><div class="col-6"><div class="feature-card"><div class="stat-number"><?= e($features[$i][0]) ?></div><b><?= e($features[$i][1]) ?></b><p class="small mb-0"><?= e($features[$i][2]) ?></p></div></div><?php endfor; ?>
</div></div></div></div></section>

<section class="section-space"><div class="container"><div class="row align-items-center g-5"><div class="col-lg-6"><div class="eyebrow">Proces i thjeshtë</div><h2 class="section-title display-4">TRE HAPA DERI TE SERVISI.</h2><p class="section-lead">Rezervimi online të ndihmon të dërgosh kërkesën dhe të përcjellësh statusin pa pasur nevojë të telefonosh.</p><a href="register.php" class="btn btn-orange mt-2">Krijo llogari</a></div><div class="col-lg-6"><div class="steps-list"><div class="step-row"><span>01</span><div><b>Krijo llogarinë</b><p>Regjistrohu si klient në pak hapa.</p></div></div><div class="step-row"><span>02</span><div><b>Zgjidh shërbimin</b><p>Përcakto datën dhe orën që të përshtatet.</p></div></div><div class="step-row"><span>03</span><div><b>Përcille rezervimin</b><p>Shiko në panel nëse termini është aprovuar.</p></div></div></div></div></div></div></section>
<section class="cta-panel"><div class="container text-center"><div class="eyebrow">Gati për rrugën?</div><h2 class="section-title display-3">MOTORI YT ËSHTË NË DUAR TË MIRA.</h2><p class="text-white-50">Cakto terminin dhe ne kujdesemi për pjesën tjetër.</p><a href="login.php" class="btn btn-orange btn-lg">Rezervo termin <i class="bi bi-arrow-right"></i></a></div></section>
<?php include __DIR__ . '/includes/footer.php'; ?>
