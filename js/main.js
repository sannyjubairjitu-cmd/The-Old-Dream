// ── Game data ──
const games = [
  { 
    name: 'eldenring',
    video: 'videos/eldenring.mp4',
    art: 'images/eldenringBG.jpg'
  },
  { 
    name: 'bloodborne',
    video: 'videos/bloodborne.mp4',
    art: 'images/bloodborneBG.jpg'
  },
  { 
    name: 'plus',
    video: null,
    art: null
  },
];

let currentIndex = null;
let selectedIndex = null;

// ── On page load ──
window.addEventListener('DOMContentLoaded', () => {

  // Restore high contrast on every page
  if (localStorage.getItem('highContrast') === 'true') {
    document.body.classList.add('high-contrast');
    const contrastBtn = document.getElementById('contrastBtn');
    if (contrastBtn) contrastBtn.classList.add('active');
  }

  // Only run carousel code on index page
  const carouselWrapper = document.getElementById('carouselWrapper');
  if (carouselWrapper) {

    // Restore selected game from localStorage
    const savedGame = localStorage.getItem('selectedGame');
    if (savedGame) {
      const index = games.findIndex(g => g.name === savedGame);
      if (index !== -1) {
        selectedIndex = index;
        currentIndex = index;
      }
    }

    updateCarousel();

    // Restore background and video
    if (selectedIndex !== null) {
      setBackground(games[selectedIndex].art, true);
      const section = document.getElementById('videoSection');
      const video = document.getElementById('gameVideo');
      if (section && video && games[selectedIndex].video) {
        video.src = games[selectedIndex].video;
        video.volume = 1.0;
        video.muted = false;
        video.load();
        section.style.display = 'flex';
        section.style.opacity = '1';
      }
    }

    // Swipe detection
    let startX = 0;
    carouselWrapper.addEventListener('touchstart', (e) => {
      startX = e.touches[0].clientX;
    });
    carouselWrapper.addEventListener('touchend', (e) => {
      const diff = startX - e.changedTouches[0].clientX;
      if (diff > 50)  shiftCarousel(1);
      if (diff < -50) shiftCarousel(-1);
    });
  }

  // Live password match check
  const confirmInput = document.getElementById('signupConfirm');
  if (confirmInput) {
    confirmInput.addEventListener('keydown', () => {
      const password = document.getElementById('signupPassword').value;
      const confirm  = confirmInput.value;
      if (confirm && password !== confirm) {
        showError('signupConfirmError', 'Passwords do not match.');
      } else {
        showError('signupConfirmError', '');
      }
    });
  }
});

// ── Shift carousel position (swipe only) ──
function shiftCarousel(direction) {
  if (currentIndex === null) currentIndex = 0;
  else currentIndex = (currentIndex + direction + games.length) % games.length;
  updateCarousel();
}

// ── Click a card ──
function selectCard(index) {
  if (index === 2) { showUnavailable(); return; }

  if (selectedIndex === index) {
    selectedIndex = null;
    currentIndex = null;
    clearBackground();
    hideVideo();
    updateCarousel();
    localStorage.removeItem('selectedGame');
    return;
  }

  selectedIndex = index;
  currentIndex = index;
  updateCarousel();
  localStorage.setItem('selectedGame', games[index].name);
  setBackground(games[index].art, true);
  showVideo(games[index].video);
}

// ── Hover a card ──
function hoverCard(index) {
  if (selectedIndex === index) return;
  currentIndex = index;
  updateCarousel();
  if (selectedIndex === null && games[index].art) {
    setBackground(games[index].art, false);
  }
}

// ── Mouse leave card ──
function unhoverCard() {
  if (selectedIndex === null) {
    currentIndex = null;
    clearBackground();
  } else {
    currentIndex = selectedIndex;
  }
  updateCarousel();
}

