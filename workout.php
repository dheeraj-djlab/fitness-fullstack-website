<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FIT LAB - Workout Programs</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="workoutStyle.css">
</head>
<body>
  <?php include 'header.php'; ?>

  <!-- ===== Search Bar Section ===== -->
<div class="search-filter-bar">
  <input type="text" id="searchInput" placeholder="Search exercises..." />
  <button id="searchBtn">Search</button>
</div>

<main>
  <section id="workouts">
    
    <!-- Sidebar Filters -->
    <aside class="sidebar">
      <h3>Filters</h3>

      <h4>Training Type</h4>
      <label><input type="checkbox" class="filter-type" value="Cardio"> Cardio</label>
      <label><input type="checkbox" class="filter-type" value="Strength"> Strength</label>
      <label><input type="checkbox" class="filter-type" value="Flexibility"> Flexibility</label>

      <h4>Equipment</h4>
      <label><input type="checkbox" class="filter-equipment" value="Dumbbell"> Dumbbell</label>
      <label><input type="checkbox" class="filter-equipment" value="Mat"> Mat</label>
      <label><input type="checkbox" class="filter-equipment" value="None"> None</label>

      <h4>Body Focus</h4>
      <label><input type="checkbox" class="filter-body" value="Arms"> Arms</label>
      <label><input type="checkbox" class="filter-body" value="Legs"> Legs</label>
      <label><input type="checkbox" class="filter-body" value="Core"> Core</label>
      <label><input type="checkbox" class="filter-body" value="Full Body"> Full Body</label>

      <h4>Difficulty</h4>
      <label><input type="checkbox" class="filter-diff" value="All"> All</label>
      <label><input type="checkbox" class="filter-diff" value="Beginner"> Beginner</label>
      <label><input type="checkbox" class="filter-diff" value="Intermediate"> Intermediate</label>
      <label><input type="checkbox" class="filter-diff" value="Advanced"> Advanced</label>
    </aside>

    <!-- Workout Cards -->
    <div class="workout-cards" id="workoutGrid"></div>
    
  </section>

  <!-- Weekly Routine Table -->
  <div class="routine-section">
    <h3>Weekly Routine</h3>
    <select id="levelSelect">
      <option value="beginner">Beginner</option>
      <option value="intermediate">Intermediate</option>
      <option value="advanced">Advanced</option>
    </select>
    <button id="downloadCsv">Download CSV</button>
    <table id="routineTable">
      <thead>
        <tr><th>Day</th><th>Focus</th><th>Exercises</th><th>Duration/Notes</th></tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>
</main>

  <!-- Any page-specific content -->

<?php

include 'footer.php';
?>

  <!-- Modal for Video Preview -->
  <div class="modal" id="demoModal">
    <div class="modal-content">
      <button id="closeModal">✕</button>
      <h3 id="demoTitle"></h3>
      <div id="demoContent"></div>
    </div>
  </div>

  <script src="WorkoutJS.js"></script>
</body>
</html>
