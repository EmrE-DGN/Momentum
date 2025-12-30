<?php
include 'includes/config.php';
include 'includes/functions.php';

checkLogin();
$user_id = $_SESSION['user_id'];

$ay = isset($_GET['month']) ? $_GET['month'] : date('m');
$yil = isset($_GET['year']) ? $_GET['year'] : date('Y');

$ayinSonu = date('t', strtotime("$yil-$ay-01"));
$ayinIlkGunu = date('N', strtotime("$yil-$ay-01"));

$baslangic = "$yil-$ay-01";
$bitis = "$yil-$ay-$ayinSonu";

$projeSorgu = $conn->prepare("SELECT * FROM projects WHERE user_id = ?");
$projeSorgu->execute([$user_id]);
$projeler = $projeSorgu->fetchAll(PDO::FETCH_ASSOC);

$sorgu = $conn->prepare("SELECT * FROM tasks WHERE user_id = ? AND due_date BETWEEN ? AND ?");
$sorgu->execute([$user_id, $baslangic, $bitis]);
$tumGorevler = $sorgu->fetchAll();

$oncekiAyTarih = strtotime("$yil-$ay-01 -1 month");
$sonrakiAyTarih = strtotime("$yil-$ay-01 +1 month");

$oncekiAy = date('m', $oncekiAyTarih);
$oncekiYil = date('Y', $oncekiAyTarih);
$sonrakiAy = date('m', $sonrakiAyTarih);
$sonrakiYil = date('Y', $sonrakiAyTarih);

if(isset($_SESSION['user_id'])) {
   $stmt = $conn->prepare("SELECT language FROM users WHERE id = ?");
   $stmt->execute([$_SESSION['user_id']]);
   $res = $stmt->fetch();
   $userLang = $res ? $res['language'] : 'tr';
} else {
   $userLang = 'tr';
}

$monthName = date('F', mktime(0, 0, 0, $ay, 10));

if ($userLang == 'tr') {
    $trAylar = [
        'January' => 'Ocak', 'February' => 'Şubat', 'March' => 'Mart', 'April' => 'Nisan', 'May' => 'Mayıs', 'June' => 'Haziran', 
        'July' => 'Temmuz', 'August' => 'Ağustos', 'September' => 'Eylül', 'October' => 'Ekim', 'November' => 'Kasım', 'December' => 'Aralık'
    ];
    $displayMonth = $trAylar[$monthName];
} else {
    $displayMonth = $monthName;
}

include 'includes/header.php';
?>

