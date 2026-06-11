

console.log('Selected game:', localStorage.getItem('selectedGame'));

window.addEventListener('DOMContentLoaded', () => {
  const selectedGame = localStorage.getItem('selectedGame');

  const noGameSection  = document.getElementById('noGameSection');
  const eldenringLore  = document.getElementById('eldenringLore');
  const bloodborneLore = document.getElementById('bloodborneLore');

  noGameSection.style.display  = 'none';
  eldenringLore.style.display  = 'none';
  bloodborneLore.style.display = 'none';

  if (selectedGame === 'eldenring') {
    eldenringLore.style.display = 'block';
  } else if (selectedGame === 'bloodborne') {
    bloodborneLore.style.display = 'block';
  } else {
    noGameSection.style.display = 'flex';
  }
});