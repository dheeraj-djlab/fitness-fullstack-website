// Blog Data
const blogData = [
  {
    title: "Full Body Workout in 30 Minutes",
    excerpt: "Quick, effective routines for all major muscle groups, perfect for busy schedules.",
    image: "workout.jpg",
    category: "workouts",
    content: `
    A 30-minute full-body workout includes warm-up, strength, cardio, and cool-down. 
    Sample exercises: squats, push-ups, lunges, planks. You can use minimal equipment or just bodyweight. 
    Warm up with dynamic movements and finish with stretching to enhance flexibility.

    Main workout can be structured as circuits of 4–6 exercises, repeating 2–3 rounds. 
    Focus on proper form to avoid injuries and get maximum results. 
    Adjust intensity based on your fitness level.

    Finish with cool-down stretches and deep breathing. 
    This improves muscle recovery and reduces post-workout soreness. 
    Staying consistent ensures sustainable results.
    `
  },

  {
    title: "Beginner’s Guide to Yoga",
    excerpt: "Easy yoga poses and tips for mental clarity, flexibility, and stress relief.",
    image: "yoga.jpg",
    category: "yoga",
    content: `
    Yoga helps improve balance, flexibility, and mental focus. 
    Beginners should start with poses like Mountain, Downward Dog, and Child’s Pose. 
    Practice deep breathing and mindfulness with every movement to gain full benefits.

    Incorporate yoga into your morning or evening routine to reduce stress levels. 
    Short 15–20 minute sessions can already improve posture and mobility. 
    Use props like yoga blocks or straps if needed.

    Over time, explore longer sequences or mild inversions to increase strength and flexibility. 
    Pairing yoga with meditation enhances mental clarity and relaxation. 
    Listening to your body is key to avoiding strain.
    `
  },

  {
    title: "Healthy Meal Prep Tips",
    excerpt: "Plan and cook healthy meals efficiently to save time and eat clean.",
    image: "healthy.jpg",
    category: "nutrition",
    content: `
    Meal prep helps maintain a healthy diet and saves time during busy weeks. 
    Cook proteins like chicken or tofu, prepare whole grains and veggies, 
    and store them in airtight containers for the week ahead.

    Include a variety of colors in your meals to ensure a wide range of nutrients. 
    Use spices and herbs to enhance flavor without extra calories. 
    Batch cooking staples like rice, quinoa, or roasted vegetables saves time.

    Label your meals and rotate different recipes to avoid monotony. 
    Meal prep also reduces the temptation of ordering fast food. 
    Consistency leads to better nutrition habits and energy levels.
    `
  },

  {
    title: "Cardio Workouts for Fat Loss",
    excerpt: "High-intensity cardio routines that burn calories and improve endurance.",
    image: "cardio.jpg",
    category: "workouts",
    content: `
    Cardio training includes running, cycling, jump rope, and HIIT circuits. 
    Combine short bursts of high intensity with rest intervals for maximum fat loss. 
    Stay consistent and gradually increase duration and intensity.

    Incorporate interval training to push your cardiovascular limits safely. 
    Use exercises like burpees, mountain climbers, or sprints for variety. 
    Track progress to gradually enhance endurance.

    End sessions with stretching or a light walk to aid recovery. 
    Proper hydration before and after workouts is crucial. 
    Over time, improved endurance enhances overall fitness and calorie burn.
    `
  },

  {
    title: "Meditation Techniques for Beginners",
    excerpt: "Learn simple meditation practices to reduce stress and boost focus.",
    image: "meditation.jpg",
    category: "lifestyle",
    content: `
    Meditation enhances mental clarity and emotional balance. 
    Start with 5 minutes daily using deep breathing or guided meditation apps. 
    Create a quiet space and focus on your breath or a calming mantra.

    Explore different meditation types like mindfulness, body scan, or loving-kindness. 
    Short daily practice builds consistency and strengthens focus. 
    Begin seated comfortably, with eyes closed and back straight.

    Over time, increase duration to 15–20 minutes and incorporate meditation into your routine. 
    Benefits include reduced anxiety, improved concentration, and better sleep quality. 
    Remember, patience is key to a successful meditation practice.
    `
  },

  {
    title: "Strength Training Basics",
    excerpt: "Build muscle safely with proper form and progressive overload.",
    image: "strength.jpg",
    category: "workouts",
    content: `
    Strength training builds muscle, improves posture, and boosts metabolism. 
    Learn proper form for exercises like squats, deadlifts, and presses. 
    Gradually increase weights and allow rest days for muscle recovery.

    Focus on compound exercises to engage multiple muscle groups at once. 
    Track your weights and reps to ensure progressive overload. 
    Avoid overtraining by alternating muscle groups and including rest days.

    Nutrition and protein intake are essential for muscle growth. 
    Combine resistance training with adequate sleep for optimal results. 
    Strength training also enhances functional fitness and everyday performance.
    `
  },

  {
    title: "Advanced Yoga Flow",
    excerpt: "Take your yoga practice to the next level with this dynamic sequence.",
    image: "yoga2.jpg",
    category: "yoga",
    content: `
    The advanced flow includes balance poses, inversions, and transitions. 
    Focus on breath control and smooth movement between poses. 
    Regular practice improves endurance and concentration.

    Incorporate core-strengthening poses like Plank variations and Boat Pose. 
    Flowing sequences help build stability, flexibility, and strength. 
    Challenge yourself safely and use props for support if needed.

    End with deep stretching and meditation to relax muscles. 
    Practicing advanced yoga regularly enhances body awareness and mental clarity. 
    Consistency and mindfulness ensure long-term progress.
    `
  },

  {
    title: "Nutrition for Muscle Gain",
    excerpt: "Optimize your diet for building lean muscle efficiently.",
    image: "musclegain.jpg",
    category: "nutrition",
    content: `
    Eat a balanced diet rich in proteins, complex carbs, and healthy fats. 
    Include chicken, eggs, oats, brown rice, and nuts. 
    Stay hydrated and pair your diet with a structured strength program.

    Consider timing meals around workouts to optimize energy and recovery. 
    Post-workout nutrition helps muscles repair and grow. 
    Include vegetables and fruits for micronutrients and fiber.

    Avoid excessive sugar and processed foods. 
    Track calorie intake to ensure a slight surplus for muscle gain. 
    Regularly review and adjust your diet based on progress.
    `
  },

  {
    title: "HIIT for Beginners",
    excerpt: "High-intensity interval training plan for beginners.",
    image: "hiit.jpg",
    category: "workouts",
    content: `
    HIIT alternates intense exercise with recovery. 
    Example: 30s sprint, 30s rest, repeat for 10 rounds. 
    Improves stamina and burns fat faster than steady-state cardio.

    Start with low-impact variations if needed, such as marching in place or step-ups. 
    Gradually increase intensity as fitness improves. 
    Track rounds and rest periods for structured sessions.

    Finish with stretching and hydration. 
    HIIT also boosts cardiovascular health and metabolic rate. 
    Combine with strength training for balanced fitness.
    `
  },

  {
    title: "Mindfulness Meditation",
    excerpt: "Practice mindfulness to improve focus and reduce anxiety.",
    image: "mindfulness.jpg",
    category: "lifestyle",
    content: `
    Mindfulness meditation trains awareness of the present moment. 
    Sit comfortably, breathe deeply, and observe your thoughts without judgment. 
    It reduces anxiety and enhances mental clarity.

    Practice daily for short periods to develop consistency. 
    Begin with guided sessions or apps to learn basic techniques. 
    Focus on breathing and bodily sensations.

    Advanced practice includes observing thoughts and emotions without reaction. 
    Over time, this leads to improved concentration, emotional regulation, and stress management. 
    Mindfulness enhances overall well-being and productivity.
    `
  }
];



