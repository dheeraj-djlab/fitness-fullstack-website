// ==========================
// Contact / Feedback Form with Popup
// ==========================

const contactForm = document.getElementById('contactForm');
const formMsg = document.getElementById('formMsg');
const stars = document.querySelectorAll('.rating i');
const ratingInput = document.getElementById('ratingValue');

// Popup elements
const popup = document.getElementById('feedbackPopup');
const popupName = document.getElementById('popupName');
const popupEmail = document.getElementById('popupEmail');
const popupMessage = document.getElementById('popupMessage');
const popupRating = document.getElementById('popupRating');
const closeBtn = document.querySelector('.close-btn');

let rating = 0;

// ===== STAR RATING FUNCTIONALITY =====
stars.forEach(star => {
  const val = parseInt(star.dataset.value);

  // Hover effect
  star.addEventListener('mouseover', () => {
    stars.forEach(s => {
      s.classList.toggle('hovered', parseInt(s.dataset.value) <= val);
    });
  });

  star.addEventListener('mouseout', () => {
    stars.forEach(s => s.classList.remove('hovered'));
  });

  // Click to select rating
  star.addEventListener('click', () => {
    rating = val;
    ratingInput.value = rating;
    stars.forEach(s => {
      s.classList.toggle('selected', parseInt(s.dataset.value) <= rating);
    });
  });
});

// ===== FORM SUBMISSION =====
contactForm.addEventListener('submit', (e) => {
  e.preventDefault();

  const name = document.getElementById('name').value.trim();
  const email = document.getElementById('email').value.trim();
  const message = document.getElementById('message').value.trim();
  const ratingValue = ratingInput.value || "Not rated";

  // Fill popup content
  popupName.textContent = name;
  popupEmail.textContent = email;
  popupMessage.textContent = message;
  popupRating.innerHTML = `${'★'.repeat(ratingValue) + '☆'.repeat(5 - ratingValue)}`;

  // Show popup
  popup.style.display = "flex";

  // Reset form
  contactForm.reset();
  rating = 0;
  stars.forEach(s => s.classList.remove('selected'));
  formMsg.textContent = ""; // Hide inline message
});

// ===== CLOSE POPUP =====
closeBtn.addEventListener('click', () => {
  popup.style.display = "none";
});

// Close popup when clicking outside
window.addEventListener('click', (e) => {
  if (e.target === popup) popup.style.display = "none";
});