<div class="content-wrapper fade-in">
    <div class="page-header" style="margin-bottom: 30px; align-items: center;">
        <div style="display: flex; align-items: center; gap: 20px;">
            <h1><?php echo __('calendar'); ?></h1>
            <div class="calendar-nav">
                 <a href="?month=<?php echo $oncekiAy; ?>&year=<?php echo $oncekiYil; ?>" class="icon-btn" style="padding: 5px 15px; color: var(--text-main);"><i class="fa-solid fa-chevron-left"></i></a>
                 <span style="padding: 5px 15px; font-weight: 600; min-width: 120px; text-align: center;"><?php echo "$displayMonth $yil"; ?></span>
                 <a href="?month=<?php echo $sonrakiAy; ?>&year=<?php echo $sonrakiYil; ?>" class="icon-btn" style="padding: 5px 15px; color: var(--text-main);"><i class="fa-solid fa-chevron-right"></i></a>
            </div>
        </div>
    </div>

    <div class="calendar-grid">
        <div class="cal-head"><?php echo __('mon'); ?></div>
        <div class="cal-head"><?php echo __('tue'); ?></div>
        <div class="cal-head"><?php echo __('wed'); ?></div>
        <div class="cal-head"><?php echo __('thu'); ?></div>
        <div class="cal-head"><?php echo __('fri'); ?></div>
        <div class="cal-head"><?php echo __('sat'); ?></div>
        <div class="cal-head"><?php echo __('sun'); ?></div>

        <?php 
        for($gun = 1; $gun <= $ayinSonu; $gun++): 
            $gununGorevleri = [];
            foreach($tumGorevler as $gorev) {
                if (date('j', strtotime($gorev['due_date'])) == $gun) {
                    $gununGorevleri[] = $gorev;
                }
            }
            
            $bugunMu = ($gun == date('j') && $ay == date('m') && $yil == date('Y'));
            $extraClass = $bugunMu ? 'today' : '';
        ?>
            <div class="cal-cell <?php echo $extraClass; ?>">
                <div style="font-weight: 700; font-size: 13px; margin-bottom: 2px; color: <?php echo $bugunMu ? '#3b82f6' : 'var(--text-main)'; ?>;"><?php echo $gun; ?></div>
                
                <div class="day-tasks" style="display: flex; flex-direction: column; gap: 2px; padding-right: 2px;">
                    <?php foreach($gununGorevleri as $g): 
                        if ($g['status'] == 'completed') {
                            $bg = '#22c55e';
                            $color = '#ffffff';
                        } elseif ($g['priority'] == 'High') {
                            $bg = '#ef4444';
                            $color = '#ffffff';
                        } elseif ($g['priority'] == 'Medium') {
                            $bg = '#f59e0b';
                            $color = '#ffffff';
                        } elseif ($g['priority'] == 'Low') {
                            $bg = '#3b82f6';
                            $color = '#ffffff';
                        } else {
                            $bg = '#f1f5f9';
                            $color = '#475569';
                        }
                    ?>
                        <div class="mini-task" 
                             onclick="openEditModal(this)" 
                             data-id="<?php echo $g['id']; ?>"
                             data-title="<?php echo e($g['title']); ?>"
                             data-description="<?php echo e(isset($g['description']) ? $g['description'] : ''); ?>"
                             data-category="<?php echo $g['category']; ?>"
                             data-priority="<?php echo $g['priority']; ?>"
                             data-date="<?php echo $g['due_date']; ?>"
                             data-project="<?php echo $g['project_id']; ?>"
                             style="background: <?php echo $bg; ?>; color: <?php echo $color; ?>;" 
                             title="<?php echo e($g['title']); ?>">
                            <?php if($g['status']=='completed'): ?>
                                <i class="fa-solid fa-check" style="margin-right: 4px;"></i>
                            <?php endif; ?>
                            <?php echo e($g['title']); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endfor; ?>
    </div>
</div>

<!-- Task Modal -->
<div class="modal-overlay" id="taskModal">
    <div class="modal">
        <div class="modal-header">
            <h2 id="modalTitle"><?php echo __('edit_task'); ?></h2>
        </div>
        <form method="POST" action="index.php" id="taskForm">
            <input type="hidden" name="action" id="formAction" value="edit_task">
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
                        <option value="Medium"><?php echo __('medium'); ?></option>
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
                <button type="submit" class="btn-primary" id="saveBtn"><?php echo __('save'); ?></button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(btn) {
        var id = btn.dataset.id;
        var title = btn.dataset.title;
        var category = btn.dataset.category;
        var priority = btn.dataset.priority;
        var date = btn.dataset.date;
        var project = btn.dataset.project;
        var description = btn.dataset.description;

        document.getElementById('formAction').value = 'edit_task';
        document.getElementById('taskId').value = id;
        document.getElementById('taskTitle').value = title;
        document.getElementById('taskDescription').value = description;
        document.getElementById('taskCategory').value = category;
        document.getElementById('taskPriority').value = priority;
        document.getElementById('taskDate').value = date;
        document.getElementById('taskProject').value = project;

        const dateInput = document.getElementById('taskDate');
        if (dateInput._flatpickr) {
            dateInput._flatpickr.setDate(date);
        }

        document.getElementById('taskModal').classList.add('active');
        
        document.getElementById('taskModal').addEventListener('click', function(e) {
            if (e.target === this) closeTaskModal();
        });
    }

    function closeTaskModal() {
        document.getElementById('taskModal').classList.remove('active');
    }
</script>

<?php include 'includes/footer.php'; ?>