// ── Update carousel card classes ──
function updateCarousel() {
  const cards = document.querySelectorAll('.game-card');
  cards.forEach((card, i) => {
    card.classList.remove('active', 'selected', 'side');
    if (selectedIndex === i) {
      card.classList.add('selected');
    } else if (currentIndex === i) {
      card.classList.add('active');
    } else {
      card.classList.add('side');
    }
  });
}

// ── Background art ──
function setBackground(artSrc, fixed) {
  const bg = document.getElementById('carouselBg');
  if (!bg) return;
  bg.style.backgroundImage = `url('${artSrc}')`;
  bg.style.opacity = fixed ? '0.45' : '0.28';
  bg.style.transition = 'opacity 0.5s ease';

  const heroSection = document.querySelector('.hero-section');
  if (heroSection && fixed) {
    heroSection.classList.add('gif-hidden');
  }
}

function clearBackground() {
  const bg = document.getElementById('carouselBg');
  if (!bg) return;
  bg.style.opacity = '0';

  const heroSection = document.querySelector('.hero-section');
  if (heroSection) {
    heroSection.classList.remove('gif-hidden');
  }
}

// ── Video ──
function showVideo(src) {
  const section = document.getElementById('videoSection');
  const video = document.getElementById('gameVideo');
  if (!section || !video) return;

  video.pause();
  video.src = src;
  video.volume = 1.0;
  video.muted = false;
  video.load();
  video.play();

  section.style.display = 'flex';
  section.style.opacity = '0';
  section.style.transition = 'opacity 0.4s ease';

  setTimeout(() => {
    section.style.opacity = '1';
  }, 10);
}

function hideVideo() {
  const section = document.getElementById('videoSection');
  const video = document.getElementById('gameVideo');
  if (!section || !video) return;

  section.style.opacity = '0';
  section.style.transition = 'opacity 0.4s ease';

  setTimeout(() => {
    video.pause();
    section.style.display = 'none';
  }, 400);
}

// ── Unavailable Modal ──
function showUnavailable() {
  document.getElementById('modalOverlay').classList.add('active');
}

function closeModal() {
  document.getElementById('modalOverlay').classList.remove('active');
}

// ── Auth Modal ──
function openAuthModal() {
  document.getElementById('authModal').classList.add('active');
}

function closeAuthModal() {
  document.getElementById('authModal').classList.remove('active');
  clearAuthErrors();
}

// ── Tab Switching ──
function switchTab(tab) {
  const signinForm = document.getElementById('signinForm');
  const signupForm = document.getElementById('signupForm');
  const signinTab  = document.getElementById('signinTab');
  const signupTab  = document.getElementById('signupTab');

  clearAuthErrors();

  if (tab === 'signin') {
    signinForm.style.display = 'block';
    signupForm.style.display = 'none';
    signinTab.classList.add('active');
    signupTab.classList.remove('active');
  } else {
    signinForm.style.display = 'none';
    signupForm.style.display = 'block';
    signupTab.classList.add('active');
    signinTab.classList.remove('active');
  }
}

// ── Validation Helpers ──
function showError(id, msg) {
  const el = document.getElementById(id);
  if (el) el.textContent = msg;
}

function clearAuthErrors() {
  const errors = document.querySelectorAll('.error');
  errors.forEach(e => e.textContent = '');
}

function isValidEmail(email) {
  return email.includes('@') && email.includes('.');
}

// ── Sign In Handler ──
function handleSignIn(e) {
  e.preventDefault();
  let valid = true;
  clearAuthErrors();

  const email    = document.getElementById('signinEmail').value.trim();
  const password = document.getElementById('signinPassword').value;

  if (!email) {
    showError('signinEmailError', 'Email is required.');
    valid = false;
  } else if (!isValidEmail(email)) {
    showError('signinEmailError', 'Please enter a valid email.');
    valid = false;
  }

  if (!password) {
    showError('signinPasswordError', 'Password is required.');
    valid = false;
  }

  if (valid) {
    alert('Welcome back, Hunter.');
    closeAuthModal();
  }
}

