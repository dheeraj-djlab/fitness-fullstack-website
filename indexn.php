<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FIT LAB - Nutrition & Diet Module</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="styles.css">
  <style>
    .user-menu {
      display: flex;
      align-items: center;
      gap: 15px;
    }
    .user-name {
      color: #fff;
      font-weight: 500;
    }
    .logout-btn {
      background: linear-gradient(135deg, #ff6b6b, #ee5a6f);
      color: white;
      border: none;
      padding: 10px 24px;
      border-radius: 25px;
      cursor: pointer;
      font-weight: 600;
      transition: all 0.3s ease;
    }
    .logout-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(238, 90, 111, 0.4);
    }
  </style>
</head>
<body>
  <header id="header">
    <nav>
      <div class="logo">
        <i class="fas fa-dumbbell"></i> FIT LAB
      </div>

      <ul class="nav-links" id="navLinks">
        <li><a href="index.php">HOME</a></li>
        <li><a href="about.php">ABOUTS US</a></li>
        <li><a href="workout.php">WORKOUT</a></li>
        <li><a href="updated_index.php">NUTRITION</a></li>
        <li><a href="yoga.php">YOGA</a></li>
        <li><a href="blog.php">BLOG</a></li>
        <li><a href="contact.php">CONTACT</a></li>
        <?php if (isLoggedIn()): ?>
          <li>
            <div class="user-menu">
              <span class="user-name">
                <i class="fas fa-user-circle"></i> 
                <?php echo htmlspecialchars($_SESSION['user_name']); ?>
              </span>
              <a href="logout.php">
                <button class="logout-btn">
                  <i class="fas fa-sign-out-alt"></i> Logout
                </button>
              </a>
            </div>
          </li>
        <?php else: ?>
          <li>
            <a href="login.php">
              <button class="join-btn btn-ripple">Join Now</button>
            </a>
          </li>
        <?php endif; ?>
      </ul>
      <div class="hamburger" id="hamburger">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </nav>
  </header>
  <div class="container">
    <h1> Nutrition & Diet Module</h1>

    <!-- Meal Plan Tabs -->
    <section class="meal-plans">
      <h2> Daily Meal Plans</h2>
      <div class="tabs">
        <button class="tab active" data-goal="maintenance">Maintenance</button>
        <button class="tab" data-goal="weightLoss">Weight Loss</button>
        <button class="tab" data-goal="weightGain">Weight Gain</button>
      </div>
      <div id="mealPlan" class="card"></div>
    </section>

    <!-- Healthy Plate Visual -->
    <section class="visual-section">
      <h2> Healthy Plate Concept</h2>
      <img src="healthy_plate.jpg" alt="Healthy Plate Image" class="plate-img">
      <p class="caption">A balanced plate: ½ fruits & veggies, ¼ grains, ¼ protein + a serving of dairy.</p>
    </section>

    <!-- Balanced Diet Tips -->
    <section id="diet-tips">
      <h2> Balanced Diet Tips</h2>
      <div class="tips-grid">
        <a href="images/tiphealthy_plate.jpg" class="tip-card">
          <h3> Variety</h3>
          <p>Eat from all food groups.</p>
        </a>
        <a href="imagestip_hydration.html" class="tip-card">
          <h3> Hydration</h3>
          <p>Drink at least 8 glasses daily.</p>
        </a>
        <a href="images/tip_sugar.jpg" class="tip-card">
          <h3> Sugar</h3>
          <p>Limit sugar & processed foods.</p>
        </a>
        <a href="images/tip_fiber.jpg" class="tip-card">
          <h3> Fiber</h3>
          <p>Eat more whole grains & veggies.</p>
        </a>
        <a href="images/tip_breakfast.jpg" class="tip-card">
          <h3> Breakfast</h3>
          <p>Start your day right.</p>
        </a>
      </div>
    </section>
  </div>

  <script src="script.js"></script>
</body>
</html>
