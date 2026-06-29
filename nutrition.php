<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nutrition & Diet Module</title>
  <link rel="stylesheet" href="styles.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <!-- Skip Link Style and Focus Outline -->
  <style>
    .skip-link {
      position: absolute;
      left: -999px;
      top: auto;
      width: 1px;
      height: 1px;
      overflow: hidden;
      z-index: 999;
    }

    .skip-link:focus {
      left: 10px;
      top: 10px;
      width: auto;
      height: auto;
      background: #FFA500;
      color: black;
      padding: 10px 15px;
      border-radius: 6px;
      font-weight: bold;
      text-decoration: none;
    }

    button:focus,
    a:focus {
      outline: 3px solid #FFA500;
      outline-offset: 2px;
    }
  </style>
</head>
<body>

  <?php include 'header.php'; ?>

  <main id="main-content" class="container" role="main">
    <h1>Nutrition & Diet Plan</h1>

    <!-- Meal Plan Tabs with ARIA roles -->
    <section class="meal-plans">
      <h2>Daily Meal Plans</h2>
      <div class="tabs" role="tablist" aria-label="Meal plan goals">
        <button class="tab active" role="tab" aria-selected="true" tabindex="0" id="tab-maintenance" aria-controls="mealPlan" data-goal="maintenance">Maintenance</button>
        <button class="tab" role="tab" aria-selected="false" tabindex="-1" id="tab-weightLoss" aria-controls="mealPlan" data-goal="weightLoss">Weight Loss</button>
        <button class="tab" role="tab" aria-selected="false" tabindex="-1" id="tab-weightGain" aria-controls="mealPlan" data-goal="weightGain">Weight Gain</button>
      </div>
      <div id="mealPlan" class="card" role="tabpanel" aria-labelledby="tab-maintenance">
        <p>Select a goal above to view your meal plan.</p>
      </div>
    </section>

    <!-- Healthy Plate Visual -->
    <section class="visual-section">
      <h2>Healthy Plate Concept</h2>
      <img src="healthy_plate.jpg" alt="Healthy plate showing 50% fruits and vegetables, 25% grains, 25% protein, and a dairy serving" class="plate-img">
      <p class="caption">A balanced plate: ½ fruits & veggies, ¼ grains, ¼ protein + a serving of dairy.</p>
    </section>

    <!-- BMI Calculator -->
    <section id="bmi-calculator">
      <h2>Calculate Your BMI</h2>
      <p>Check your Body Mass Index (BMI) to understand your health category.</p>
      <a href="calc.html" class="bmi-card" aria-label="Click to open BMI calculator">
        <h3>BMI Calculator</h3>
        <p>Click to calculate your BMI based on your height and weight.</p>
      </a>
    </section>

    <!-- Balanced Diet Tips -->
    <section id="diet-tips">
      <h2>Balanced Diet Tips</h2>
      <div class="tips-grid">
        <a href="tip_variety.html" class="tip-card" aria-label="Tip about variety in diet">
          <h3>Variety</h3>
          <p>Eat from all food groups.</p>
        </a>
        <a href="tip_hydration.html" class="tip-card" aria-label="Tip about hydration">
          <h3>Hydration</h3>
          <p>Drink at least 8 glasses daily.</p>
        </a>
        <a href="tip_sugar.html" class="tip-card" aria-label="Tip about reducing sugar">
          <h3>Sugar</h3>
          <p>Limit sugar & processed foods.</p>
        </a>
        <a href="tip_fiber.html" class="tip-card" aria-label="Tip about fiber">
          <h3>Fiber</h3>
          <p>Eat more whole grains & veggies.</p>
        </a>
        <a href="tip_breakfast.html" class="tip-card" aria-label="Tip about eating breakfast">
          <h3>Breakfast</h3>
          <p>Start your day right.</p>
        </a>
      </div>
    </section>

    <!-- Additional Nutrition Tips -->
    <section id="additional-concepts-link">
      <h2>Explore More Concepts</h2>
      <div style="text-align:center;">
        <a href="additional_concepts.html" class="button" aria-label="View additional nutrition tips">View Additional Nutrition Tips</a>
      </div>
    </section>
  </main>
 <?php include 'footer.php'; ?>
  <script src="scriptn.js"></script>
</body>
</html>