<?php
include 'includes/config.php';
include 'includes/functions.php';

checkLogin();

$user_id = $_SESSION['user_id'];
$mesaj = "";
$mesajTuru = "";

if (isset($_SESSION['flash_mesaj'])) {
    $mesaj = $_SESSION['flash_mesaj'];
    $mesajTuru = $_SESSION['flash_tur'];
    unset($_SESSION['flash_mesaj']);
    unset($_SESSION['flash_tur']);
}

if (isset($_POST['action']) && $_POST['action'] == 'add_task') {
    $baslik = trim($_POST['title']);
    $aciklama = trim($_POST['description']);
    $kategori = $_POST['category'];
    $oncelik = $_POST['priority'];
    $tarih = $_POST['due_date'];
    $proje_id = isset($_POST['project_id']) && $_POST['project_id'] != '' ? $_POST['project_id'] : null;
    
    if($tarih == "") { $tarih = null; }

    if ($baslik != "") {
        try {
            $sql = "INSERT INTO tasks (user_id, project_id, title, description, category, priority, due_date) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $sorgu = $conn->prepare($sql);
            $sorgu->execute([$user_id, $proje_id, $baslik, $aciklama, $kategori, $oncelik, $tarih]);
            
            $_SESSION['flash_mesaj'] = "Görev eklendi!";
            $_SESSION['flash_tur'] = "alert-success";
        } catch (Exception $e) {
            $_SESSION['flash_mesaj'] = "Hata: " . $e->getMessage();
            $_SESSION['flash_tur'] = "alert-error";
        }
        header("Location: index.php");
        exit();
    }
}

if (isset($_POST['action']) && $_POST['action'] == 'edit_task') {
    $id = $_POST['task_id'];
    $baslik = trim($_POST['title']);
    $aciklama = trim($_POST['description']);
    $kategori = $_POST['category'];
    $oncelik = $_POST['priority'];
    $tarih = $_POST['due_date'];
    $proje_id = isset($_POST['project_id']) && $_POST['project_id'] != '' ? $_POST['project_id'] : null;
    
    if($tarih == "") { $tarih = null; }

    if ($baslik != "") {
        try {
            $sql = "UPDATE tasks SET title=?, description=?, category=?, priority=?, due_date=?, project_id=? WHERE id=? AND user_id=?";
            $sorgu = $conn->prepare($sql);
            $sorgu->execute([$baslik, $aciklama, $kategori, $oncelik, $tarih, $proje_id, $id, $user_id]);
            
            $_SESSION['flash_mesaj'] = "Görev güncellendi!";
            $_SESSION['flash_tur'] = "alert-success";
        } catch (Exception $e) {
            $_SESSION['flash_mesaj'] = "Hata: " . $e->getMessage();
            $_SESSION['flash_tur'] = "alert-error";
        }
        header("Location: index.php");
        exit();
    }
}

if (isset($_GET['delete'])) {
    $silinecek_id = $_GET['delete'];
    $sorgu = $conn->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
    $sorgu->execute([$silinecek_id, $user_id]);
    
    $_SESSION['flash_mesaj'] = "Görev silindi!";
    $_SESSION['flash_tur'] = "alert-error";
    
    header("Location: index.php");
    exit();
}

if (isset($_GET['toggle'])) {
    $id = $_GET['toggle'];
    $sorgu = $conn->prepare("SELECT status FROM tasks WHERE id = ? AND user_id = ?");
    $sorgu->execute([$id, $user_id]);
    $gorev = $sorgu->fetch();

    if ($gorev) {
        $yeniDurum = ($gorev['status'] == 'pending') ? 'completed' : 'pending';
        $guncelle = $conn->prepare("UPDATE tasks SET status = ? WHERE id = ?");
        $guncelle->execute([$yeniDurum, $id]);
    }
    header("Location: index.php");
    exit();
}

$sorgu = $conn->prepare("SELECT COUNT(*) FROM tasks WHERE user_id = ?");
$sorgu->execute([$user_id]);
$toplamGorev = $sorgu->fetchColumn();

$sorgu = $conn->prepare("SELECT COUNT(*) FROM tasks WHERE user_id = ? AND status = 'completed'");
$sorgu->execute([$user_id]);
$bitenGorev = $sorgu->fetchColumn();

$sorgu = $conn->prepare("SELECT COUNT(*) FROM tasks WHERE user_id = ? AND status = 'pending'");
$sorgu->execute([$user_id]);
$bekleyenGorev = $sorgu->fetchColumn();

