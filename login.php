<?php
require_once 'includes/functions.php';
require_once 'includes/config.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Lütfen e-posta ve şifrenizi girin.";
    } else {
        try {
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                header("Location: index.php");
                exit();
            } else {
                $error = "Hatalı e-posta veya şifre.";
            }
        } catch (PDOException $e) {
            $error = "Bir hata oluştu.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap - Momentum</title>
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
                    <h1>Tekrar Hoşgeldiniz</h1>
                    <p>Devam etmek için giriş yapın.</p>
                </div>

                <?php if($error): ?>
                    <div class="alert alert-error">
                        <i class="fa-solid fa-circle-exclamation"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form class="auth-form" action="" method="POST">
                    <div class="form-group">
                        <label>E-posta Adresi</label>
                        <input type="email" name="email" class="form-control" placeholder="E-posta adresiniz" required>
                    </div>
                    <div class="form-group">
                        <label>Şifre</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn-primary" style="width: 100%; margin-top: 10px;">Giriş Yap</button>
                </form>

                <div class="auth-footer" style="margin-top: 20px; text-align: center;">
                    Hesabın yok mu? <a href="register.php" style="color: var(--primary-color); font-weight: 600;">Kayıt ol</a>
                </div>
            </div>
        </div>

    </div>
    <script src="assets/js/script.js"></script>
</body>
</html>
