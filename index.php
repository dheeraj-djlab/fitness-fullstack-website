<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FIT LAB - Online fitness training, nutrition plans, and wellness programs to transform your body and mind">
    <title>FIT LAB - Transform Your Body</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main id="main-content">
    <section class="hero" id="home" aria-label="Hero section">
    <div class="hero-content">
        <h1 id="main-heading">Achieve Your Best Self,<br>Anywhere, Anytime</h1>
        <p>FIT LAB brings expert-led fitness and nutrition guidance online — personalized for your goals and lifestyle.</p>
        <a href="login.php" class="cta-btn" role="button" aria-label="Start your fitness transformation journey">Start Your Transformation</a>
    </div>
</section>


    <section id="about" aria-labelledby="about-heading">
    <div class="container">
        <div class="section-header">
            <h2 id="about-heading">Why Choose FIT LAB?</h2>
            <p>Your personal fitness journey — guided, tracked, and transformed online.</p>
        </div>

        <div class="about-cards">
            <div class="about-card" role="article">
                <i class="fas fa-dumbbell" aria-hidden="true"></i>
                <h3 style="text-transform: uppercase;">1:1 Virtual Coaching</h3>
                <p>Train anytime, anywhere with certified online coaches who design your workouts and track your progress live.</p>
            </div>

            <div class="about-card" role="article">
                <i class="fas fa-users" aria-hidden="true"></i>
                <h3 style="text-transform: uppercase;">Interactive Group Sessions</h3>
                <p>Join our global fitness community through fun, high-energy live classes that keep you motivated and accountable.</p>
            </div>

            <div class="about-card" role="article">
                <i class="fas fa-apple-alt" aria-hidden="true"></i>
                <h3 style="text-transform: uppercase;">Smart Nutrition Guidance</h3>
                <p>Receive personalized diet plans and weekly nutrition check-ins to fuel your goals and maximize your results.</p>
            </div>
        </div>
    </div>
</section>


   <section id="workout" aria-labelledby="workout-heading">
    <div class="container">
        <div class="section-header">
            <h2 id="workout-heading">Our Workout Programs</h2>
            <p>Effective online workouts for every goal.</p>
        </div>

        <div class="workout-cards">
            <div class="workout-card yoga-bg">
                <div class="workout-card-content">
                    <i class="fas fa-spa" aria-hidden="true"></i>
                    <h3>YOGA AND MEDITATION</h3>
                    <p style="text-transform: uppercase;">Boost flexibility and balance with guided online sessions.</p>
                    <div class="workout-badges">
                        <span class="badge">60 min</span>
                        <span class="badge">Beginner</span>
                        <span class="badge">200 cal</span>
                    </div>
                    <a href="yoga.php" class="workout-btn" aria-label="Start Yoga program">Start Yoga →</a>
                </div>
            </div>

            <div class="workout-card strength-bg">
                <div class="workout-card-content">
                    <i class="fas fa-dumbbell" aria-hidden="true"></i>
                    <h3 style="text-transform: uppercase;">Strength Training</h3>
                    <p style="text-transform: uppercase;">Build strength and tone your body online.</p>
                    <div class="workout-badges">
                        <span class="badge">45 min</span>
                        <span class="badge">Advanced</span>
                        <span class="badge">400 cal</span>
                    </div>
                    <a href="workout.php" class="workout-btn" aria-label="Start Strength Training program">Start Strength →</a>
                </div>
            </div>

            <div class="workout-card cardio-bg">
                <div class="workout-card-content">
                    <i class="fas fa-heartbeat" aria-hidden="true"></i>
                    <h3 style="text-transform: uppercase;">Cardio</h3>
                    <p style="text-transform: uppercase;">Boost endurance and burn calories effectively.</p>
                    <div class="workout-badges">
                        <span class="badge">40 min</span>
                        <span class="badge">All Levels</span>
                        <span class="badge">450 cal</span>
                    </div>
                    <a href="workout.php" class="workout-btn" aria-label="Start Cardio program">Start Cardio →</a>
                </div>
            </div>

            <div class="workout-card dance-bg">
                <div class="workout-card-content">
                    <i class="fas fa-music" aria-hidden="true"></i>
                    <h3 style="text-transform: uppercase;">ZHUMBA Fitness</h3>
                    <p style="text-transform: uppercase;">Fun, energetic workouts that lift your mood.</p>
                    <div class="workout-badges">
                        <span class="badge">55 min</span>
                        <span class="badge">All Levels</span>
                        <span class="badge">500 cal</span>
                    </div>
                    <a href="Zumba.php" class="workout-btn" aria-label="Start Dance Fitness program">Start Dance →</a>
                </div>
            </div>
        </div>
    </div>
