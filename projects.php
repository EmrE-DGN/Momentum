<?php
include 'includes/config.php';
include 'includes/functions.php';

checkLogin();
$user_id = $_SESSION['user_id'];
$mesaj = "";

if (isset($_POST['action']) && $_POST['action'] == 'add_project') {
    $ad = trim($_POST['name']);
    $aciklama = trim($_POST['description']);
    $renk = $_POST['color'];

    if ($ad != "") {
        try {
            $sql = "INSERT INTO projects (user_id, name, description, color) VALUES (?, ?, ?, ?)";
            $sorgu = $conn->prepare($sql);
            $sorgu->execute([$user_id, $ad, $aciklama, $renk]);
            $mesaj = "Proje oluşturuldu!";
        } catch (Exception $e) {
            $mesaj = "Hata oluştu.";
        }
    }
}

$sorgu = $conn->prepare("SELECT * FROM projects WHERE user_id = ? ORDER BY created_at DESC");
$sorgu->execute([$user_id]);
$projeler = $sorgu->fetchAll();

include 'includes/header.php';
?>

<div class="content-wrapper fade-in">
    <div class="page-header">
        <div>
            <h1><?php echo __('projects'); ?></h1>
            <p class="subtitle"><?php echo __('subtitle_projects'); ?></p>
        </div>
        <div class="header-actions">
            <button class="btn-primary" onclick="document.getElementById('addProjectModal').classList.add('active')">
                <i class="fa-solid fa-plus"></i> <?php echo __('create_project'); ?>
            </button>
        </div>
    </div>

    <?php if ($mesaj != ""): ?>
        <div class="alert alert-success"><?php echo $mesaj; ?></div>
    <?php endif; ?>

    <div class="projects-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 24px;">
        
        <?php foreach($projeler as $proje): ?>
            <div class="project-card">
                 <div style="width: 100%; height: 6px; background: <?php echo $proje['color']; ?>; position: absolute; top: 0; left: 0;"></div>
                 <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 16px;">
                    <div style="width: 48px; height: 48px; background: <?php echo $proje['color']; ?>20; color: <?php echo $proje['color']; ?>; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                        <i class="fa-solid fa-folder"></i>
                    </div>
                </div>
                <h3 style="font-size: 18px; font-weight: 700; margin-bottom: 8px; color: var(--text-main);"><?php echo e($proje['name']); ?></h3>
                <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 20px; min-height: 40px;"><?php echo e($proje['description']); ?></p>
                
                <?php 
                    $pid = $proje['id'];
                    $sayiSorgusu = $conn->query("SELECT COUNT(*) FROM tasks WHERE project_id = $pid");
                    $gorevSayisi = $sayiSorgusu->fetchColumn(); 
                ?>
                <div style="margin-top: 12px; font-size: 13px; color: var(--text-muted); padding-top: 12px; border-top: 1px solid var(--border-light);">
                    <i class="fa-solid fa-list-check"></i> <?php echo $gorevSayisi; ?> <?php echo __('task_count'); ?>
                </div>
            </div>
        <?php endforeach; ?>

        <div onclick="document.getElementById('addProjectModal').classList.add('active')" style="border: 2px dashed var(--border-light); border-radius: 20px; display: flex; flex-direction: column; align-items: center; justify-content: center; cursor: pointer; min-height: 200px; color: var(--text-light); transition: all 0.2s;">
            <i class="fa-solid fa-plus" style="font-size: 30px; margin-bottom: 10px;"></i>
            <span style="font-weight: 600;"><?php echo __('create_new_project'); ?></span>
        </div>
    </div>
</div>

<div class="modal-overlay" id="addProjectModal">
    <div class="modal">
        <div class="modal-header">
            <h2><?php echo __('create_project'); ?></h2>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="add_project">
            <div class="form-group">
                <label><?php echo __('project_name'); ?></label>
                <input type="text" name="name" class="form-control" required placeholder="">
            </div>
            <div class="form-group">
                <label><?php echo __('description'); ?></label>
                <textarea name="description" class="form-control" rows="3" placeholder=""></textarea>
            </div>
            <div class="form-group">
                <label><?php echo __('color_tag'); ?></label>
                <div style="display: flex; gap: 10px; margin-top: 5px;">
                    <label><input type="radio" name="color" value="#4f46e5" checked> <span style="display:inline-block; width:24px; height:24px; background:#4f46e5; border-radius:50%;"></span></label>
                    <label><input type="radio" name="color" value="#10b981"> <span style="display:inline-block; width:24px; height:24px; background:#10b981; border-radius:50%;"></span></label>
                    <label><input type="radio" name="color" value="#f43f5e"> <span style="display:inline-block; width:24px; height:24px; background:#f43f5e; border-radius:50%;"></span></label>
                    <label><input type="radio" name="color" value="#f59e0b"> <span style="display:inline-block; width:24px; height:24px; background:#f59e0b; border-radius:50%;"></span></label>
                </div>
            </div>
            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="button" class="btn-secondary" style="flex: 1;" onclick="document.getElementById('addProjectModal').classList.remove('active')"><?php echo __('cancel'); ?></button>
                <button type="submit" class="btn-primary" style="flex: 1;"><?php echo __('create'); ?></button>
            </div>
        </form>
    </div>
</div>

<script>
    var buttons = document.querySelectorAll('.close-modal-btn');
    buttons.forEach(function(btn) {
        btn.addEventListener('click', function() {
             var modals = document.querySelectorAll('.modal-overlay');
             modals.forEach(function(m) {
                 m.classList.remove('active');
             });
        });
    });
</script>

<?php include 'includes/footer.php'; ?>
