<?php
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../includes/functions.php';
requireAdmin();

if($_SERVER['REQUEST_METHOD']==='POST'){
    $action=$_POST['action']??'';
    if($action==='save'){
        $id=(int)($_POST['id']??0);
        $name=trim($_POST['name']??''); $description=trim($_POST['description']??'');
        $price=(float)($_POST['price']??0); $icon=trim($_POST['icon']??'bi-wrench-adjustable');
        if($name==='' || $price<0){ flash('danger','Plotësoni emrin dhe çmimin në mënyrë të saktë.'); redirect('services.php'.($id?'?edit='.$id:'')); }
        if($id>0){
            $stmt=$pdo->prepare("UPDATE services SET name=?,description=?,price=?,icon=?,active=1 WHERE id=?");
            $stmt->execute([$name,$description,$price,$icon,$id]); flash('success','Shërbimi u përditësua me sukses.');
        } else {
            $stmt=$pdo->prepare("INSERT INTO services(name,description,price,icon,active) VALUES(?,?,?,?,1)");
            $stmt->execute([$name,$description,$price,$icon]); flash('success','Shërbimi u shtua me sukses.');
        }
        redirect('services.php');
    }
    if($action==='delete'){
        $id=(int)($_POST['id']??0);
        // Soft delete ruan lidhjet me rezervimet ekzistuese.
        $stmt=$pdo->prepare("UPDATE services SET active=0 WHERE id=?");
        $stmt->execute([$id]); flash('success','Shërbimi u çaktivizua.');
        redirect('services.php');
    }
    if($action==='restore'){
        $id=(int)($_POST['id']??0); $stmt=$pdo->prepare("UPDATE services SET active=1 WHERE id=?");
        $stmt->execute([$id]); flash('success','Shërbimi u aktivizua përsëri.'); redirect('services.php');
    }
}
$editId=(int)($_GET['edit']??0); $editing=null;
if($editId){$stmt=$pdo->prepare("SELECT * FROM services WHERE id=?");$stmt->execute([$editId]);$editing=$stmt->fetch();}
$services=$pdo->query("SELECT * FROM services ORDER BY active DESC,name ASC")->fetchAll();
$pageTitle='Menaxho shërbimet'; $assetPrefix='../'; include __DIR__.'/../includes/header.php';
?>
<section class="dashboard-shell"><div class="container">
 <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3"><div><div class="eyebrow">Paneli administrativ</div><h1 class="fw-bold">Menaxhimi i shërbimeve</h1><p class="text-secondary mb-0">Shto, ndrysho, aktivizo ose çaktivizo shërbimet e servisit.</p></div><a href="dashboard.php" class="btn btn-outline-light"> <i class="bi bi-arrow-left"></i> Dashboard</a></div>
 <?php showFlash(); ?>
 <div class="row g-4"><div class="col-lg-4"><div class="content-card"><div class="eyebrow"><?= $editing?'Përditësim':'Krijim i ri' ?></div><h4 class="fw-bold mb-3"><?= $editing?'Ndrysho shërbimin':'Shto shërbim të ri' ?></h4>
 <form method="post" id="serviceForm"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)($editing['id']??0) ?>">
 <div class="mb-3"><label class="form-label">Emri i shërbimit</label><input name="name" class="form-control" maxlength="120" required value="<?= e($editing['name']??'') ?>" placeholder="p.sh. Servis periodik"></div>
 <div class="mb-3"><label class="form-label">Përshkrimi</label><textarea name="description" class="form-control" rows="4" maxlength="500" placeholder="Përshkruaj shërbimin..."><?= e($editing['description']??'') ?></textarea><div class="small text-secondary text-end"><span id="descriptionCount">0</span>/500</div></div>
 <div class="mb-3"><label class="form-label">Çmimi (€)</label><input type="number" name="price" class="form-control" min="0" step="0.01" required value="<?= e($editing['price']??'') ?>"></div>
 <div class="mb-4"><label class="form-label">Ikona Bootstrap</label><select name="icon" class="form-select"><?php foreach(['bi-wrench-adjustable'=>'Vegla','bi-tools'=>'Servis','bi-cpu'=>'Diagnostikim','bi-disc'=>'Frena','bi-shield-check'=>'Siguri','bi-gear'=>'Transmision'] as $key=>$label): ?><option value="<?= e($key) ?>" <?= ($editing['icon']??'bi-wrench-adjustable')===$key?'selected':'' ?>><?= e($label) ?></option><?php endforeach; ?></select></div>
 <button class="btn btn-orange w-100"><?= $editing?'Ruaj ndryshimet':'Shto shërbimin' ?></button><?php if($editing): ?><a href="services.php" class="btn btn-light w-100 mt-2">Anulo ndryshimin</a><?php endif; ?></form></div></div>
 <div class="col-lg-8"><div class="content-card"><div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><h4 class="fw-bold mb-0">Lista e shërbimeve</h4><input type="search" id="serviceSearch" class="form-control" style="max-width:240px" placeholder="Kërko shërbim..."></div>
 <div class="table-responsive"><table class="table align-middle" id="servicesTable"><thead><tr><th>Shërbimi</th><th>Çmimi</th><th>Statusi</th><th>Veprimet</th></tr></thead><tbody>
 <?php foreach($services as $s): ?><tr><td><div class="d-flex align-items-center gap-2"><span class="service-icon mb-0" style="width:38px;height:38px;font-size:1rem"><i class="bi <?= e($s['icon']) ?>"></i></span><div><b><?= e($s['name']) ?></b><div class="small text-secondary"><?= e($s['description']) ?></div></div></div></td><td><?= number_format((float)$s['price'],2) ?> €</td><td><?= $s['active']?'<span class="badge badge-approved">Aktiv</span>':'<span class="badge badge-pending">Joaktiv</span>' ?></td><td><div class="d-flex gap-2"><a class="btn btn-sm btn-outline-light" href="services.php?edit=<?= (int)$s['id'] ?>" title="Ndrysho"><i class="bi bi-pencil"></i></a>
 <?php if($s['active']): ?><form method="post"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$s['id'] ?>"><button class="btn btn-sm btn-outline-danger" data-confirm="A dëshironi ta çaktivizoni këtë shërbim?" title="Çaktivizo"><i class="bi bi-trash"></i></button></form>
 <?php else: ?><form method="post"><input type="hidden" name="action" value="restore"><input type="hidden" name="id" value="<?= (int)$s['id'] ?>"><button class="btn btn-sm btn-outline-success" title="Aktivizo"><i class="bi bi-arrow-counterclockwise"></i></button></form><?php endif; ?></div></td></tr><?php endforeach; ?>
 <?php if(!$services): ?><tr><td colspan="4" class="empty-state">Nuk ka shërbime të regjistruara.</td></tr><?php endif; ?>
 </tbody></table></div></div></div></div>
</div></section>
<?php include __DIR__.'/../includes/footer.php'; ?>
