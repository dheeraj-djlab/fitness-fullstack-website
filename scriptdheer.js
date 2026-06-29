// ========== INDEX.PHP SPECIFIC FUNCTIONALITY ==========
// Note: Navigation functionality (hamburger, smooth scroll, header scroll) is now in header.php

// BMI Calculator Function
function calculateBMI() {
    const weight = parseFloat(document.getElementById('weight').value);
    const height = parseFloat(document.getElementById('height').value) / 100;
    
    if (weight && height && weight > 0 && height > 0) {
        const bmi = (weight / (height * height)).toFixed(1);
        const result = document.getElementById('bmiResult');
        const bmiValue = document.getElementById('bmiValue');
        const bmiCategory = document.getElementById('bmiCategory');
        
        bmiValue.textContent = bmi;
        
        let category = '';
        if (bmi < 18.5) {
            category = 'Underweight';
        } else if (bmi < 25) {
            category = 'Normal weight';
        } else if (bmi < 30) {
            category = 'Overweight';
        } else {
            category = 'Obese';
        }
        
        bmiCategory.textContent = `Category: ${category}`;
        result.classList.add('show');
    } else {
        alert('Please enter valid weight and height values');
    }
}

// Modal Functions
function openModal() {
    document.getElementById('joinModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('joinModal').classList.remove('show');
    document.body.style.overflow = 'auto';
}

// Contact Form Submit Handler
function handleSubmit(e) {
    e.preventDefault();
    alert('Thank you for your message! We will get back to you soon.');
    e.target.reset();
}

// Join Form Submit Handler
function handleJoinSubmit(e) {
    e.preventDefault();
    alert('Welcome to FIT LAB! We will contact you shortly.');
    closeModal();
    e.target.reset();
}

// Close Modal When Clicking Outside
window.onclick = function(event) {
    const modal = document.getElementById('joinModal');
    if (event.target == modal) {
        closeModal();
    }
}

// Escape key to close modal
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeModal();
    }
});

// Add smooth reveal animation on scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            // Handle section reveal animations
            if (entry.target.classList.contains('section-reveal')) {
                entry.target.classList.add('revealed');
            }
            
            // Handle card animations
            if (entry.target.classList.contains('about-card') || 
                entry.target.classList.contains('workout-card') || 
                entry.target.classList.contains('nutrition-card') || 
                entry.target.classList.contains('trainer-card') || 
                entry.target.classList.contains('blog-card')) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        }
    });
}, observerOptions);

// Observe all cards and sections for animation
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.about-card, .workout-card, .nutrition-card, .trainer-card, .blog-card');
    const sections = document.querySelectorAll('.section-reveal');
    
    cards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });
    
    sections.forEach(section => {
        observer.observe(section);
    });

    // Initial header animation trigger
    const header = document.getElementById('header');
    if (header) {
        header.classList.add('revealed');
    }
});