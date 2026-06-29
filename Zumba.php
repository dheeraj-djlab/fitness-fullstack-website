<!-- Chinmayee - Zumba.php -->

<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>FIT LAB - Zumba Classes</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="zumbaStyle.css" />
</head>
<body>
<?php include 'header.php'; ?>

<!-- ===== Zumba Hero Section ===== -->
<section class="zumba-hero" role="banner" aria-labelledby="zumba-hero-title">
  <div class="hero-content">
    <h1 id="zumba-hero-title">Dance Your Way to Fitness!</h1>
    <p>Join our high-energy Zumba classes to burn calories, improve stamina, and have fun while moving to Latin and international rhythms.</p>
    
    <div class="hero-stats">
      <div class="stat-box">
        <i class="fas fa-fire" aria-hidden="true"></i>
        <div class="stat-info">
          <span class="stat-num">600+</span>
          <span class="stat-label">Calories/Hour</span>
        </div>
      </div>
      <div class="stat-box">
        <i class="fas fa-users" aria-hidden="true"></i>
        <div class="stat-info">
          <span class="stat-num">500+</span>
          <span class="stat-label">Members</span>
        </div>
      </div>
      <div class="stat-box">
        <i class="fas fa-star" aria-hidden="true"></i>
        <div class="stat-info">
          <span class="stat-num">4.9/5</span>
          <span class="stat-label">Rating</span>
        </div>
      </div>
    </div>
  </div>
</section>

<main>
  <section class="zumba-content" aria-labelledby="why-zumba">
  <h2 id="why-zumba">Why Zumba?</h2>

  <article class="zumba-card" role="region" aria-labelledby="zumba-basics-title">
    <img src="https://www.liveabout.com/thmb/ia9vTGzC4fnTxr09GLjurYFzIUM=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/dance-fitness-1067009516-5c81907946e0fb0001136604.jpg" alt="Instructor leading a Zumba class" />
    <h3 id="zumba-basics-title">Zumba Basics</h3>
    <p>Zumba is a dance-based cardio workout inspired by Latin rhythms and global beats. It keeps your energy high while toning your entire body.</p>
  </article>

  <article class="zumba-card" role="region" aria-labelledby="benefits-title">
    <img src="https://www.verywellfit.com/thmb/SaUyT2h2ujEDx4zCAU0ilFclWqI=/1500x0/filters:no_upscale():max_bytes(150000):strip_icc()/4688722-GettyImages-950806258-06e1e050ab184f3694fd96017c9a42ee.jpg" alt="Group of people dancing energetically" />
    <h3 id="benefits-title">Benefits</h3>
    <ul>
      <li><i class="fas fa-check" aria-hidden="true"></i> Improves stamina</li>
      <li><i class="fas fa-check" aria-hidden="true"></i> Promotes weight loss</li>
      <li><i class="fas fa-check" aria-hidden="true"></i> Reduces stress</li>
      <li><i class="fas fa-check" aria-hidden="true"></i> Full body workout</li>
    </ul>
  </article>

  <article class="zumba-card" role="region" aria-labelledby="music-title">
    <img src="https://images.unsplash.com/photo-1571902943202-507ec2618e8f?w=600" alt="Music and dance rhythm" />
    <h3 id="music-title">Music Variety</h3>
    <p>Experience diverse rhythms from Salsa, Reggaeton, Merengue, Cumbia, Hip-Hop, and Bollywood. Every class brings new energy!</p>
  </article>
</section>

<!-- Class Levels -->
<section class="class-levels">
  <h2>Class Levels</h2>
  <div class="levels-container">
    <div class="level-box beginner">
      <i class="fas fa-leaf" aria-hidden="true"></i>
      <h3>Beginner</h3>
      <p>Perfect for newcomers. Basic steps, slower pace, build confidence.</p>
    </div>
    <div class="level-box intermediate">
      <i class="fas fa-fire" aria-hidden="true"></i>
      <h3>Intermediate</h3>
      <p>For experienced dancers. Faster routines, complex choreography.</p>
    </div>
    <div class="level-box advanced">
      <i class="fas fa-trophy" aria-hidden="true"></i>
      <h3>Advanced</h3>
      <p>Maximum challenge. High-intensity, performance-level moves.</p>
    </div>
  </div>
