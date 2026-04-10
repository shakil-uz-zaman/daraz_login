<?php
include 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']) ? 1 : 0;
    
    // Validate inputs
    if (empty($email) || empty($password)) {
        $error = "Email and password are required!";
    } else {
        // Check if user exists
        $result = $conn->query("SELECT * FROM users WHERE email = '$email'");
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_phone'] = $user['phone'];
                $_SESSION['logged_in'] = true;
                
                // Remember me - set cookie for 30 days
                if ($remember) {
                    $cookie_token = bin2hex(random_bytes(32));
                    setcookie('user_email', $email, time() + (30 * 24 * 60 * 60), '/');
                    setcookie('user_remember', $cookie_token, time() + (30 * 24 * 60 * 60), '/');
                }
                
                header('Location: index.php');
                exit;
            } else {
                $error = "Invalid password!";
            }
        } else {
            $error = "User not found!";
        }
    }
}

// Check if user is already logged in
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Daraz</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-logo">
                <h1>Daraz</h1>
                <p>Your Online Shopping Destination</p>
            </div>

            <div class="auth-form">
                <h2>Login to Your Account</h2>

                <?php if (isset($error)): ?>
                    <div class="error-message">
                        <i class="ico-error">❌</i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" 
                               placeholder="Enter your email" 
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                               required>
                        <i class="form-icon">📧</i>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" 
                               placeholder="Enter your password" required>
                        <i class="form-icon">🔒</i>
                    </div>

                    <div class="form-group checkbox">
                        <input type="checkbox" id="remember" name="remember" 
                               <?php echo isset($_POST['remember']) ? 'checked' : ''; ?>>
                        <label for="remember">Remember me for 30 days</label>
                    </div>

                    <button type="submit" class="btn btn-primary">Login</button>
                </form>

                <div class="auth-footer">
                    <p>Don't have an account? <a href="register.php">Sign Up</a></p>
                    <p><a href="#" class="forgot-password">Forgot Password?</a></p>
                </div>

                <div class="social-login">
                    <p>Or continue with</p>
                    <div class="social-buttons">
                        <button class="btn-social google">Google</button>
                        <button class="btn-social facebook">Facebook</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
