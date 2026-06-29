// ==========================
// Exercise Data
// ==========================
const exercises = [
  {name:'High Knees', category:'Cardio', img:'Images/High Knees.jpg', video:'Images/1. High Knees.mp4', difficulty:1, type:['Cardio'], equipment:['None'], body:['Legs'], calories:100},
  {name:'Jumping Jacks', category:'Cardio', img:'Images/Jumping Jacks.png', video:'Images/2. Jumping Jacks.mp4', difficulty:1, type:['Cardio'], equipment:['None'], body:['Full Body'], calories:80},
  {name:'Burpees', category:'Cardio', img:'Images/Burpees.jpg', video:'Images/3. Burpees.mp4', difficulty:2, type:['Cardio','Strength'], equipment:['None'], body:['Full Body'], calories:120},
  {name:'Bodyweight Squats', category:'Strength', img:'Images/Bodyweight Squats.jpg', video:'Images/4. Bodyweight Squats.mp4', difficulty:1, type:['Strength'], equipment:['None'], body:['Legs'], calories:60},
  {name:'Push Ups', category:'Strength', img:'Images/Push Ups.jpeg', video:'Images/5. Push Ups.mp4', difficulty:2, type:['Strength'], equipment:['None'], body:['Arms','Chest'], calories:70},
  {name:'Plank', category:'Strength', img:'Images/Plank.jpeg', video:'Images/6. Plank.mp4', difficulty:1, type:['Strength'], equipment:['Mat'], body:['Core'], calories:50},
  {name:'Hamstring Stretch', category:'Flexibility', img:'Images/Hamstring Stretch.jpeg', video:'Images/7. Hamstring Stretch.mp4', difficulty:1, type:['Flexibility'], equipment:['Mat'], body:['Legs'], calories:10},
  {name:'Quad Stretch', category:'Flexibility', img:'Images/Quad Stretch.jpg', video:'Images/8. Quad Stretch.mp4', difficulty:1, type:['Flexibility'], equipment:['Mat'], body:['Legs'], calories:10},
  {name:'Shoulder Stretch', category:'Flexibility', img:'Images/Shoulder Stretch.jpg', video:'Images/9. Shoulder Stretch.mp4', difficulty:1, type:['Flexibility'], equipment:['None'], body:['Arms'], calories:10},
  {name:'Lunges', category:'Strength', img:'Images/Lunges.jpg', video:'Images/10. Lunges.mp4', difficulty:2, type:['Strength'], equipment:['None'], body:['Legs'], calories:70},
  {name:'Mountain Climbers', category:'Cardio', img:'Images/Mountain Climbers.png', video:'Images/11. Mountain Climbers.mp4', difficulty:2, type:['Cardio'], equipment:['None'], body:['Full Body'], calories:100},
  {name:'Bicep Curls', category:'Strength', img:'Images/Bicep Curls.jpg', video:'Images/12. Bicep Curls.mp4', difficulty:1, type:['Strength'], equipment:['Dumbbell'], body:['Arms'], calories:40},
  {name:'Tricep Dips', category:'Strength', img:'Images/Tricep Dips.jpeg', video:'Images/13. Tricep Dips.mp4', difficulty:2, type:['Strength'], equipment:['Chair'], body:['Arms'], calories:60},
  {name:'Side Plank', category:'Strength', img:'Images/Side Plank.jpg', video:'Images/14. Side Plank.mp4', difficulty:2, type:['Strength'], equipment:['Mat'], body:['Core'], calories:50},
  {name:'Jump Squats', category:'Strength', img:'Images/Jump Squats.jpg', video:'Images/15. Jump Squats.mp4', difficulty:3, type:['Strength','Cardio'], equipment:['None'], body:['Legs'], calories:120},
  {name:'Russian Twist', category:'Strength', img:'Images/Russian Twist.jpg', video:'Images/16. Russian Twist.mp4', difficulty:2, type:['Strength'], equipment:['Mat'], body:['Core'], calories:60},
  {name:'Hip Flexor Stretch', category:'Flexibility', img:'Images/Hip Flexor Stretch.png', video:'Images/17. Hip Flexor Stretch.mp4', difficulty:1, type:['Flexibility'], equipment:['Mat'], body:['Legs'], calories:10},
  {name:'Chest Stretch', category:'Flexibility', img:'Images/Chest Stretch.jpg', video:'Images/18. Chest Stretch.mp4', difficulty:1, type:['Flexibility'], equipment:['None'], body:['Chest'], calories:10},
  {name:'Arm Circles', category:'Flexibility', img:'Images/Arm Circles.jpg', video:'Images/19. Arm Circles.mp4', difficulty:1, type:['Flexibility'], equipment:['None'], body:['Arms'], calories:15},
  {name:'Glute Bridge', category:'Strength', img:'Images/Glute Bridge.jpg', video:'Images/20. Glute Bridge.mp4', difficulty:2, type:['Strength'], equipment:['Mat'], body:['Legs','Core'], calories:60},
  {name:'Calf Raises', category:'Strength', img:'Images/Calf Raise.jpg', video:'Images/21. Calf Raise.mp4', difficulty:1, type:['Strength'], equipment:['None'], body:['Legs'], calories:40},
  {name:'Side Lunges', category:'Strength', img:'Images/Side Lunges.jpg', video:'Images/22. Side Lunges.mp4', difficulty:2, type:['Strength'], equipment:['None'], body:['Legs'], calories:70},
  {name:'Wall Sit', category:'Strength', img:'Images/Wall Sit.jpg', video:'Images/23. Wall Sit.mp4', difficulty:2, type:['Strength'], equipment:['None'], body:['Legs','Core'], calories:50},
  {name:'Cat Cow Stretch', category:'Flexibility', img:'Images/Cat Cow Stretch.jpeg', video:'Images/24. Cat Cow Pose.mp4', difficulty:1, type:['Flexibility'], equipment:['Mat'], body:['Back'], calories:10},
  {name:'Seated Forward Bend', category:'Flexibility', img:'Images/Seated Forward Bend.jpeg', video:'Images/25. Seated Forward Bend.mp4', difficulty:1, type:['Flexibility'], equipment:['Mat'], body:['Legs','Back'], calories:10},
];