let visibleCount = 6;
let activeCategory = 'all';

// Render Blogs
function renderBlogs() {
  const grid = document.getElementById('blog-grid');
  grid.innerHTML = '';
  let filtered = activeCategory === 'all' ? blogData : blogData.filter(b => b.category === activeCategory);
  for (let i = 0; i < visibleCount && i < filtered.length; i++) {
    let card = document.createElement('div');
    card.className = 'blog-card fade-in';
    card.setAttribute('data-category', filtered[i].category);

    card.innerHTML = `
      <div class="card-image">
        <img src="${filtered[i].image}" alt="${filtered[i].title}">
      </div>
      <div class="card-content">
        <h3 class="card-title">${filtered[i].title}</h3>
        <p class="card-excerpt">${filtered[i].excerpt}</p>
        <button class="read-more-btn" onclick="openArticle(${blogData.indexOf(filtered[i])})">Read More</button>
      </div>`;
    grid.appendChild(card);
  }
  document.getElementById('load-more-btn').style.display = visibleCount >= filtered.length ? 'none' : 'block';
}
renderBlogs();

document.getElementById('load-more-btn').addEventListener('click', () => {
  visibleCount += 5;
  renderBlogs();
});

const scrollBtn = document.getElementById('scroll-to-top');
window.addEventListener('scroll', () => {
  scrollBtn.style.display = window.scrollY > 300 ? 'flex' : 'none';
});

