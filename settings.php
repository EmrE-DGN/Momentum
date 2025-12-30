<?php
require_once 'includes/functions.php';
require_once 'includes/config.php';

checkLogin();
loadUserConfig($conn);

$user_id = $_SESSION['user_id'];
$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first = trim($_POST['first_name']);
    $last = trim($_POST['last_name']);
    $theme = $_POST['theme'];
    $lang = $_POST['language'];
    
    if(!empty($first) && !empty($last)) {
        try {
            $upd = $conn->prepare("UPDATE users SET first_name=:first, last_name=:last, theme=:theme, language=:lang WHERE id=:id");
            $upd->execute([
                ':first' => $first, 
                ':last' => $last, 
                ':theme' => $theme,
                ':lang' => $lang,
                ':id' => $user_id
            ]);
            
            $message = __('settings_saved');
            $messageType = "alert-success";
            $_SESSION['user_name'] = $first . ' ' . $last;

            header("Refresh:1"); 
        } catch(PDOException $e) {
            $message = "Hata: " . $e->getMessage();
            $messageType = "alert-error";
        }
    } else {
        $message = __('fill_all');
        $messageType = "alert-error";
    }
}

$stmt = $conn->prepare("SELECT * FROM users WHERE id=:id");
$stmt->execute([':id' => $user_id]);
$u = $stmt->fetch();

include 'includes/header.php';
?>

<div class="content-wrapper fade-in">
    <div class="page-header"><h1><?php echo __('settings'); ?></h1></div>

    <?php if($message): ?>
         <div class="alert <?php echo $messageType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="content-card" style="max-width: 600px;">
        <form method="POST">
            <h3 style="margin-bottom: 20px; font-size: 18px; color: var(--text-main);"><?php echo __('profile_info'); ?></h3>
            <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                <div class="form-group" style="flex:1;">
                    <label><?php echo __('first_name'); ?></label>
                    <input type="text" name="first_name" class="form-control" value="<?php echo e($u['first_name']); ?>">
                </div>
                <div class="form-group" style="flex:1;">
                    <label><?php echo __('last_name'); ?></label>
                    <input type="text" name="last_name" class="form-control" value="<?php echo e($u['last_name']); ?>">
                </div>
            </div>

            <h3 style="margin-bottom: 20px; font-size: 18px; color: var(--text-main); margin-top: 30px;"><?php echo __('appearance_language'); ?></h3>
            <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                <div class="form-group" style="flex:1;">
                    <label><?php echo __('theme'); ?></label>
                    <select name="theme" class="form-control">
                        <option value="light" <?php echo ($u['theme']=='light')?'selected':''; ?>><?php echo __('light_mode'); ?></option>
                        <option value="dark" <?php echo ($u['theme']=='dark')?'selected':''; ?>><?php echo __('dark_mode'); ?></option>
                    </select>
                </div>
                <div class="form-group" style="flex:1;">
                    <label><?php echo __('language'); ?></label>
                    <select name="language" class="form-control">
                        <option value="tr" <?php echo ($u['language']=='tr')?'selected':''; ?>><?php echo __('turkish'); ?></option>
                        <option value="en" <?php echo ($u['language']=='en')?'selected':''; ?>><?php echo __('english'); ?></option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label><?php echo __('email_readonly'); ?></label>
                <input type="email" class="form-control" value="<?php echo e($u['email']); ?>" disabled style="background: #f9f9f9;">
            </div>
            <button type="submit" class="btn-primary" style="margin-top: 24px; width: 100%;"><?php echo __('update'); ?></button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
