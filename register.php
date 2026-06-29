<?php
/**
 * FIT LAB - Registration Page
 */
require_once 'config.php';

// If already logged in, redirect to index
if (isLoggedIn()) {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize($_POST['firstName']);
    $last_name = sanitize($_POST['lastName']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirmPassword'];
    $fitness_goal = sanitize($_POST['goal']);
    $terms = isset($_POST['terms']);
    
    // Validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($fitness_goal)) {
        $error = "Please fill in all required fields.";
    } elseif (!validateEmail($email)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (!$terms) {
        $error = "You must agree to the Terms & Conditions.";
    } else {
        // Check if email already exists
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $error = "An account with this email already exists.";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert new user
            $insert_stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, phone, password, fitness_goal) VALUES (?, ?, ?, ?, ?, ?)");
            $insert_stmt->bind_param("ssssss", $first_name, $last_name, $email, $phone, $hashed_password, $fitness_goal);
            
            if ($insert_stmt->execute()) {
                $user_id = $insert_stmt->insert_id;
                
                // Log activity
                logActivity($conn, $user_id, 'registration', 'New user registered');
                
                // Automatically log in the user
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_name'] = $first_name . ' ' . $last_name;
                $_SESSION['last_activity'] = time();
                
                // Redirect to index page
                header("Location: index.php");
                exit();
            } else {
                $error = "Registration failed. Please try again.";
            }
            
            $insert_stmt->close();
        }
        
        $check_stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - FIT LAB</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="register.css">
</head>
<body>
    <div class="register-container">
        <!-- Left Side - Registration Form -->
        <div class="register-left">
            <div class="register-form-container">
                <!-- Back to Home Button -->
                <a href="index.php" class="back-home">
                    <i class="fas fa-arrow-left"></i> Back to Home
                </a>

                <div class="form-header">
                    <h2>Create Your Account</h2>
                    <p>Join FIT LAB and start your transformation journey today</p>
                </div>

                <!-- Error Message -->
                <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
                <?php endif; ?>

                <form class="register-form" method="POST" action="register.php">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="firstName">First Name *</label>
                            <div class="input-with-icon">
                                <i class="fas fa-user"></i>
                                <input 
                                    type="text" 
                                    id="firstName" 
                                    name="firstName"
                                    placeholder="John" 
                                    required
                                    aria-required="true"
                                    aria-describedby="firstNameHint"
                                    aria-invalid="false"
                                    value="<?php echo isset($_POST['firstName']) ? htmlspecialchars($_POST['firstName']) : ''; ?>"
                                >
                            </div>
                            <small class="validation-hint" id="firstNameHint" role="alert" aria-live="polite"></small>
                        </div>

                        <div class="form-group">
                            <label for="lastName">Last Name *</label>
                            <div class="input-with-icon">
                                <i class="fas fa-user"></i>
                                <input 
                                    type="text" 
                                    id="lastName" 
                                    name="lastName"
                                    placeholder="Doe" 
                                    required
                                    aria-required="true"
                                    aria-describedby="lastNameHint"
                                    aria-invalid="false"
                                    value="<?php echo isset($_POST['lastName']) ? htmlspecialchars($_POST['lastName']) : ''; ?>"
                                >
                            </div>
                            <small class="validation-hint" id="lastNameHint" role="alert" aria-live="polite"></small>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <div class="input-with-icon">
                            <i class="fas fa-envelope"></i>
                            <input 
                                type="email" 
                                id="email" 
                                name="email"
                                placeholder="john.doe@example.com" 
                                required
                                aria-required="true"
                                aria-describedby="emailHint"
                                aria-invalid="false"
                                value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                            >
                        </div>
                        <small class="validation-hint" id="emailHint" role="alert" aria-live="polite"></small>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <div class="input-with-icon">
                            <i class="fas fa-phone"></i>
                            <input 
                                type="tel" 
                                id="phone" 
                                name="phone"
                                placeholder="+1 (555) 123-4567"
                                aria-describedby="phoneHint"
                                aria-invalid="false"
                                value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                            >
                        </div>
                        <small class="validation-hint" id="phoneHint" role="alert" aria-live="polite"></small>
                    </div>

                    <div class="form-group">
                        <label for="password">Password *</label>
                        <div class="input-with-icon">
                           
                            <input 
                                type="password" 
                                id="password" 
                                name="password"
                                placeholder="Create a strong password" 
                                required
                                aria-required="true"
                                aria-describedby="passwordHint"
                                aria-invalid="false"
                                minlength="8"
                            >
                            <i class="fas fa-eye toggle-password" id="togglePassword" role="button" tabindex="0" aria-label="Toggle password visibility"></i>
                        </div>
                        <small class="password-hint" id="passwordHint" role="status" aria-live="polite">Use 8+ characters with mix of letters, numbers & symbols</small>
                    </div>

                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password *</label>
                        <div class="input-with-icon">
                           
                            <input 
                                type="password" 
                                id="confirmPassword" 
                                name="confirmPassword"
                                placeholder="Confirm your password" 
                                required
                                aria-required="true"
                                aria-describedby="confirmPasswordHint"
                                aria-invalid="false"
                            >
                            <i class="fas fa-eye toggle-password" id="toggleConfirmPassword" role="button" tabindex="0" aria-label="Toggle confirm password visibility"></i>
                        </div>
                        <small class="validation-hint" id="confirmPasswordHint" role="alert" aria-live="polite"></small>
                    </div>

                    <div class="form-group">
                        <label for="goal">Fitness Goal *</label>
                        <div class="input-with-icon">
                            <i class="fas fa-bullseye"></i>
                            <select id="goal" name="goal" required aria-required="true" aria-invalid="false">
                                <option value="">Select your primary goal</option>
                                <option value="weight-loss" <?php echo (isset($_POST['goal']) && $_POST['goal'] === 'weight-loss') ? 'selected' : ''; ?>>Weight Loss</option>
                                <option value="muscle-gain" <?php echo (isset($_POST['goal']) && $_POST['goal'] === 'muscle-gain') ? 'selected' : ''; ?>>Muscle Gain</option>
                                <option value="general-fitness" <?php echo (isset($_POST['goal']) && $_POST['goal'] === 'general-fitness') ? 'selected' : ''; ?>>General Fitness</option>
                                <option value="endurance" <?php echo (isset($_POST['goal']) && $_POST['goal'] === 'endurance') ? 'selected' : ''; ?>>Build Endurance</option>
                                <option value="flexibility" <?php echo (isset($_POST['goal']) && $_POST['goal'] === 'flexibility') ? 'selected' : ''; ?>>Improve Flexibility</option>
                            </select>
                        </div>
                    </div>

                    <div class="terms-checkbox">
                        <label class="checkbox-container">
                            <input type="checkbox" id="terms" name="terms" required>
                            <span class="checkmark"></span>
                            I agree to the <a href="#">Terms & Conditions</a> and <a href="#">Privacy Policy</a>
                        </label>
                    </div>

                    <button type="submit" class="register-btn">
                        <span>Create Account</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>

                    <div class="login-link">
                        Already have an account? 
                        <a href="login.php">Login</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Side - Benefits -->
        <div class="register-right">
            <div class="benefits-overlay">
                <div class="brand-logo">
                    <i class="fas fa-dumbbell"></i>
                    <h1>FIT LAB</h1>
                </div>

                <h2>Start Your Fitness Journey</h2>
                <p class="subtitle">Join thousands of members transforming their lives</p>

                <div class="benefits-grid">
                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h3>Expert Trainers</h3>
                        <p>Get personalized coaching from certified professionals</p>
                    </div>

                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-dumbbell"></i>
                        </div>
                        <h3>Custom Programs</h3>
                        <p>Workout plans tailored to your specific goals</p>
                    </div>

                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-apple-alt"></i>
                        </div>
                        <h3>Nutrition Guidance</h3>
                        <p>Expert meal plans and dietary advice</p>
                    </div>

                    <div class="benefit-card">
                        <div class="benefit-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3>Track Progress</h3>
                        <p>Monitor your fitness journey with detailed analytics</p>
                    </div>
                </div>

                <div class="stats">
                    <div class="stat-item">
                        <h3>5000+</h3>
                        <p>Active Members</p>
                    </div>
                    <div class="stat-item">
                        <h3>50+</h3>
                        <p>Expert Trainers</p>
                    </div>
                    <div class="stat-item">
                        <h3>98%</h3>
                        <p>Success Rate</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // ============================================
        // SIMPLE FORM VALIDATION SCRIPT
        // ============================================

        // 1. Password Toggle - Show/Hide Password (with keyboard support)
        function togglePasswordVisibility(toggleBtn, inputId) {
            const input = document.getElementById(inputId);
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            toggleBtn.classList.toggle('fa-eye');
            toggleBtn.classList.toggle('fa-eye-slash');
            toggleBtn.setAttribute('aria-label', type === 'password' ? 'Show password' : 'Hide password');
        }

        // Click event for password toggle
        document.getElementById('togglePassword').addEventListener('click', function() {
            togglePasswordVisibility(this, 'password');
        });

        // Keyboard support (Enter/Space) for password toggle
        document.getElementById('togglePassword').addEventListener('keypress', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                togglePasswordVisibility(this, 'password');
            }
        });

        // Click event for confirm password toggle
        document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
            togglePasswordVisibility(this, 'confirmPassword');
        });

        // Keyboard support (Enter/Space) for confirm password toggle
        document.getElementById('toggleConfirmPassword').addEventListener('keypress', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                togglePasswordVisibility(this, 'confirmPassword');
            }
        });

        // 2. Password Strength Checker Function
        function checkPasswordStrength(password) {
            let strength = 'Weak';
            let score = 0;

            // Check length
            if (password.length >= 8) score++;
            if (password.length >= 12) score++;

            // Check for lowercase letters
            if (/[a-z]/.test(password)) score++;

            // Check for uppercase letters
            if (/[A-Z]/.test(password)) score++;

            // Check for numbers
            if (/[0-9]/.test(password)) score++;

            // Check for special characters
            if (/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)) score++;

            // Determine strength based on score
            if (score >= 5) {
                strength = 'Strong';
            } else if (score >= 3) {
                strength = 'Medium';
            } else {
                strength = 'Weak';
            }

            return { strength: strength, score: score };
        }

        // 3. Real-time First Name Validation
        document.getElementById('firstName').addEventListener('input', function() {
            const firstName = this.value.trim();
            const hint = document.getElementById('firstNameHint');

            if (firstName.length === 0) {
                hint.textContent = '';
                this.style.borderColor = '#333333';
                this.setAttribute('aria-invalid', 'false');
            } else if (firstName.length === 1) {
                hint.textContent = '⚠️ First name must be at least 2 characters';
                hint.style.color = '#ff4444';
                this.style.borderColor = '#ff4444';
                this.setAttribute('aria-invalid', 'true');
            } else {
                hint.textContent = '✅ Valid first name';
                hint.style.color = '#44ff44';
                this.style.borderColor = '#44ff44';
                this.setAttribute('aria-invalid', 'false');
            }
        });

        // 4. Real-time Last Name Validation
        document.getElementById('lastName').addEventListener('input', function() {
            const lastName = this.value.trim();
            const hint = document.getElementById('lastNameHint');

            if (lastName.length === 0) {
                hint.textContent = '';
                this.style.borderColor = '#333333';
                this.setAttribute('aria-invalid', 'false');
            } else if (lastName.length === 1) {
                hint.textContent = '⚠️ Last name must be at least 2 characters';
                hint.style.color = '#ff4444';
                this.style.borderColor = '#ff4444';
                this.setAttribute('aria-invalid', 'true');
            } else {
                hint.textContent = '✅ Valid last name';
                hint.style.color = '#44ff44';
                this.style.borderColor = '#44ff44';
                this.setAttribute('aria-invalid', 'false');
            }
        });

        // 5. Real-time Email Validation
        document.getElementById('email').addEventListener('input', function() {
            const email = this.value.trim();
            const hint = document.getElementById('emailHint');

            if (email.length === 0) {
                hint.textContent = '';
                this.style.borderColor = '#333333';
                this.setAttribute('aria-invalid', 'false');
            } else if (!email.includes('@') || !email.includes('.')) {
                hint.textContent = '⚠️ Email must contain @ and . (e.g., user@example.com)';
                hint.style.color = '#ff4444';
                this.style.borderColor = '#ff4444';
                this.setAttribute('aria-invalid', 'true');
            } else if (email.indexOf('@') > email.lastIndexOf('.')) {
                hint.textContent = '⚠️ Invalid email format (. should come after @)';
                hint.style.color = '#ff4444';
                this.style.borderColor = '#ff4444';
                this.setAttribute('aria-invalid', 'true');
            } else {
                hint.textContent = '✅ Valid email address';
                hint.style.color = '#44ff44';
                this.style.borderColor = '#44ff44';
                this.setAttribute('aria-invalid', 'false');
            }
        });

        // 6. Real-time Phone Number Validation
        document.getElementById('phone').addEventListener('input', function() {
            const phone = this.value.trim();
            const hint = document.getElementById('phoneHint');
            const digits = phone.replace(/\D/g, ''); // Remove non-digit characters

            if (phone.length === 0) {
                hint.textContent = '(Optional)';
                hint.style.color = '#666666';
                this.style.borderColor = '#333333';
                this.setAttribute('aria-invalid', 'false');
            } else if (digits.length < 10) {
                hint.textContent = '⚠️ Phone number must be at least 10 digits';
                hint.style.color = '#ff4444';
                this.style.borderColor = '#ff4444';
                this.setAttribute('aria-invalid', 'true');
            } else {
                hint.textContent = '✅ Valid phone number';
                hint.style.color = '#44ff44';
                this.style.borderColor = '#44ff44';
                this.setAttribute('aria-invalid', 'false');
            }
        });

        // 7. Real-time Password Strength Display
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const result = checkPasswordStrength(password);
            const hint = document.querySelector('.password-hint');

            if (password.length > 0) {
                if (result.strength === 'Weak') {
                    hint.textContent = 'Password Strength: Weak ⚠️ (Add uppercase, numbers & symbols)';
                    hint.style.color = '#ff4444';
                } else if (result.strength === 'Medium') {
                    hint.textContent = 'Password Strength: Medium 👍 (Good, but can be stronger)';
                    hint.style.color = '#ffaa00';
                } else {
                    hint.textContent = 'Password Strength: Strong ✅ (Excellent password!)';
                    hint.style.color = '#44ff44';
                }
            } else {
                hint.textContent = 'Use 8+ characters with mix of letters, numbers & symbols';
                hint.style.color = '#666666';
            }

            // Also check confirm password if it has value
            const confirmPassword = document.getElementById('confirmPassword').value;
            if (confirmPassword.length > 0) {
                checkPasswordMatch();
            }
        });

        // 8. Real-time Confirm Password Validation
        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const hint = document.getElementById('confirmPasswordHint');
            const confirmField = document.getElementById('confirmPassword');

            if (confirmPassword.length === 0) {
                hint.textContent = '';
                confirmField.style.borderColor = '#333333';
                confirmField.setAttribute('aria-invalid', 'false');
            } else if (password !== confirmPassword) {
                hint.textContent = '⚠️ Passwords do not match';
                hint.style.color = '#ff4444';
                confirmField.style.borderColor = '#ff4444';
                confirmField.setAttribute('aria-invalid', 'true');
            } else {
                hint.textContent = '✅ Passwords match';
                hint.style.color = '#44ff44';
                confirmField.style.borderColor = '#44ff44';
                confirmField.setAttribute('aria-invalid', 'false');
            }
        }

        document.getElementById('confirmPassword').addEventListener('input', checkPasswordMatch);

        // 4. Form Validation on Submit
        document.querySelector('.register-form').addEventListener('submit', function(e) {
            
            // Get all input values
            const firstName = document.getElementById('firstName').value.trim();
            const lastName = document.getElementById('lastName').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const goal = document.getElementById('goal').value;
            const terms = document.getElementById('terms').checked;

            // Check First Name - must not be empty
            if (firstName == "" || firstName.length < 2) {
                e.preventDefault();
                const hint = document.getElementById('firstNameHint');
                hint.textContent = '⚠️ First name must be at least 2 characters';
                hint.style.color = '#ff4444';
                document.getElementById('firstName').style.borderColor = '#ff4444';
                document.getElementById('firstName').focus();
                return false;
            }

            // Check Last Name - must not be empty
            if (lastName == "" || lastName.length < 2) {
                e.preventDefault();
                const hint = document.getElementById('lastNameHint');
                hint.textContent = '⚠️ Last name must be at least 2 characters';
                hint.style.color = '#ff4444';
                document.getElementById('lastName').style.borderColor = '#ff4444';
                document.getElementById('lastName').focus();
                return false;
            }

            // Check Email - must contain @ and .
            if (email == "" || !email.includes('@') || !email.includes('.')) {
                e.preventDefault();
                const hint = document.getElementById('emailHint');
                hint.textContent = '⚠️ Email must contain @ and . (e.g., user@example.com)';
                hint.style.color = '#ff4444';
                document.getElementById('email').style.borderColor = '#ff4444';
                document.getElementById('email').focus();
                return false;
            }

            // Check Password Strength - must be at least Medium
            const passwordStrength = checkPasswordStrength(password);
            
            if (password == "" || password.length < 8) {
                e.preventDefault();
                alert('Password must be at least 8 characters long');
                document.getElementById('password').focus();
                return false;
            }

            if (passwordStrength.strength === 'Weak') {
                e.preventDefault();
                alert('Password is too weak! Please use uppercase letters, numbers, and special characters.');
                document.getElementById('password').focus();
                return false;
            }

            // Check Confirm Password - must match password
            if (confirmPassword == "" || password !== confirmPassword) {
                e.preventDefault();
                const hint = document.getElementById('confirmPasswordHint');
                hint.textContent = '⚠️ Passwords do not match';
                hint.style.color = '#ff4444';
                document.getElementById('confirmPassword').style.borderColor = '#ff4444';
                document.getElementById('confirmPassword').focus();
                return false;
            }

            // Check Fitness Goal - must be selected
            if (goal == "") {
                e.preventDefault();
                alert('Please select your fitness goal');
                document.getElementById('goal').focus();
                return false;
            }

            // Check Terms & Conditions - must be checked
            if (!terms) {
                e.preventDefault();
                alert('You must agree to the Terms & Conditions');
                return false;
            }

            // All validations passed - form will submit
            return true;
        });
    </script>
</body>
</html>
