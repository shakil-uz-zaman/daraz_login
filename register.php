<?php
include 'includes/config.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $agree_terms = isset($_POST['agree_terms']);
    
    // Validation
    if (empty($name) || empty($email) || empty($phone) || empty($password)) {
        $errors[] = "All fields are required!";
    }
    
    if (strlen($name) < 3) {
        $errors[] = "Name must be at least 3 characters long!";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format!";
    }
    
    if (strlen($phone) < 10) {
        $errors[] = "Phone number must be at least 10 digits!";
    }
    
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long!";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match!";
    }
    
    if (!$agree_terms) {
        $errors[] = "You must agree to terms and conditions!";
    }
    
    // Check if email already exists
    if (empty($errors)) {
        $result = $conn->query("SELECT * FROM users WHERE email = '$email'");
        if ($result->num_rows > 0) {
            $errors[] = "Email already registered!";
        }
    }
    
    // Register user if no errors
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO users (name, email, phone, password) VALUES ('$name', '$email', '$phone', '$hashed_password')";
        
        if ($conn->query($query)) {
            $success = "Registration successful! Please login.";
            // Redirect after 2 seconds
            header('Location: login.php');
            exit;
        } else {
            $errors[] = "Registration failed! Please try again.";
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
    <title>Register - Daraz</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card register-card">
            <div class="auth-logo">
                <h1>Daraz</h1>
                <p>Join Millions of Smart Shoppers</p>
            </div>

            <div class="auth-form">
                <h2>Create Your Account</h2>

                <?php if (!empty($errors)): ?>
                    <div class="error-message">
                        <?php foreach ($errors as $error): ?>
                            <div>❌ <?php echo $error; ?></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($success)): ?>
                    <div class="success-message">
                        ✅ <?php echo $success; ?> Redirecting...
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" 
                               placeholder="Enter your full name"
                               value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" 
                               required>
                        <i class="form-icon">👤</i>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" 
                               placeholder="Enter your email"
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                               required>
                        <i class="form-icon">📧</i>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" 
                               placeholder="Enter your phone number"
                               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                               required>
                        <i class="form-icon">📱</i>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" 
                               placeholder="Create a password (min 6 characters)"
                               required>
                        <i class="form-icon">🔒</i>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" 
                               placeholder="Confirm your password"
                               required>
                        <i class="form-icon">🔒</i>
                    </div>

                    <div class="form-group checkbox">
                        <input type="checkbox" id="agree_terms" name="agree_terms"
                               <?php echo isset($_POST['agree_terms']) ? 'checked' : ''; ?> required>
                        <label for="agree_terms">I agree to Terms & Conditions and Privacy Policy</label>
                    </div>

                    <button type="submit" class="btn btn-primary">Create Account</button>
                </form>

                <div class="auth-footer">
                    <p>Already have an account? <a href="login.php">Login Here</a></p>
                </div>

                <div class="social-login">
                    <p>Or sign up with</p>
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