</section>

    <section id="nutrition" aria-labelledby="nutrition-heading">
    <div class="container">
        <div class="section-header">
            <h2 id="nutrition-heading">Nutrition & Diet Plans</h2>
            <p>Personalized meal plans to fuel your body and achieve your goals online</p>
        </div>

        <div class="nutrition-cards">
            <div class="nutrition-card" role="article">
                <i class="fas fa-weight-scale" aria-hidden="true"></i>
                <h3 style="text-transform: uppercase;">Weight Loss Plan</h3>
                <p style="text-transform: uppercase;">Online-guided calorie deficit plans designed to help you shed fat effectively.</p>
                <ul>
                    <li>1500–1800 calories/day</li>
                    <li>High protein, moderate carbs</li>
                    <li>5–6 balanced meals/day</li>
                    <li>Weekly meal prep guides & tips</li>
                </ul>
                <a href="nutrition.php" class="workout-btn" style="margin-top: 24px; display: inline-block; text-decoration: none;">Start Losing →</a>
            </div>

            <div class="nutrition-card" role="article">
                <i class="fas fa-drumstick-bite" aria-hidden="true"></i>
                <h3 style="text-transform: uppercase;">Muscle Gain Plan</h3>
                <p style="text-transform: uppercase;">Structured online meal plans to maximize muscle growth and recovery.</p>
                <ul>
                    <li>2500–3000 calories/day</li>
                    <li>High protein, high carbs</li>
                    <li>6–7 meals/day for optimal gains</li>
                    <li>Pre & post-workout nutrition guidance</li>
                </ul>
                <a href="nutrition.php" class="workout-btn" style="margin-top: 24px; display: inline-block; text-decoration: none;">Start Gaining →</a>
            </div>

            <div class="nutrition-card" role="article">
                <i class="fas fa-balance-scale" aria-hidden="true"></i>
                <h3 style="text-transform: uppercase;">Balanced Nutrition</h3>
                <p style="text-transform: uppercase;">Maintain your ideal weight with easy-to-follow online plans.</p>
                <ul>
                    <li>2000–2200 calories/day</li>
                    <li>Balanced macros (40/30/30)</li>
                    <li>4–5 meals/day</li>
                    <li>Flexible options to fit your lifestyle</li>
                </ul>
                <a href="nutrition.php" class="workout-btn" style="margin-top: 24px; display: inline-block; text-decoration: none;">Stay Balanced →</a>
            </div>

            <div class="nutrition-card" role="article">
                <i class="fas fa-leaf" aria-hidden="true"></i>
                <h3 style="text-transform: uppercase;">Vegan & Vegetarian Plan</h3>
                <p style="text-transform: uppercase;">Plant-based online nutrition plans for strength, energy, and performance.</p>
                <ul>
                    <li>1800–2400 calories/day</li>
                    <li>Plant-based protein sources</li>
                    <li>5 nutrient-rich meals/day</li>
                    <li>B12 & iron-rich guidance included</li>
                </ul>
                <a href="nutrition.php" class="workout-btn" style="margin-top: 24px; display: inline-block; text-decoration: none;">Go Plant-Powered →</a>
            </div>
        </div>
    </div>
