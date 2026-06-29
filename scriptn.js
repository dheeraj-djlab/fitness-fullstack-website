const mealPlans = {
  maintenance: `
    <strong>Breakfast:</strong> Oatmeal, banana, and eggs<br>
    <strong>Lunch:</strong> Grilled chicken, brown rice, salad<br>
    <strong>Snack:</strong> Fruit yogurt and almonds<br>
    <strong>Dinner:</strong> Lentil soup, whole wheat bread, veggies
  `,
  weightLoss: `
    <strong>Breakfast:</strong> Green smoothie with protein powder<br>
    <strong>Lunch:</strong> Quinoa bowl with roasted veggies<br>
    <strong>Snack:</strong> Apple slices with peanut butter<br>
    <strong>Dinner:</strong> Grilled fish with broccoli
  `,
  weightGain: `
    <strong>Breakfast:</strong> Whole milk, peanut butter toast, eggs<br>
    <strong>Lunch:</strong> Chicken curry with rice and avocado<br>
    <strong>Snack:</strong> Protein shake and mixed nuts<br>
    <strong>Dinner:</strong> Pasta with cheese, olive oil, turkey
  `
};

const tabs = document.querySelectorAll('.tab');
const mealPlanDiv = document.getElementById('mealPlan');

// Load default
mealPlanDiv.innerHTML = mealPlans['maintenance'];

function switchTab(newTab) {
  // Update all tabs
  tabs.forEach(t => {
    t.classList.remove('active');
    t.setAttribute('aria-selected', 'false');
    t.setAttribute('tabindex', '-1');
  });
  
  // Activate selected tab
  newTab.classList.add('active');
  newTab.setAttribute('aria-selected', 'true');
  newTab.setAttribute('tabindex', '0');
  newTab.focus();
  
  // Update meal plan content
  const goal = newTab.getAttribute('data-goal');
  mealPlanDiv.innerHTML = mealPlans[goal];
  mealPlanDiv.setAttribute('aria-labelledby', newTab.id);
}

tabs.forEach(tab => {
  // Click event
  tab.addEventListener('click', () => switchTab(tab));
  
  // Keyboard navigation
  tab.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowRight') {
      const next = tab.nextElementSibling || tabs[0];
      switchTab(next);
    } else if (e.key === 'ArrowLeft') {
      const prev = tab.previousElementSibling || tabs[tabs.length - 1];
      switchTab(prev);
    }
  });
});
