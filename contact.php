<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us - FIT LAB</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="ContactStyle.css">
</head>
<body>
<?php include 'header.php'; ?>

<main id="contactMain">
  <section id="contact">
    <h2>Contact / Feedback</h2>
    <form id="contactForm">
      <label for="name">Name</label>
      <input type="text" id="name" required>

      <label for="email">Email</label>
      <input type="email" id="email" required>

      <label for="message">Message</label>
      <textarea id="message" rows="5" required></textarea>

      <label for="ratingValue" class="rating-label">Rating</label>
      <div class="rating">
        <i class="fa-regular fa-star" data-value="1"></i>
        <i class="fa-regular fa-star" data-value="2"></i>
        <i class="fa-regular fa-star" data-value="3"></i>
        <i class="fa-regular fa-star" data-value="4"></i>
        <i class="fa-regular fa-star" data-value="5"></i>
      </div>
      <input type="hidden" id="ratingValue">

      <button type="submit">Send</button>
      <p id="formMsg"></p>
    </form>

    <div class="socials">
      <a href="https://instagram.com" title="Instagram"><i class="fab fa-instagram"></i></a>
      <a href="https://x.com" title="Twitter"><i class="fab fa-twitter"></i></a>
      <a href="https://youtube.com" title="YouTube"><i class="fab fa-youtube"></i></a>
    </div>

    <!-- Feedback Popup -->
    <div id="feedbackPopup" class="popup">
      <div class="popup-content">
        <span class="close-btn">&times;</span>
        <h3>Feedback Summary</h3>
        <p><strong>Name:</strong> <span id="popupName"></span></p>
        <p><strong>Email:</strong> <span id="popupEmail"></span></p>
        <p><strong>Message:</strong> <span id="popupMessage"></span></p>
        <p><strong>Rating:</strong> <span id="popupRating"></span></p>
      </div>
    </div>

  </section>
</main>

<?php include 'footer.php'; ?>

<script src="ContactJS.js"></script>
</body>
</html>
