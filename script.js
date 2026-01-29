// script.js

document.addEventListener('DOMContentLoaded', () => {
  const video = document.getElementById('background-video');
  const brandCards = document.querySelectorAll('.brand-card');
  const brandVideos = {
    porsche: 'videos/porsche.mp4',
    rollsroyce: 'videos/rollsroyce.mp4',
    mclaren: 'videos/mclaren.mp4',
    bmw: 'videos/bmw.mp4',
  };
  const defaultVideo = 'videos/all-brands.mp4';
  const defaultPoster = 'videos/all-brands-poster.jpg';

  // Helper: change video source and play
  function changeVideo(src) {
    if (video.getAttribute('src') === src) return;
    video.pause();
    video.src = src;
    video.load();
    video.play().catch(() => {
      // Autoplay might be blocked, ignore
    });
  }

  // Reset video to default
  function resetVideo() {
    video.pause();
    video.src = defaultVideo;
    video.load();
    video.play().catch(() => {});
  }

  // Handle hover/focus on brand cards
  brandCards.forEach((card) => {
    const brand = card.dataset.brand;

    // Mouse enter
    card.addEventListener('mouseenter', () => {
      changeVideo(brandVideos[brand]);
      card.classList.add('active');
      card.parentElement.classList.add('dimmed');
    });

    // Mouse leave
    card.addEventListener('mouseleave', () => {
      resetVideo();
      card.classList.remove('active');
      card.parentElement.classList.remove('dimmed');
    });

    // Keyboard focus
    card.addEventListener('focus', () => {
      changeVideo(brandVideos[brand]);
      card.classList.add('active');
      card.parentElement.classList.add('dimmed');
    });

    // Keyboard blur
    card.addEventListener('blur', () => {
      resetVideo();
      card.classList.remove('active');
      card.parentElement.classList.remove('dimmed');
    });

    // Click or Enter/Space key to navigate
    if (brand === 'porsche') {
      card.addEventListener('click', () => {
        window.location.href = `./porsche/porsche.html`;
      });
    } else if (brand === 'mclaren') {
      card.addEventListener('click', () => {
        window.location.href = `./McLaren/index.html`;
      });
    } else if (brand === 'bmw') {
      card.addEventListener('click', () => {
        window.location.href = `./bmw/HomePage.php`;
      });
    }
    card.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        card.click();
      }
    });
  });
});