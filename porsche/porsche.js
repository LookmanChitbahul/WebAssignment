// porsche.js

document.addEventListener('DOMContentLoaded', () => {
  // Modal elements
  const rentBtn = document.getElementById('rentBtn');
  const testDriveBtn = document.getElementById('testDriveBtn');
  const rentModal = document.getElementById('rentModal');
  const testDriveModal = document.getElementById('testDriveModal');
  const rentCloseBtn = rentModal.querySelector('.close-btn');
  const testDriveCloseBtn = testDriveModal.querySelector('.close-btn');

  // Forms and messages
  const rentForm = document.getElementById('rentForm');
  const rentFormMessage = document.getElementById('rentFormMessage');
  const testDriveForm = document.getElementById('testDriveForm');
  const testDriveFormMessage = document.getElementById('testDriveFormMessage');

  // Utility: open modal
  function openModal(modal) {
    modal.setAttribute('aria-hidden', 'false');
    modal.style.display = 'flex';
    // Focus first input
    const firstInput = modal.querySelector('input, select, textarea, button');
    if (firstInput) firstInput.focus();
    // Trap focus inside modal
    trapFocus(modal);
  }

  // Utility: close modal
  function closeModal(modal) {
    modal.setAttribute('aria-hidden', 'true');
    modal.style.display = 'none';
    // Return focus to button that opened modal
    if (modal === rentModal) rentBtn.focus();
    else if (modal === testDriveModal) testDriveBtn.focus();
  }

  // Trap focus inside modal for accessibility
  function trapFocus(modal) {
    const focusableElements = modal.querySelectorAll(
      'a[href], area[href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), button:not([disabled]), iframe, object, embed, [tabindex="0"], [contenteditable]'
    );
    const firstFocusable = focusableElements[0];
    const lastFocusable = focusableElements[focusableElements.length - 1];

    function handleFocus(e) {
      if (e.key === 'Tab') {
        if (e.shiftKey) {
          if (document.activeElement === firstFocusable) {
            e.preventDefault();
            lastFocusable.focus();
          }
        } else {
          if (document.activeElement === lastFocusable) {
            e.preventDefault();
            firstFocusable.focus();
          }
        }
      }
      if (e.key === 'Escape') {
        closeModal(modal);
      }
    }

    modal.addEventListener('keydown', handleFocus);

    // Remove listener when modal closes
    function cleanup() {
      modal.removeEventListener('keydown', handleFocus);
      modal.removeEventListener('transitionend', cleanup);
    }

    modal.addEventListener('transitionend', cleanup);
  }

  // Open modals on button click
  rentBtn.addEventListener('click', () => openModal(rentModal));
  testDriveBtn.addEventListener('click', () => openModal(testDriveModal));

  // Close modals on close button click
  rentCloseBtn.addEventListener('click', () => closeModal(rentModal));
  testDriveCloseBtn.addEventListener('click', () => closeModal(testDriveModal));

  // Close modal if clicking outside modal content
  [rentModal, testDriveModal].forEach((modal) => {
    modal.addEventListener('click', (e) => {
      if (e.target === modal) {
        closeModal(modal);
      }
    });
  });

  // AJAX form submission for Rent a Porsche
  rentForm.addEventListener('submit', (e) => {
    e.preventDefault();
    rentFormMessage.textContent = '';
    const formData = new FormData(rentForm);
    formData.append('brand', 'porsche');

    fetch(rentForm.action, {
      method: 'POST',
      body: formData,
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          rentFormMessage.style.color = 'green';
          rentFormMessage.textContent = 'Rental request submitted successfully!';
          rentForm.reset();
        } else {
          rentFormMessage.style.color = 'red';
          rentFormMessage.textContent = data.message || 'Submission failed. Please try again.';
        }
      })
      .catch(() => {
        rentFormMessage.style.color = 'red';
        rentFormMessage.textContent = 'Network error. Please try again later.';
      });
  });

  // AJAX form submission for Book a Test Drive
  testDriveForm.addEventListener('submit', (e) => {
    e.preventDefault();
    testDriveFormMessage.textContent = '';
    const formData = new FormData(testDriveForm);
    formData.append('brand', 'porsche');

    fetch(testDriveForm.action, {
      method: 'POST',
      body: formData,
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          testDriveFormMessage.style.color = 'green';
          testDriveFormMessage.textContent = 'Test drive booked successfully!';
          testDriveForm.reset();
        } else {
          testDriveFormMessage.style.color = 'red';
          testDriveFormMessage.textContent = data.message || 'Submission failed. Please try again.';
        }
      })
      .catch(() => {
        testDriveFormMessage.style.color = 'red';
        testDriveFormMessage.textContent = 'Network error. Please try again later.';
      });
  });
});
