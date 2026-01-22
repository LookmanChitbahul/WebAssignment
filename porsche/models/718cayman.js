// 718cayman.js

document.addEventListener('DOMContentLoaded', () => {
  const goBackBtn = document.getElementById('goBackBtn');

  // Go back to Porsche homepage
  goBackBtn.addEventListener('click', () => {
    window.location.href = '../porsche.html';
  });

  // Keyboard support for go back button
  goBackBtn.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault();
      goBackBtn.click();
    }
  });
});