// ==========================
// Render Workout Cards
// ==========================
const workoutGrid = document.getElementById('workoutGrid');
const searchInput = document.getElementById('searchInput');
const difficultyFilter = document.getElementById('difficultyFilter');
const searchBtn = document.getElementById('searchBtn');

// Render exercises
function renderExercises(list) {
  workoutGrid.innerHTML = '';
  if (list.length === 0) {
      workoutGrid.innerHTML = `
        <div class="no-results">
          <p>No exercises found</p>
        </div>
      `;
    return;
  }

  list.forEach(ex => {
    const card = document.createElement('div');
    card.classList.add('card');
    card.dataset.category = ex.category;
    card.dataset.type = ex.type.join(',');
    card.dataset.equipment = ex.equipment.join(',');
    card.dataset.body = ex.body.join(',');

    card.innerHTML = `
      <h4>${ex.name}</h4>
      <img src="${ex.img}" alt="${ex.name}">
      <p><strong>Calories:</strong> ${ex.calories} kcal</p>
      <p><strong>Type:</strong> ${ex.type.join(', ')}</p>
      <p><strong>Equipment:</strong> ${ex.equipment.join(', ')}</p>
      <p><strong>Body Focus:</strong> ${ex.body.join(', ')}</p>
      <p><strong>Difficulty:</strong> ${'⭐'.repeat(ex.difficulty)}</p>
      <button onclick="openDemo('${ex.name}','${ex.video}')">Preview</button>
    `;
    workoutGrid.appendChild(card);
  });
}

renderExercises(exercises);

// ==========================
// Unified Filter Function (handles both checkboxes AND search)
// ==========================
function applyFilters() {
  // Get all selected checkbox values
  const selectedTypes = Array.from(document.querySelectorAll('.filter-type:checked')).map(cb => cb.value);
  const selectedEquip = Array.from(document.querySelectorAll('.filter-equipment:checked')).map(cb => cb.value);
  const selectedBody = Array.from(document.querySelectorAll('.filter-body:checked')).map(cb => cb.value);
  const selectedDiffs = Array.from(document.querySelectorAll('.filter-diff:checked')).map(cb => cb.value.toLowerCase());
  
  // Get search term
  const searchTerm = searchInput ? searchInput.value.toLowerCase().trim() : '';

  // Filter exercises based on ALL criteria
  const filtered = exercises.filter(ex => {
    // 1. Search filter
    const searchMatch = searchTerm === '' || 
      ex.name.toLowerCase().includes(searchTerm) ||
      ex.category.toLowerCase().includes(searchTerm);
    
    // 2. Training Type filter
    const typeMatch = selectedTypes.length === 0 || 
      selectedTypes.some(t => ex.type.includes(t));
    
    // 3. Equipment filter
    const equipMatch = selectedEquip.length === 0 || 
      selectedEquip.some(e => ex.equipment.includes(e));
    
    // 4. Body Focus filter
    const bodyMatch = selectedBody.length === 0 || 
      selectedBody.some(b => ex.body.includes(b));
    
    // 5. Difficulty filter
    const diffMatch = selectedDiffs.length === 0 ||
      selectedDiffs.includes('all') ||
      selectedDiffs.some(d =>
        (d === 'beginner' && ex.difficulty === 1) ||
        (d === 'intermediate' && ex.difficulty === 2) ||
        (d === 'advanced' && ex.difficulty === 3)
      );

    // Exercise passes if it matches ALL filters
    return searchMatch && typeMatch && equipMatch && bodyMatch && diffMatch;
  });

  // Re-render with filtered results
  renderExercises(filtered);
}

