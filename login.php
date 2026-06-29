<?php
// FIT LAB - Login Page
require_once 'config.php';

// Step 1: Check if user is already logged in
if (isLoggedIn()) {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';

// Step 2: Handle form submission when user clicks Login button
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Get form data
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    
    // Step 3: Basic validation
    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } 
    else {
        // Step 4: Check if user exists in database
        $stmt = $conn->prepare("SELECT id, first_name, last_name, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        // Step 5: Verify user credentials
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // Step 6: Check if password matches
            if (password_verify($password, $user['password'])) {
                
                // Step 7: Create session (log user in)
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $email;
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['last_activity'] = time();
                
                // Step 8: Redirect to home page
                header("Location: index.php");
                exit();
            } 
            else {
                $error = "Invalid email or password.";
            }
        } 
        else {
            $error = "Invalid email or password.";
        }
        
        $stmt->close();
    }
}

// Display success message if coming from registration
if (isset($_GET['success']) && $_GET['success'] === 'registered') {
    $success = "Registration successful! Please login.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FIT LAB</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="login-container">
        <!-- Left Side - Image & Branding -->
        <div class="login-left">
            <div class="brand-overlay">
                <div class="brand-logo">
                    <i class="fas fa-dumbbell"></i>
                    <h1>FIT LAB</h1>
                </div>
                <h2 style="text-transform: uppercase;">Welcome Back!</h2>
                <p>Transform your body, transform your life. Your fitness journey continues here.</p>
                <div class="features">
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Personalized Workout Plans</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Expert Nutrition Guidance</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Track Your Progress</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="login-right">
            <div class="login-form-container">
                <!-- Back to Home Button -->
                <a href="index.php" class="back-home">
                    <i class="fas fa-arrow-left"></i> Back to Home
                </a>

                <div class="form-header">
                    <h2 style="text-transform: uppercase;">Login to Your Account</h2>
                    <p style="text-transform: uppercase;">Enter your credentials to access your fitness dashboard</p>
                </div>

                <!-- Error Message -->
                <?php if (!empty($error)): ?>
                <div class="alert alert-error" role="alert" aria-live="assertive">
                    <i class="fas fa-exclamation-circle" aria-hidden="true"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
                <?php endif; ?>

                <!-- Success Message -->
                <?php if (!empty($success)): ?>
                <div class="alert alert-success" role="alert" aria-live="polite">
                    <i class="fas fa-check-circle" aria-hidden="true"></i>
                    <?php echo htmlspecialchars($success); ?>
                </div>
                <?php endif; ?>

                <form class="login-form" method="POST" action="login.php" role="form" aria-label="Login form">
                    <div class="form-group">
                        <label for="email" style="text-transform: uppercase;">Email Address</label>
                        <div class="input-with-icon">
                            <i class="fas fa-envelope"></i>
                            <input 
                                type="email" 
                                id="email" 
                                name="email"
                                placeholder="Enter your email" 
                                required
                                aria-required="true"
                                aria-invalid="false"
                                aria-label="Email Address"
                                value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password" style="text-transform: uppercase;">Password</label>
                        <div class="input-with-icon">
                            
                            <input 
                                type="password" 
                                id="password" 
                                name="password"
                                placeholder="Enter your password" 
                                required
                                aria-required="true"
                                aria-invalid="false"
                                aria-label="Password"
                            >
                            <i class="fas fa-eye toggle-password" id="togglePassword" role="button" tabindex="0" aria-label="Toggle password visibility"></i>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="checkbox-container">
                            <input type="checkbox" id="remember" name="remember">
                            <span class="checkmark"></span>
                            Remember me
                        </label>
                        <a href="#" class="forgot-password">Forgot Password?</a>
                    </div>

                    <button type="submit" class="login-btn" aria-label="Login to account">
                        <span>Login</span>
                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                    </button>

                    <div class="signup-link">
                        Don't have an account? 
                        <a href="register.php">Create Account</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Toggle Password Visibility with Accessibility Support
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        function togglePasswordVisibility() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            togglePassword.classList.toggle('fa-eye');
            togglePassword.classList.toggle('fa-eye-slash');
            
            // Update ARIA label for screen readers
            const label = type === 'password' ? 'Show password' : 'Hide password';
            togglePassword.setAttribute('aria-label', label);
        }

        if (togglePassword) {
            // Click event
            togglePassword.addEventListener('click', togglePasswordVisibility);
            
            // Keyboard support (Enter/Space)
            togglePassword.addEventListener('keypress', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    togglePasswordVisibility();
                }
            });
        }

        // Form Validation with Accessibility
        const loginForm = document.querySelector('.login-form');
        const emailInput = document.getElementById('email');
        const passwordField = document.getElementById('password');
        
        loginForm.addEventListener('submit', function(e) {
            let isValid = true;
            
            // Get input values
            const email = emailInput.value.trim();
            const password = passwordField.value;
            
            // Validate email
            if (email === "") {
                emailInput.setAttribute('aria-invalid', 'true');
                emailInput.focus();
                alert("Please enter your email");
                e.preventDefault();
                return false;
            }
            
            if (!email.includes("@")) {
                emailInput.setAttribute('aria-invalid', 'true');
                emailInput.focus();
                alert("Please enter a valid email address");
                e.preventDefault();
                return false;
            }
            
            emailInput.setAttribute('aria-invalid', 'false');
            
            // Validate password
            if (password === "") {
                passwordField.setAttribute('aria-invalid', 'true');
                passwordField.focus();
                alert("Please enter your password");
                e.preventDefault();
                return false;
            }
            
            if (password.length < 6) {
                passwordField.setAttribute('aria-invalid', 'true');
                passwordField.focus();
                alert("Password must be at least 6 characters long");
                e.preventDefault();
                return false;
            }
            
            passwordField.setAttribute('aria-invalid', 'false');
            
            return true;
        });
    </script>
</body>
</html>