<?php
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Kullanıcı';
$current_page = basename($_SERVER['PHP_SELF']);

if(function_exists('loadUserConfig')) {
    loadUserConfig($conn);
} else {
    $theme = 'light';
    $lang = 'tr';
    $LANG_ARRAY = include "includes/lang_tr.php";
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Momentum Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Patrick+Hand&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/material_blue.css">
</head>
<body class="<?php echo ($theme == 'dark') ? 'dark-theme' : ''; ?>">
    <div class="app-container">
        <aside class="sidebar glass">
            <div class="logo-area">
                <div class="logo-icon"><i class="fa-solid fa-bolt"></i></div>
                <span class="logo-text">Momentum</span>
            </div>
            
            <div style="margin-bottom: 15px;">
                <p style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: var(--text-light); font-weight: 700; margin-bottom: 8px; padding-left: 10px;"><?php echo __('workspace'); ?></p>
                <nav class="sidebar-nav">
                    <a href="index.php" class="nav-item <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-list-check"></i> <span><?php echo __('dashboard'); ?></span>
                    </a>
                    <a href="board.php" class="nav-item <?php echo ($current_page == 'board.php') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-table-columns"></i> <span><?php echo __('board'); ?></span>
                    </a>
                    <a href="projects.php" class="nav-item <?php echo ($current_page == 'projects.php') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-layer-group"></i> <span><?php echo __('projects'); ?></span>
                    </a>
                    <a href="calendar.php" class="nav-item <?php echo ($current_page == 'calendar.php') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-calendar"></i> <span><?php echo __('calendar'); ?></span>
                    </a>
                    <a href="notes.php" class="nav-item <?php echo ($current_page == 'notes.php') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-note-sticky"></i> <span><?php echo __('notes'); ?></span>
                    </a>
                </nav>
            </div>

            <div style="margin-bottom: 15px;">
                <p style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: var(--text-light); font-weight: 700; margin-bottom: 8px; padding-left: 10px;"><?php echo __('productivity'); ?></p>
                <nav class="sidebar-nav">
                    <a href="focus.php" class="nav-item <?php echo ($current_page == 'focus.php') ? 'active' : ''; ?>">
                         <i class="fa-solid fa-hourglass-half"></i> <span><?php echo __('focus_mode'); ?></span>
                    </a>
                    <a href="analytics.php" class="nav-item <?php echo ($current_page == 'analytics.php') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-chart-pie"></i> <span><?php echo __('reports'); ?></span>
                    </a>
                </nav>
            </div>

            <div style="margin-top: auto;">
                 <nav class="sidebar-nav">
                    <a href="settings.php" class="nav-item <?php echo ($current_page == 'settings.php') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-gear"></i> <span><?php echo __('settings'); ?></span>
                    </a>
                 </nav>
            </div>

            <div class="sidebar-footer">
                <div class="user-profile-card">
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user_name); ?>&background=2ecc71&color=fff" alt="User">
                    <div class="profile-info">
                        <div class="name"><?php echo htmlspecialchars($user_name); ?></div>
                        <div class="plan">Pro Plan</div>
                    </div>
                    <a href="logout.php" class="logout-btn" title="<?php echo __('logout'); ?>">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    </a>
                </div>
            </div>
        </aside>

        <main class="main-content">
            <header class="top-header">
                <div class="header-left" style="display: flex; align-items: center;">
                     <button id="sidebarToggle" class="icon-btn mobile-menu-btn" style="margin-right: 15px; display: none;">
                        <i class="fa-solid fa-bars"></i>
                     </button>
                     <span style="color: var(--text-light); font-size: 14px;"><i class="fa-solid fa-home"></i> / Dashboard</span>
                </div>
                <div class="user-actions">
                    <button class="icon-btn"><i class="fa-regular fa-bell"></i></button>
                </div>
            </header>