// Attach filter function to all checkboxes
const allCheckboxes = document.querySelectorAll('.filter-type, .filter-equipment, .filter-body, .filter-diff');
console.log('Found checkboxes:', allCheckboxes.length);

allCheckboxes.forEach(cb => {
  cb.addEventListener('change', () => {
    console.log('Checkbox changed:', cb.value, cb.checked);
    applyFilters();
  });
});

// Attach filter function to search input
if (searchInput) {
  searchInput.addEventListener('input', applyFilters);
}

// Attach filter function to search button
if (searchBtn) {
  searchBtn.addEventListener('click', applyFilters);
}


// ==========================
// Modal Video Preview
// ==========================
function openDemo(title, src) {
  const modal = document.getElementById('demoModal');
  document.getElementById('demoTitle').textContent = title;
  document.getElementById('demoContent').innerHTML = `<video src="${src}" controls style="width:100%; border-radius:10px;"></video>`;
  modal.style.display = 'flex';
}

document.getElementById('closeModal').addEventListener('click', () => {
  document.getElementById('demoModal').style.display = 'none';
});


// ==========================
// Weekly Routine
// ==========================
const routines = {
  beginner: [
    ['Mon','Cardio','High Knees, Jumping Jacks','20 min'],
    ['Tue','Strength','Bodyweight Squats, Push Ups','20 min'],
    ['Wed','Flexibility','Hamstring Stretch, Quad Stretch','15 min'],
    ['Thu','Cardio','Mountain Climbers','20 min'],
    ['Fri','Strength','Lunges, Glute Bridge','20 min'],
    ['Sat','Flexibility','Shoulder Stretch, Arm Circles','15 min'],
    ['Sun','Rest','-','-']
  ],
  intermediate: [
    ['Mon','Cardio','Burpees, Jump Squats','25 min'],
    ['Tue','Strength','Push Ups, Plank, Side Plank','25 min'],
    ['Wed','Flexibility','Hip Flexor Stretch, Seated Forward Bend','20 min'],
    ['Thu','Cardio','Mountain Climbers, Jumping Jacks','25 min'],
    ['Fri','Strength','Lunges, Bicep Curls, Tricep Dips','25 min'],
    ['Sat','Flexibility','Hamstring Stretch, Chest Stretch, Arm Circles','20 min'],
    ['Sun','Rest','-','-']
  ],
  advanced: [
    ['Mon','Cardio','Burpees, Jump Squats, Mountain Climbers','30 min'],
    ['Tue','Strength','Push Ups, Plank, Side Plank, Russian Twist','30 min'],
    ['Wed','Flexibility','Hip Flexor Stretch, Seated Forward Bend, Cat Cow Stretch','25 min'],
    ['Thu','Cardio','High Knees, Jumping Jacks, Mountain Climbers','30 min'],
    ['Fri','Strength','Lunges, Glute Bridge, Bicep Curls, Tricep Dips','30 min'],
    ['Sat','Flexibility','Hamstring Stretch, Chest Stretch, Arm Circles, Shoulder Stretch','25 min'],
    ['Sun','Rest','-','-']
  ]
};

const routineTableBody = document.querySelector('#routineTable tbody');
const levelSelect = document.getElementById('levelSelect');

function renderRoutine(level) {
  routineTableBody.innerHTML = '';
  routines[level].forEach(row => {
    const tr = document.createElement('tr');
    row.forEach(cell => {
      const td = document.createElement('td');
      td.textContent = cell;
      tr.appendChild(td);
    });
    routineTableBody.appendChild(tr);
  });
}

renderRoutine('beginner');
levelSelect.addEventListener('change', e => renderRoutine(e.target.value));

// ==========================
// CSV Download
// ==========================
document.getElementById('downloadCsv').addEventListener('click', () => {
  const level = levelSelect.value;
  let csvContent = 'Day,Focus,Exercises,Duration/Notes\n';
  routines[level].forEach(row => {
    csvContent += row.join(',') + '\n';
  });
  const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
  const link = document.createElement('a');
  link.href = URL.createObjectURL(blob);
  link.download = `weekly_routine_${level}.csv`;
  link.click();
});