$bugun = date('Y-m-d');
$sorgu = $conn->prepare("SELECT COUNT(*) FROM tasks WHERE user_id = ? AND status = 'pending' AND due_date < ? AND due_date IS NOT NULL");
$sorgu->execute([$user_id, $bugun]);
$gecikenGorev = $sorgu->fetchColumn();

$filtre = isset($_GET['filter']) ? $_GET['filter'] : 'all';

$projeSorgu = $conn->prepare("SELECT * FROM projects WHERE user_id = ?");
$projeSorgu->execute([$user_id]);
$projeler = $projeSorgu->fetchAll(PDO::FETCH_ASSOC);
$projeIsimleri = [];
foreach($projeler as $p) { $projeIsimleri[$p['id']] = $p; }

$sql = "SELECT * FROM tasks WHERE user_id = ?";
if ($filtre == 'pending') $sql .= " AND status = 'pending'";
if ($filtre == 'completed') $sql .= " AND status = 'completed'";
$sql .= " ORDER BY created_at DESC";

$sorgu = $conn->prepare($sql);
$sorgu->execute([$user_id]);
$gorevler = $sorgu->fetchAll();

include 'includes/header.php';
?>

<div class="content-wrapper fade-in">
    <div class="page-header">
        <div>
            <h1><?php echo __('my_tasks'); ?></h1>
            <p class="subtitle"><?php echo __('subtitle_home'); ?></p>
        </div>
        <div class="header-actions">
            <button class="btn-primary" onclick="openAddModal()"><i class="fa-solid fa-plus"></i> <?php echo __('add_new'); ?></button>
        </div>
    </div>

    <?php if ($mesaj != ""): ?>
        <div class="alert <?php echo $mesajTuru; ?>"><?php echo $mesaj; ?></div>
    <?php endif; ?>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-header"><span><?php echo __('total'); ?></span><i class="fa-solid fa-list-check"></i></div>
            <div class="stat-value"><?php echo $toplamGorev; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-header"><span><?php echo __('completed'); ?></span><i class="fa-solid fa-check-double"></i></div>
            <div class="stat-value"><?php echo $bitenGorev; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-header"><span><?php echo __('pending'); ?></span><i class="fa-regular fa-clock"></i></div>
            <div class="stat-value"><?php echo $bekleyenGorev; ?></div>
        </div>
        <div class="stat-card overdue-card" style="border-left: 4px solid #ef4444;">
            <div class="stat-header"><span><?php echo __('delayed'); ?></span><i class="fa-solid fa-circle-exclamation"></i></div>
            <div class="stat-value" style="color: #ef4444;"><?php echo $gecikenGorev; ?></div>
        </div>
    </div>

    <div class="table-toolbar">
        <div class="toolbar-left" style="font-weight: 600;"><?php echo __('filter_by'); ?></div>
        <div class="toolbar-right">
            <a href="index.php?filter=all" class="filter-btn <?php echo ($filtre == 'all') ? 'active' : ''; ?>"><?php echo __('all'); ?></a>
            <a href="index.php?filter=pending" class="filter-btn <?php echo ($filtre == 'pending') ? 'active' : ''; ?>"><?php echo __('pending'); ?></a>
            <a href="index.php?filter=completed" class="filter-btn <?php echo ($filtre == 'completed') ? 'active' : ''; ?>"><?php echo __('completed'); ?></a>
        </div>
    </div>

    <div class="tasks-table-container fade-in">
        <table class="tasks-table">
            <thead>
                <tr>
                    <th width="50">#</th>
                    <th><?php echo __('title'); ?></th>
                    <th><?php echo __('project'); ?></th>
                    <th><?php echo __('category'); ?></th>
                    <th><?php echo __('priority'); ?></th>
                    <th><?php echo __('date'); ?></th>
                    <th><?php echo __('status'); ?></th>
                    <th width="80"><?php echo __('actions'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($gorevler) > 0): ?>
                    <?php foreach ($gorevler as $satir): ?>
                        <tr style="<?php echo ($satir['status'] == 'completed') ? 'opacity: 0.6;' : ''; ?>">
                            <td>
                                <a href="index.php?toggle=<?php echo $satir['id']; ?>" style="font-size: 18px; color: <?php echo ($satir['status'] == 'completed') ? '#2ecc71' : '#ccc'; ?>">
                                    <i class="fa-<?php echo ($satir['status'] == 'completed') ? 'solid fa-circle-check' : 'regular fa-circle'; ?>"></i>
                                </a>
                            </td>
                            <td style="<?php echo ($satir['status'] == 'completed') ? 'text-decoration: line-through;' : ''; ?>">
                                <div style="font-weight: 500; color: var(--text-main);"><?php echo e($satir['title']); ?></div>
                                <?php if(!empty($satir['description'])): ?>
                                    <div style="font-size: 13px; color: var(--text-muted); margin-top: 4px;"><?php echo e($satir['description']); ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($satir['project_id'] && isset($projeIsimleri[$satir['project_id']])): ?>
                                    <?php $p = $projeIsimleri[$satir['project_id']]; ?>
                                    <span style="font-size: 12px; font-weight: 600; color: <?php echo $p['color']; ?>; background: <?php echo $p['color']; ?>15; padding: 4px 8px; border-radius: 6px;">
                                        <i class="fa-solid fa-folder" style="font-size: 10px; margin-right: 4px;"></i>
                                        <?php echo e($p['name']); ?>
                                    </span>
                                <?php else: ?>
                                    <span style="color: #ccc; font-size: 12px;">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge badge-<?php echo strtolower($satir['category']); ?>">
                                    <?php echo __(strtolower($satir['category'])); ?>
                                </span>
                            </td>
                            <td>
                                <?php
                                if ($satir['priority'] == 'High') $renk = '#ef4444';
                                if ($satir['priority'] == 'Medium') $renk = '#f59e0b';
                                if ($satir['priority'] == 'Low') $renk = '#3b82f6';
                                ?>
                                <span style="color: <?php echo $renk; ?>; font-weight: 600;"><?php echo __(strtolower($satir['priority'])); ?></span>
                            </td>
                            <td><?php echo $satir['due_date']; ?></td>
                            <td>
                                <span style="font-size: 12px; font-weight: 600; color: <?php echo ($satir['status'] == 'completed') ? '#2ecc71' : '#f59e0b'; ?>">
                                    <?php echo ($satir['status'] == 'completed') ? __('completed') : __('pending'); ?>
                                </span>
                            </td>
                            <td>
                                <button onclick="openEditModal(this)" 
                                    data-id="<?php echo $satir['id']; ?>"
                                    data-title="<?php echo e($satir['title']); ?>"
                                    data-description="<?php echo e($satir['description']); ?>"
                                    data-category="<?php echo $satir['category']; ?>"
                                    data-priority="<?php echo $satir['priority']; ?>"
                                    data-date="<?php echo $satir['due_date']; ?>"
                                    data-project="<?php echo $satir['project_id']; ?>"
                                    style="background:none; border:none; cursor:pointer; color: #3b82f6; margin-right: 8px; font-size: 15px;">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                
                                <button onclick="openDeleteModal(<?php echo $satir['id']; ?>)" style="background:none; border:none; cursor:pointer; color: #ef4444; opacity: 0.5; font-size: 15px;">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="8" style="text-align: center; padding: 40px; color: #888;">Henüz hiç görev yok.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal-overlay" id="taskModal">
    <div class="modal">
        <div class="modal-header">
            <h2 id="modalTitle"><?php echo __('new_task'); ?></h2>
        </div>
        <form method="POST" action="index.php" id="taskForm">
            <input type="hidden" name="action" id="formAction" value="add_task">
            <input type="hidden" name="task_id" id="taskId" value="">
            
            <div class="form-group">
                <label><?php echo __('title'); ?></label>
                <input type="text" name="title" id="taskTitle" class="form-control" placeholder="<?php echo __('task_title_placeholder'); ?>" required>
            </div>

            <div class="form-group">
                <label><?php echo __('description'); ?></label>
                <textarea name="description" id="taskDescription" class="form-control" rows="3" placeholder="<?php echo __('task_desc_placeholder'); ?>"></textarea>
            </div>
            
            <div class="form-group">
                <label><?php echo __('project'); ?></label>
                <select name="project_id" id="taskProject" class="form-control">
                    <option value=""><?php echo __('no_project'); ?></option>
                    <?php foreach($projeler as $p): ?>
                        <option value="<?php echo $p['id']; ?>"><?php echo e($p['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div style="display: flex; gap: 15px;">
                <div class="form-group" style="flex: 1;">
                    <label><?php echo __('category'); ?></label>
                    <select name="category" id="taskCategory" class="form-control">
                        <option value="Personal"><?php echo __('personal'); ?></option>
                        <option value="Work"><?php echo __('work'); ?></option>
                        <option value="Study"><?php echo __('study'); ?></option>
                        <option value="Health"><?php echo __('health'); ?></option>
                    </select>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label><?php echo __('priority'); ?></label>
                    <select name="priority" id="taskPriority" class="form-control">
                        <option value="High"><?php echo __('high'); ?></option>
                        <option value="Medium" selected><?php echo __('medium'); ?></option>
                        <option value="Low"><?php echo __('low'); ?></option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label><?php echo __('date'); ?></label>
                <input type="date" name="due_date" id="taskDate" class="form-control">
            </div>
            <div style="text-align: right; margin-top: 20px;">
                <button type="button" class="btn-secondary" onclick="closeTaskModal()" style="margin-right: 10px;"><?php echo __('cancel'); ?></button>
                <button type="submit" class="btn-primary" id="saveBtn"><?php echo __('create'); ?></button>
            </div>
        </form>
    </div>
</div>

<div class="modal-overlay" id="deleteModal">
    <div class="modal" style="text-align: center; width: 400px; padding: 30px;">
        <div style="margin-bottom: 20px;">
            <div style="width: 80px; height: 80px; background: #fef2f2; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto;">
                <i class="fa-solid fa-trash-can" style="font-size: 36px; color: #ef4444;"></i>
            </div>
            <h2 style="font-size: 22px; margin-bottom: 10px; color: var(--text-main);"><?php echo __('are_you_sure_title'); ?></h2>
            <p style="color: var(--text-muted); font-size: 15px; line-height: 1.5;"><?php echo __('confirm_delete_text'); ?></p>
        </div>
        <div style="display: flex; gap: 12px; justify-content: center; margin-top: 30px;">
            <button class="btn-secondary" onclick="closeDeleteModal()" style="flex: 1; padding: 12px;"><?php echo __('cancel'); ?></button>
            <a href="#" id="confirmDeleteBtn" class="btn-primary" style="background: #ef4444; color: white; flex: 1; text-decoration: none; display: flex; align-items: center; justify-content: center; border: none; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);"><?php echo __('yes_delete'); ?></a>
        </div>
    </div>
</div>

<script>
    function openAddModal() {
        document.getElementById('taskForm').reset();
        document.getElementById('formAction').value = 'add_task';
        document.getElementById('taskId').value = '';
        document.getElementById('modalTitle').textContent = '<?php echo __('new_task'); ?>';
        document.getElementById('saveBtn').textContent = '<?php echo __('save'); ?>';
        
        // Datepicker reset
        const dateInput = document.getElementById('taskDate');
        if (dateInput._flatpickr) {
            dateInput._flatpickr.clear();
        }

        document.getElementById('taskModal').classList.add('active');
        
        document.getElementById('taskModal').addEventListener('click', function(e) {
            if (e.target === this) closeTaskModal();
        });
    }

    function openEditModal(btn) {
        var id = btn.dataset.id;
        var title = btn.dataset.title;
        var category = btn.dataset.category;
        var priority = btn.dataset.priority;
        var date = btn.dataset.date;
        var project = btn.dataset.project;

        document.getElementById('formAction').value = 'edit_task';
        document.getElementById('taskId').value = id;
        document.getElementById('taskTitle').value = title;
        document.getElementById('taskDescription').value = btn.dataset.description;
        document.getElementById('taskCategory').value = category;
        document.getElementById('taskPriority').value = priority;
        document.getElementById('taskDate').value = date;
        document.getElementById('taskProject').value = project;

        // Datepicker update
        const dateInput = document.getElementById('taskDate');
        if (dateInput._flatpickr) {
            dateInput._flatpickr.setDate(date);
        }

        document.getElementById('modalTitle').textContent = '<?php echo __('edit_task'); ?>';
        document.getElementById('saveBtn').textContent = '<?php echo __('update'); ?>';
        document.getElementById('taskModal').classList.add('active');
        
        document.getElementById('taskModal').addEventListener('click', function(e) {
            if (e.target === this) closeTaskModal();
        });
    }

    function closeTaskModal() {
        document.getElementById('taskModal').classList.remove('active');
    }

    function openDeleteModal(id) {
        document.getElementById('confirmDeleteBtn').href = 'index.php?delete=' + id;
        document.getElementById('deleteModal').classList.add('active');
        
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) closeDeleteModal();
        });
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('active');
    }
</script>

<?php include 'includes/footer.php'; ?>
