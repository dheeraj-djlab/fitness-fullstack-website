<?php
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FIT LAB Blog</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="blog.css">
</head>
<body>

<?php include 'header.php'; ?>

<section class="hero">
<div class="hero-content">
<h1 class="hero-title">FIT LAB Blog</h1>
<p class="hero-subtitle">Explore our expert tips on fitness, nutrition, yoga and wellness.</p>
</div>
</section>

<section class="container content-wrapper">
<div class="blog-content">
<div class="blog-grid" id="blog-grid"></div>
<button class="load-more-btn" id="load-more-btn">Load More Articles</button>
</div>


<div class="sidebar">
<!-- Sidebar Search -->
<div class="sidebar-search">
<input type="text" id="blog-search" placeholder="Search articles...">
<button id="search-btn"><i class="fas fa-search"></i></button>
</div>


<!-- Categories -->
<div class="sidebar-widget">
<h3 class="widget-title">Categories</h3>
<ul class="categories-list" id="category-list">
<li><a href="#" data-category="all">All</a></li>
<li><a href="#" data-category="workouts">Workouts</a></li>
<li><a href="#" data-category="nutrition">Nutrition</a></li>
<li><a href="#" data-category="lifestyle">Lifestyle</a></li>
<li><a href="#" data-category="yoga">Yoga</a></li>
</ul>
</div>



<!-- Popular Posts -->
<div class="sidebar-widget">
<h3 class="widget-title">Popular Posts</h3>
<ul class="categories-list" id="popular-list">
<li><a href="#" data-popular="0">Full Body Workout</a></li>
<li><a href="#" data-popular="2">Healthy Meal Prep</a></li>
<li><a href="#" data-popular="1">Yoga for Beginners</a></li>
<li><a href="#" data-popular="4">Meditation Techniques</a></li>
</ul>
</div>
</div>
</section>



<button class="scroll-to-top" id="scroll-to-top">
<i class="fas fa-arrow-up"></i></button>


<?php include 'footer.php'; ?>


<script src="blog.js"></script>
</body>
</html>