// ── Sign Up Handler ──
async function handleSignUp(e) {
  e.preventDefault();
  let valid = true;
  clearAuthErrors();

  const username = document.getElementById('signupUsername').value.trim();
  const email    = document.getElementById('signupEmail').value.trim();
  const password = document.getElementById('signupPassword').value;
  const confirm  = document.getElementById('signupConfirm').value;

  if (!username) {
    showError('signupUsernameError', 'Username is required.');
    valid = false;
  } else if (!/^[a-zA-Z0-9_]+$/.test(username)) {
    showError('signupUsernameError', 'Username can only contain letters, numbers and underscores.');
    valid = false;
  }

  if (!email) {
    showError('signupEmailError', 'Email is required.');
    valid = false;
  } else if (!isValidEmail(email)) {
    showError('signupEmailError', 'Please enter a valid email.');
    valid = false;
  }

  if (!password) {
    showError('signupPasswordError', 'Password is required.');
    valid = false;
  } else if (password.length < 8) {
    showError('signupPasswordError', 'Password must be at least 8 characters.');
    valid = false;
  }

  if (!confirm) {
    showError('signupConfirmError', 'Please confirm your password.');
    valid = false;
  } else if (password !== confirm) {
    showError('signupConfirmError', 'Passwords do not match.');
    valid = false;
  }

  if (!valid) return;

  // Send to PHP
  try {
    const response = await fetch('signup.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ username, email, password, confirm })
    });

    const result = await response.json();

    if (result.success) {
      alert(result.message);
      closeAuthModal();
    } else {
      // Show server error under the form
      showError('signupUsernameError', result.message);
    }
  } catch (err) {
    showError('signupUsernameError', 'Something went wrong. Please try again.');
  }
}

// ── Accessibility ──
let ttsActive = false;
let utterance = null;

function toggleTTS() {
  const btn = document.getElementById('ttsBtn');
  if (!btn) return;
  const content = document.body.innerText;

  if (ttsActive) {
    window.speechSynthesis.cancel();
    ttsActive = false;
    btn.classList.remove('active');
    btn.textContent = '🔊 Read Aloud';
  } else {
    utterance = new SpeechSynthesisUtterance(content);
    utterance.rate = 0.9;
    utterance.pitch = 1;
    window.speechSynthesis.speak(utterance);
    ttsActive = true;
    btn.classList.add('active');
    btn.textContent = '🔇 Stop Reading';

    utterance.onend = () => {
      ttsActive = false;
      btn.classList.remove('active');
      btn.textContent = '🔊 Read Aloud';
    };
  }
}

function toggleContrast() {
  const btn = document.getElementById('contrastBtn');
  if (!btn) return;

  const isHighContrast = document.body.classList.toggle('high-contrast');

  if (isHighContrast) {
    btn.classList.add('active');
    localStorage.setItem('highContrast', 'true');
  } else {
    btn.classList.remove('active');
    localStorage.setItem('highContrast', 'false');
  }
}

function toggleKeyboardHints() {
  const hints = document.getElementById('keyboardHints');
  const btn = document.getElementById('keyboardBtn');
  if (!hints || !btn) return;
  if (hints.style.display === 'none') {
    hints.style.display = 'block';
    btn.classList.add('active');
  } else {
    hints.style.display = 'none';
    btn.classList.remove('active');
  }
}


// ── Page Transition ──
document.addEventListener('DOMContentLoaded', () => {
  const overlay = document.getElementById('pageOverlay');
  if (!overlay) return;

  // Fade in on page load
  setTimeout(() => {
    overlay.classList.add('fade-out');
  }, 50);

  // Fade out on nav click
  const links = document.querySelectorAll('nav a');
  links.forEach(link => {
    link.addEventListener('click', (e) => {
      e.preventDefault();
      const href = link.getAttribute('href');
      overlay.classList.remove('fade-out');
      overlay.classList.add('fade-in');
      setTimeout(() => {
        window.location.href = href;
      }, 500);
    });
  });
});