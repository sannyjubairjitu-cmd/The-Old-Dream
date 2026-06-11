// ── Text to Speech ──
let ttsActive = false;
let utterance = null;

function toggleTTS() {
  const btn = document.getElementById('ttsBtn');
  const content = document.getElementById('aboutContent').innerText;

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

    // Reset when done
    utterance.onend = () => {
      ttsActive = false;
      btn.classList.remove('active');
      btn.textContent = '🔊 Read Aloud';
    };
  }
}

// ── High Contrast Toggle ──
function toggleContrast() {
  const btn = document.getElementById('contrastBtn');
  document.body.classList.toggle('high-contrast');
  if (document.body.classList.contains('high-contrast')) {
    btn.classList.add('active');
    localStorage.setItem('highContrast', 'true');
  } else {
    btn.classList.remove('active');
    localStorage.setItem('highContrast', 'false');
  }
}

// ── Keyboard Hints Toggle ──
function toggleKeyboardHints() {
  const hints = document.getElementById('keyboardHints');
  const btn = document.getElementById('keyboardBtn');
  if (hints.style.display === 'none') {
    hints.style.display = 'block';
    btn.classList.add('active');
  } else {
    hints.style.display = 'none';
    btn.classList.remove('active');
  }
}

// ── Restore high contrast on page load ──
window.addEventListener('DOMContentLoaded', () => {
  if (localStorage.getItem('highContrast') === 'true') {
    document.body.classList.add('high-contrast');
    document.getElementById('contrastBtn').classList.add('active');
  }
});