<?php
require_once 'includes/functions.php';
require_once 'includes/config.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        $error = "Lütfen tüm alanları doldurun.";
    } else {
        try {
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
            $stmt->execute([':email' => $email]);
            
            if ($stmt->rowCount() > 0) {
                $error = "Bu e-posta adresi zaten kullanılıyor.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO users (first_name, last_name, email, password) VALUES (:first, :last, :email, :pass)";
                $stmt = $conn->prepare($sql);
                $stmt->execute([
                    ':first' => $first_name,
                    ':last' => $last_name,
                    ':email' => $email,
                    ':pass' => $hashed_password
                ]);

                $success = "Kayıt başarılı! Yönlendiriliyorsunuz...";
                header("refresh:2;url=login.php");
            }
        } catch (PDOException $e) {
            $error = "Hata oluştu: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol - Momentum</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-left">
            <div class="auth-box fade-in">
                <div class="auth-header">
                    <div class="logo-area" style="justify-content: center; margin-bottom: 20px;">
                        <div class="logo-icon"><i class="fa-solid fa-check"></i></div>
                        <span class="logo-text">Momentum</span>
                    </div>
                    <h1>Hesap Oluştur</h1>
                    <p>Hızlıca aramıza katıl.</p>
                </div>

                <?php if($error): ?>
                    <div class="alert alert-error">
                        <i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
                <?php if($success): ?>
                    <div class="alert alert-success">
                        <i class="fa-solid fa-check-circle"></i> <?php echo $success; ?>
                    </div>
                <?php endif; ?>

                <form class="auth-form" action="" method="POST">
                    <div style="display: flex; gap: 10px;">
                        <div class="form-group" style="flex: 1;">
                            <label>Ad</label>
                            <input type="text" name="first_name" class="form-control" placeholder="Ad" required>
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>Soyad</label>
                            <input type="text" name="last_name" class="form-control" placeholder="Soyad" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>E-posta</label>
                        <input type="email" name="email" class="form-control" placeholder="ornek@mail.com" required>
                    </div>
                    <div class="form-group">
                        <label>Şifre</label>
                        <input type="password" name="password" class="form-control" placeholder="Şifre belirle" required>
                    </div>
                    <button type="submit" class="btn-primary" style="width: 100%; margin-top: 10px;">Kayıt Ol</button>
                </form>

                <div class="auth-footer" style="margin-top: 20px; text-align: center;">
                    Zaten hesabın var mı? <a href="login.php" style="color: var(--primary-color); font-weight: 600;">Giriş Yap</a>
                </div>
            </div>
        </div>

    </div>
    <script src="assets/js/script.js"></script>
</body>
</html>
