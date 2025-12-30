<?php
require_once 'includes/functions.php';
require_once 'includes/config.php';

checkLogin();
loadUserConfig($conn);

$user_id = $_SESSION['user_id'];

$total = $conn->query("SELECT COUNT(*) FROM tasks WHERE user_id = $user_id")->fetchColumn();
$completed = $conn->query("SELECT COUNT(*) FROM tasks WHERE user_id = $user_id AND status = 'completed'")->fetchColumn();
$pending = $conn->query("SELECT COUNT(*) FROM tasks WHERE user_id = $user_id AND status = 'pending'")->fetchColumn();
$rate = ($total > 0) ? round(($completed / $total) * 100) : 0;

$catSql = $conn->prepare("SELECT category, COUNT(*) as count FROM tasks WHERE user_id = ? GROUP BY category");
$catSql->execute([$user_id]);
$categories = $catSql->fetchAll(PDO::FETCH_KEY_PAIR);

$priSql = $conn->prepare("SELECT priority, COUNT(*) as count FROM tasks WHERE user_id = ? GROUP BY priority");
$priSql->execute([$user_id]);
$priorities = $priSql->fetchAll(PDO::FETCH_KEY_PAIR);

include 'includes/header.php';
?>

<div class="content-wrapper fade-in">
    <div class="page-header">
        <h1><?php echo __('reports'); ?></h1>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-header"><span><?php echo __('total_tasks'); ?></span><i class="fa-solid fa-list"></i></div>
            <div class="stat-value"><?php echo $total; ?></div>
            <div class="stat-desc"><?php echo __('total_desc'); ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-header"><span><?php echo __('success_rate'); ?></span><i class="fa-solid fa-trophy"></i></div>
            <div class="stat-value">%<?php echo $rate; ?></div>
            <div class="stat-desc"><?php echo __('rate_desc'); ?></div>
        </div>
        <div class="stat-card">
             <div class="stat-header"><span><?php echo __('completed'); ?></span><i class="fa-solid fa-check"></i></div>
             <div class="stat-value"><?php echo $completed; ?></div>
        </div>
        <div class="stat-card">
             <div class="stat-header"><span><?php echo __('pending'); ?></span><i class="fa-regular fa-clock"></i></div>
             <div class="stat-value"><?php echo $pending; ?></div>
        </div>
    </div>

    <div style="display: flex; gap: 20px; flex-wrap: wrap; margin-top: 30px;">
        <div class="content-card" style="flex: 1; min-width: 300px;">
            <h3 style="margin-bottom: 20px; color: var(--text-main);"><?php echo __('category'); ?></h3>
            
            <?php 
            $catColors = ['Personal' => '#8b5cf6', 'Work' => '#3b82f6', 'Study' => '#10b981', 'Health' => '#ef4444'];
            $allCats = ['Personal', 'Work', 'Study', 'Health'];
            foreach($allCats as $cat): 
                $count = isset($categories[$cat]) ? $categories[$cat] : 0;
                $percent = ($total > 0) ? round(($count / $total) * 100) : 0;
                $color = isset($catColors[$cat]) ? $catColors[$cat] : '#9ca3af';
            ?>
                <div style="margin-bottom: 15px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 14px; font-weight: 500; color: var(--text-main);">
                        <span><?php echo __(strtolower($cat)); ?></span>
                        <span><?php echo $count; ?> (<?php echo $percent; ?>%)</span>
                    </div>
                    <div style="width: 100%; height: 8px; background: var(--bg-main); border-radius: 4px; overflow: hidden;">
                        <div style="width: <?php echo $percent; ?>%; height: 100%; background: <?php echo $color; ?>; border-radius: 4px;"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="content-card" style="flex: 1; min-width: 300px;">
            <h3 style="margin-bottom: 20px; color: var(--text-main);"><?php echo __('priority'); ?></h3>
            
            <?php 
            $priColors = ['High' => '#ef4444', 'Medium' => '#f59e0b', 'Low' => '#3b82f6'];
            $allPris = ['High', 'Medium', 'Low'];
            foreach($allPris as $pri): 
                $count = isset($priorities[$pri]) ? $priorities[$pri] : 0;
                $percent = ($total > 0) ? round(($count / $total) * 100) : 0;
                $color = isset($priColors[$pri]) ? $priColors[$pri] : '#9ca3af';
            ?>
                <div style="margin-bottom: 15px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 5px; font-size: 14px; font-weight: 500; color: var(--text-main);">
                        <span><?php echo __(strtolower($pri)); ?></span>
                        <span><?php echo $count; ?> (<?php echo $percent; ?>%)</span>
                    </div>
                    <div style="width: 100%; height: 8px; background: var(--bg-main); border-radius: 4px; overflow: hidden;">
                        <div style="width: <?php echo $percent; ?>%; height: 100%; background: <?php echo $color; ?>; border-radius: 4px;"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