</section>

    <section id="trainer" aria-labelledby="trainer-heading">
    <div class="container">
        <div class="section-header">
            <h2 id="trainer-heading">Meet Our Expert Trainers</h2>
            <p>Certified professionals guiding you online, anytime, anywhere</p>
        </div>

        <div class="trainer-cards">
            <div class="trainer-card">
                <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=300" alt="Sarah Johnson - Strength and Conditioning Coach" class="trainer-img">
                <h3>Sarah Johnson</h3>
                <p class="specialization">Strength & Conditioning Coach</p>
                <p>10+ years experience | NASM Certified | Online Training Specialist</p>
                <div class="trainer-social">
                    <a href="#" aria-label="Sarah Johnson's Instagram profile"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                    <a href="#" aria-label="Sarah Johnson's Facebook profile"><i class="fab fa-facebook" aria-hidden="true"></i></a>
                    <a href="#" aria-label="Sarah Johnson's Twitter profile"><i class="fab fa-twitter" aria-hidden="true"></i></a>
                </div>
            </div>

            <div class="trainer-card">
                <img src="https://images.unsplash.com/photo-1567598508481-65985588e295?w=300" alt="Mike Chen - CrossFit and HIIT Coach" class="trainer-img">
                <h3>Mike Chen</h3>
                <p class="specialization">CrossFit & HIIT Coach</p>
                <p>8+ years experience | CrossFit Level 3 | Remote Coaching Available</p>
                <div class="trainer-social">
                    <a href="#" aria-label="Mike Chen's Instagram profile"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                    <a href="#" aria-label="Mike Chen's Facebook profile"><i class="fab fa-facebook" aria-hidden="true"></i></a>
                    <a href="#" aria-label="Mike Chen's Twitter profile"><i class="fab fa-twitter" aria-hidden="true"></i></a>
                </div>
            </div>

            <div class="trainer-card">
                <img src="https://images.unsplash.com/photo-1594381898411-846e7d193883?w=300" alt="Emma Martinez - Yoga and Pilates Instructor" class="trainer-img">
                <h3>Emma Martinez</h3>
                <p class="specialization">Yoga & Pilates Instructor</p>
                <p>12+ years experience | RYT 500 | Online Sessions Available</p>
                <div class="trainer-social">
                    <a href="#" aria-label="Emma Martinez's Instagram profile"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                    <a href="#" aria-label="Emma Martinez's Facebook profile"><i class="fab fa-facebook" aria-hidden="true"></i></a>
                    <a href="#" aria-label="Emma Martinez's Twitter profile"><i class="fab fa-twitter" aria-hidden="true"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>


    <section id="blog" aria-labelledby="blog-heading">
        <div class="container">
            <div class="section-header">
                <h2 id="blog-heading">Fitness Blog & Tips</h2>
                <p>Expert Advice & Latest Trends</p>
            </div>
            <div class="blog-cards">
                <article class="blog-card">
                    <div class="blog-img-container">
                        <span class="blog-category">Nutrition</span>
                        <img src="https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=800" alt="Colorful superfoods including fruits and vegetables" class="blog-img">
                    </div>
                    <div class="blog-content">
                        <h3 style="text-transform: uppercase;">10 Superfoods to Boost Your Workout</h3>
                        <p class="blog-excerpt">Discover powerhouse foods that can take your fitness to the next level.</p>
                        <div class="blog-meta">
                            <div class="blog-author">
                                <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100" alt="Dr. Lisa Brown profile picture" class="author-img">
                                <div>
                                    <strong>Dr. Lisa Brown</strong>
                                    <div class="blog-date">5 min read</div>
                                </div>
                            </div>
                        </div>
                        <a href="blog.php" class="blog-read-more" aria-label="Read more about 10 Superfoods to Boost Your Workout">Learn More →</a>
                    </div>
                </article>
                <article class="blog-card">
                    <div class="blog-img-container">
                        <span class="blog-category">Workouts</span>
                        <img src="https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=800" alt="People doing strength training exercises in gym" class="blog-img">
                    </div>
                    <div class="blog-content">
                        <h3 style="text-transform: uppercase;">Beginner's Guide to Strength Training</h3>
                        <p class="blog-excerpt">Start your strength journey with confidence using our guide.</p>
                        <div class="blog-meta">
                            <div class="blog-author">
                                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100" alt="John Davis profile picture" class="author-img">
                                <div>
                                    <strong>John Davis</strong>
                                    <div class="blog-date">8 min read</div>
                                </div>
                            </div>
                        </div>
                        <a href="blog.php" class="blog-read-more" aria-label="Read more about Beginner's Guide to Strength Training">Learn More →</a>
                    </div>
                </article>
                <article class="blog-card">
                    <div class="blog-img-container">
                        <span class="blog-category">Lifestyle</span>
                        <img src="https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=800" alt="Person sleeping peacefully in bed" class="blog-img">
                    </div>
                    <div class="blog-content">
                        <h3 style="text-transform: uppercase;">The Importance of Sleep for Recovery</h3>
                        <p class="blog-excerpt">Learn why quality sleep is your secret weapon for fitness goals.</p>
                        <div class="blog-meta">
                            <div class="blog-author">
                                <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100" alt="Rachel Green profile picture" class="author-img">
                                <div>
                                    <strong>Rachel Green</strong>
                                    <div class="blog-date">6 min read</div>
                                </div>
                            </div>
                        </div>
                        <a href="blog.php" class="blog-read-more" aria-label="Read more about The Importance of Sleep for Recovery">Learn More →</a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section id="contact" aria-labelledby="contact-heading">
    <div class="container">
        <div class="section-header">
            <h2 id="contact-heading">Get In Touch</h2>
            <p>Have questions or need guidance? We're here to help you achieve your fitness goals — anytime, anywhere.</p>
        </div>
        <div class="contact-container">
            <div class="contact-form">
                <form onsubmit="handleSubmit(event)" aria-label="Contact form">
                    <label for="contact-name" class="sr-only">Your Name</label>
                    <input type="text" id="contact-name" name="name" placeholder="Your Full Name" required aria-required="true">
                    
                    <label for="contact-email" class="sr-only">Your Email</label>
                    <input type="email" id="contact-email" name="email" placeholder="Your Email Address" required aria-required="true">
                    
                    <label for="contact-phone" class="sr-only">Your Phone</label>
                    <input type="tel" id="contact-phone" name="phone" placeholder="Your Phone (optional)" aria-label="Phone number (optional)">
                    
                    <label for="contact-message" class="sr-only">Your Message</label>
                    <textarea id="contact-message" name="message" placeholder="Tell us how we can help you..." required aria-required="true"></textarea>
                    
                    <button type="submit" aria-label="Send contact message">Send Message</button>
                </form>
            </div>
            <div class="contact-info" role="complementary" aria-label="Contact information">
                <div class="contact-info-item">
                    <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                    <div>
                        <strong>Head Office</strong>
                        <p>Fit Lab Online Studio, Virtual Wellness Hub</p>
                    </div>
                </div>
                <div class="contact-info-item">
                    <i class="fas fa-phone" aria-hidden="true"></i>
                    <div>
                        <strong>Call or WhatsApp</strong>
                        <p>+1 (555) 987-6543</p>
                    </div>
                </div>
                <div class="contact-info-item">
                    <i class="fas fa-envelope" aria-hidden="true"></i>
                    <div>
                        <strong>Email</strong>
                        <p>support@fitlabonline.com</p>
                    </div>
                </div>
                <div class="contact-info-item">
                    <i class="fas fa-clock" aria-hidden="true"></i>
                    <div>
                        <strong>Available Hours</strong>
                        <p>Mon–Fri: 7AM – 9PM (Online Support)<br>Sat–Sun: 8AM – 6PM</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    </main>

    <div class="modal" id="joinModal" role="dialog" aria-labelledby="modal-title" aria-modal="true">
        <div class="modal-content">
            <button class="modal-close" onclick="closeModal()" aria-label="Close modal">&times;</button>
            <h2 id="modal-title">Join FIT LAB Today!</h2>
            <form onsubmit="handleJoinSubmit(event)" aria-label="Join FIT LAB form">
                <div class="calc-input">
                    <label for="join-name" class="sr-only">Full Name</label>
                    <input type="text" id="join-name" name="fullname" placeholder="Full Name" required aria-required="true">
                    
                    <label for="join-email" class="sr-only">Email Address</label>
                    <input type="email" id="join-email" name="email" placeholder="Email Address" required aria-required="true">
                    
                    <label for="join-phone" class="sr-only">Phone Number</label>
                    <input type="tel" id="join-phone" name="phone" placeholder="Phone Number" required aria-required="true">
                    
                    <button type="submit" class="calc-btn" aria-label="Submit join form and start your fitness journey">Start Your Journey</button>
                </div>
            </form>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="scriptdheer.js"></script>
</body>
</html>