scrollBtn.addEventListener('click', () => {
  window.scrollTo({ top: 0, behavior: 'smooth' });
});

const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-links');
hamburger.addEventListener('click', () => {
  hamburger.classList.toggle('active');
  navMenu.classList.toggle('active');
});

document.querySelectorAll('#category-list a').forEach(cat => {
  cat.addEventListener('click', e => {
    e.preventDefault();
    activeCategory = cat.dataset.category;
    visibleCount = 6;
    renderBlogs();
  });
});

document.querySelectorAll('#popular-list a').forEach(pop => {
  pop.addEventListener('click', e => {
    e.preventDefault();
    let index = pop.dataset.popular;
    activeCategory = blogData[index].category;
    visibleCount = 6;
    renderBlogs();
  });
});

// Open Article in New Tab
function openArticle(index) {
  const article = blogData[index];
  const newWin = window.open('', '_blank');
  newWin.document.write(`
  <html>
  <head>
    <title>${article.title}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
      body {
        font-family: 'Roboto', sans-serif;
        background: rgba(21,21,36,0.95);
        color: #fff;
        margin: 0;
        padding: 20px;
      }
      .container {
        max-width: 800px;
        margin: 40px auto;
        padding: 20px;
        background: rgba(31,31,46,0.95);
        border-radius: 12px;
      }
      h1 {
        font-family: 'Poppins', sans-serif;
        color: #ff6b35;
      }
      img {
        width: 60%;
        max-height: 250px;
        border-radius: 12px;
        margin: 20px auto;
        display: block;
        object-fit: cover;
      }
      p {
        line-height: 1.8;
        color: #ccc;
        margin-bottom: 16px;
      }
      .btn {
        display: inline-block;
        background: orange;
        color: #fff;
        padding: 12px 28px;
        border-radius: 25px;
        font-weight: 700;
        text-align: center;
        margin-top: 20px;
        cursor: pointer;
        transition: 0.3s;
        border: none;
      }
      .btn:hover {
        background: #ff6b35;
        transform: translateY(-2px);
      }
    </style>
  </head>
  <body>
    <div class="container">
      <h1>${article.title}</h1>
      <img src="${article.image}" alt="${article.title}">
      <p>${article.content}</p>
      <button class="btn" onclick="window.close();">Back to Blog</button>
    </div>
  </body>
  </html>
  `);
}

// Search
document.getElementById('search-btn').addEventListener('click', () => {
  const query = document.getElementById('blog-search').value.toLowerCase();
  const filtered = blogData.filter(b => b.title.toLowerCase().includes(query) || b.excerpt.toLowerCase().includes(query));
  activeCategory = 'all';
  visibleCount = filtered.length;
  const grid = document.getElementById('blog-grid');
  grid.innerHTML = '';
  filtered.forEach(article => {
    let card = document.createElement('div');
    card.className = 'blog-card fade-in';
    card.innerHTML = `
      <div class="card-image">
        <img src="${article.image}" alt="${article.title}">
      </div>
      <div class="card-content">
        <h3 class="card-title">${article.title}</h3>
        <p class="card-excerpt">${article.excerpt}</p>
        <button class="read-more-btn" onclick="openArticle(${blogData.indexOf(article)})">Read More</button>
      </div>`;
    grid.appendChild(card);
  });
});
