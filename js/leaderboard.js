// ── Base stats for each member ──
const baseStats = [
  { name: 'Insignificant Character', points: 6200, bosses: 142, raids: 38 },
  { name: 'The Pirate King',         points: 4850, bosses: 118, raids: 31 },
  { name: '8 Handed Sword Sila',     points: 4100, bosses: 98,  raids: 27 },
  { name: 'Ghost of Uchiha',         points: 3400, bosses: 82,  raids: 22 },
  { name: 'The Fool',                points: 2800, bosses: 64,  raids: 18 },
  { name: 'Harbringer',              points: 1200, bosses: 28,  raids: 8  },
];

// ── Option 2 — Grow numbers based on days since launch ──
const launchDate = new Date('2025-01-01');
const today = new Date();
const daysPassed = Math.floor((today - launchDate) / (1000 * 60 * 60 * 24));

// ── Option 1 — Random variation +-5% on each load ──
function randomVariation(value) {
  const variation = 0.05; // 5%
  const min = Math.floor(value * (1 - variation));
  const max = Math.floor(value * (1 + variation));
  return Math.floor(Math.random() * (max - min + 1)) + min;
}

// ── Combine both — grow over time + random variation ──
function calculateStat(base, growthRate) {
  const grown = Math.floor(base + (daysPassed * growthRate));
  return randomVariation(grown);
}

// ── Generate final stats ──
const liveStats = baseStats.map(member => ({
  name:   member.name,
  points: calculateStat(member.points, 15),  // +15 points per day
  bosses: calculateStat(member.bosses, 0.4), // +0.4 bosses per day
  raids:  calculateStat(member.raids,  0.1), // +0.1 raids per day
}));

// ── Count up animation ──
function countUp(element, target, duration) {
  let start = 0;
  const increment = target / (duration / 16);

  const timer = setInterval(() => {
    start += increment;
    if (start >= target) {
      element.textContent = target.toLocaleString();
      clearInterval(timer);
    } else {
      element.textContent = Math.floor(start).toLocaleString();
    }
  }, 16);
}

// ── Update table with live stats ──
function updateTable() {
  const rows = document.querySelectorAll('.leaderboard-table tbody tr');
  rows.forEach((row, i) => {
    const cells = row.querySelectorAll('.count-up');
    if (cells.length >= 3) {
      cells[0].setAttribute('data-target', liveStats[i].points);
      cells[1].setAttribute('data-target', liveStats[i].bosses);
      cells[2].setAttribute('data-target', liveStats[i].raids);
    }
  });
}

// ── Update podium with live stats ──
function updatePodium() {
  const podiumEls = document.querySelectorAll('.podium-points');
  // Podium order is 2nd, 1st, 3rd
  const podiumOrder = [1, 0, 2];
  podiumEls.forEach((el, i) => {
    el.setAttribute('data-target', liveStats[podiumOrder[i]].points);
  });
}

// ── Run on page load ──
window.addEventListener('DOMContentLoaded', () => {
  // Update all stats first
  updateTable();
  updatePodium();

  // Then animate all count-up elements
  const allCountEls = document.querySelectorAll('.count-up, .podium-points');
  allCountEls.forEach(el => {
    const target = parseInt(el.getAttribute('data-target'));
    countUp(el, target, 2000);
  });
});