</section>

<!-- What to Expect -->
<section class="what-expect">
  <h2>What to Expect</h2>
  <div class="expect-container">
    <div class="expect-box">
      <div class="number">1</div>
      <h3>Warm-Up</h3>
      <p>Gentle movements to prepare your body.</p>
    </div>
    <div class="expect-box">
      <div class="number">2</div>
      <h3>Main Workout</h3>
      <p>Dance through 8-10 energetic songs.</p>
    </div>
    <div class="expect-box">
      <div class="number">3</div>
      <h3>Cool Down</h3>
      <p>Stretches to bring heart rate down.</p>
    </div>
    <div class="expect-box">
      <div class="number">4</div>
      <h3>Community</h3>
      <p>Meet friends in a supportive atmosphere.</p>
    </div>
  </div>
</section>


  <section class="zumba-about" aria-labelledby="about-zumba">
    <h2 id="about-zumba">About Zumba</h2>
    <p>Zumba is a high-energy fitness program that combines Latin and international music with dynamic dance moves to create a fun and effective workout. Unlike traditional exercise routines, Zumba focuses on rhythm and movement, making it feel more like a dance party than a workout session. Each class is designed to boost cardiovascular fitness, improve stamina, and promote weight loss, while also enhancing coordination and flexibility. The routines cater to all fitness levels, allowing beginners and advanced participants to enjoy the workout at their own pace. Beyond the physical benefits, Zumba helps reduce stress, elevate mood, and foster a sense of community among participants. With certified instructors guiding you through every step, Zumba encourages confidence, body awareness, and motivation. Whether you want to tone your muscles, burn calories, or simply enjoy dancing to energetic music, Zumba offers a comprehensive approach to achieving holistic fitness and overall well-being.</p>
  </section>

  <section class="zumba-videos" aria-labelledby="demo-videos">
    <h2 id="demo-videos">Videos</h2>
    <div class="video-grid">
      <iframe width="350" height="215" 
              src="https://www.youtube.com/embed/mZeFvX3ALKY" 
              frameborder="0" 
              allowfullscreen 
              title="Zumba Demo Video 1 - Full Body Workout"></iframe>

      <iframe width="350" height="215" 
              src="https://www.youtube.com/embed/XnPw82kImXI" 
              frameborder="0" 
              allowfullscreen 
              title="Zumba Demo Video 2 - Beginner Routine"></iframe>

      <iframe width="350" height="215" 
              src="https://www.youtube.com/embed/QegSjK9Itbs" 
              frameborder="0" 
              allowfullscreen 
              title="Zumba Demo Video 3 - Advanced Routine"></iframe>
    </div>
  </section>

  <section class="zumba-instructor" aria-labelledby="instructors">
    <h2 id="instructors">Your Instructors</h2>

    <div class="instructor-card" role="region" aria-labelledby="instructor-alexa">
      <img src="ZumbaInst.jpg" alt="Alexa Rivera" />
      <div class="bio">
        <h3 id="instructor-alexa">Alexa Rivera</h3>
        <p>Certified Zumba Trainer with 5+ years of experience leading high-energy fitness sessions. Passionate about helping members achieve their fitness goals through music and movement.</p>
      </div>
    </div>

    <div class="instructor-card" role="region" aria-labelledby="instructor-marco">
      <img src="ZumbaInst3.jpg" alt="Marco Sanchez" />
      <div class="bio">
        <h3 id="instructor-marco">Marco Sanchez</h3>
        <p>Expert in Latin dance and Zumba choreography, Marco brings a lively and motivating energy to every class. Focused on weight loss and stamina improvement through dance.</p>
      </div>
    </div>

    <div class="instructor-card" role="region" aria-labelledby="instructor-lina">
      <img src="ZumbaInst2.jpg" alt="Lina Patel" />
      <div class="bio">
        <h3 id="instructor-lina">Lina Patel</h3>
        <p>Certified fitness instructor specializing in group dance fitness. Lina emphasizes fun, technique, and rhythm to ensure everyone enjoys the workout while achieving their fitness goals.</p>
      </div>
    </div>

  </section>

  <section class="zumba-schedule" aria-labelledby="class-schedule">
    <h2 id="class-schedule">Class Schedule</h2>
    <table>
      <caption>Weekly Zumba Class Schedule</caption>
      <thead>
        <tr>
          <th scope="col">Day</th>
          <th scope="col">Time</th>
          <th scope="col">Level</th>
          <th scope="col">Instructor</th>
          <th scope="col">Duration</th>
        </tr>
      </thead>
      <tbody>
  <tr>
    <td data-label="Day">Monday</td>
    <td data-label="Time">6:00 PM - 7:00 PM</td>
    <td data-label="Level"><span class="badge beginner">Beginner</span></td>
    <td data-label="Instructor">Alexa Rivera</td>
    <td data-label="Duration">60 min</td>
  </tr>
  <tr>
    <td data-label="Day">Wednesday</td>
    <td data-label="Time">6:00 PM - 7:00 PM</td>
    <td data-label="Level"><span class="badge intermediate">Intermediate</span></td>
    <td data-label="Instructor">Marco Sanchez</td>
    <td data-label="Duration">60 min</td>
  </tr>
  <tr>
    <td data-label="Day">Friday</td>
    <td data-label="Time">6:00 PM - 7:30 PM</td>
    <td data-label="Level"><span class="badge advanced">Advanced</span></td>
    <td data-label="Instructor">Lina Patel</td>
    <td data-label="Duration">90 min</td>
  </tr>
  <tr>
    <td data-label="Day">Saturday</td>
    <td data-label="Time">10:00 AM - 11:00 AM</td>
    <td data-label="Level"><span class="badge beginner">Beginner</span></td>
    <td data-label="Instructor">Alexa Rivera</td>
    <td data-label="Duration">60 min</td>
  </tr>
  <tr>
    <td data-label="Day">Sunday</td>
    <td data-label="Time">5:00 PM - 6:30 PM</td>
    <td data-label="Level"><span class="badge intermediate">Intermediate</span></td>
    <td data-label="Instructor">Marco Sanchez</td>
    <td data-label="Duration">90 min</td>
  </tr>
</tbody>
    </table>
  </section>

  <!-- Testimonials -->
  <section class="testimonials">
    <h2>What Our Members Say</h2>
    <div class="testimonial-container">
      <div class="testimonial-box">
        <div class="stars">⭐⭐⭐⭐⭐</div>
        <p>"Best workout ever! Lost 15 pounds in 3 months and had so much fun. The instructors are amazing!"</p>
        <p class="author"><strong>Sarah Mitchell</strong><br>Member since 2023</p>
      </div>
      <div class="testimonial-box">
        <div class="stars">⭐⭐⭐⭐⭐</div>
        <p>"I can't dance, but Zumba made me love fitness. No judgment, just pure fun and great cardio!"</p>
        <p class="author"><strong>James Cooper</strong><br>Member since 2022</p>
      </div>
      <div class="testimonial-box">
        <div class="stars">⭐⭐⭐⭐⭐</div>
        <p>"Incredible community! I've made lifelong friends and improved my fitness significantly."</p>
        <p class="author"><strong>Priya Sharma</strong><br>Member since 2021</p>
      </div>
    </div>
  </section>

</main>

<?php include 'footer.php'; ?>
</body>
</html>
\