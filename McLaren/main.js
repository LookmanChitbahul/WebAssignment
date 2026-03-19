// main.js - Complete JavaScript for Nova Cars McLaren Dealership

document.addEventListener('DOMContentLoaded', function () {
    initializeWebsite();
});

function initializeWebsite() {
    // Initialize all website functionality
    initializeHamburgerMenu();
    initializeForms();
    initializeVehicleTabs();
    setActiveNavigation();
    checkLoginStatus();
    initializeSmoothScrolling();
    initializeDateRestrictions();
    loadFAQ(); //this was needed for the FAQ
}

// Hamburger Menu Functionality
function initializeHamburgerMenu() {
    const hamburgerIcon = document.getElementById('icon');
    const nav = document.getElementById('nav');

    if (hamburgerIcon && nav) {
        hamburgerIcon.addEventListener('click', function () {
            this.classList.toggle('gap');
            nav.classList.toggle('show');
        });
    }

    // Close mobile menu when clicking on a link
    const navLinks = document.querySelectorAll('#nav a');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (hamburgerIcon) hamburgerIcon.classList.remove('gap');
            if (nav) nav.classList.remove('show');
        });
    });
}

// Form Initialization
function initializeForms() {
    // Subscription form handler
    const subscriptionForm = document.getElementById('subscribeForm');
    const subscriptionConfirm = document.getElementById('subscribeConfirm');

    if (subscriptionForm && subscriptionConfirm) {
        subscriptionForm.addEventListener('submit', function (e) {
            e.preventDefault();
            handleSubscription(this);
        });
    }

    // Contact form handler
    const contactForm = document.getElementById('contactForm');
    const contactConfirm = document.getElementById('contactConfirm');

    if (contactForm && contactConfirm) {
        contactForm.addEventListener('submit', function (e) {
            e.preventDefault();
            handleContactForm(this);
        });
    }
}

// Subscription Form Handler
function handleSubscription(form) {
    const formData = new FormData(form);
    const confirmElement = document.getElementById('subscribeConfirm');

    // Simple validation
    const email = formData.get('email');
    if (!isValidEmail(email)) {
        showNotification('Please enter a valid email address.', 'error');
        return;
    }

    // Show loading state
    const submitBtn = form.querySelector('input[type="submit"]');
    const originalText = submitBtn.value;
    submitBtn.value = 'Subscribing...';
    submitBtn.disabled = true;

    fetch('subscribe.php', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (confirmElement) {
                    confirmElement.style.display = 'flex';
                    setTimeout(() => {
                        confirmElement.style.display = 'none';
                    }, 3000);
                } else {
                    showNotification(data.message, 'success');
                }
                form.reset();
            } else {
                showNotification(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('An error occurred. Please try again.', 'error');
        })
        .finally(() => {
            submitBtn.value = originalText;
            submitBtn.disabled = false;
        });
}

// Contact Form Handler
function handleContactForm(form) {
    const formData = new FormData(form);
    const confirmElement = document.getElementById('contactConfirm');

    // Basic validation
    const name = formData.get('user_name');
    const email = formData.get('user_email');
    const message = formData.get('message');

    if (!name || !email || !message) {
        showNotification('Please fill out all required fields.', 'error');
        return;
    }

    if (!isValidEmail(email)) {
        showNotification('Please enter a valid email address.', 'error');
        return;
    }

    // Show loading state
    const submitBtn = form.querySelector('input[type="submit"]');
    const originalText = submitBtn.value;
    submitBtn.value = 'Sending...';
    submitBtn.disabled = true;

    fetch('contact_form.php', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (confirmElement) {
                    confirmElement.style.display = 'flex';
                    setTimeout(() => {
                        confirmElement.style.display = 'none';
                    }, 3000);
                } else {
                    showNotification(data.message, 'success');
                }
                form.reset();
            } else {
                showNotification(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('An error occurred. Please try again.', 'error');
        })
        .finally(() => {
            submitBtn.value = originalText;
            submitBtn.disabled = false;
        });
}

// Vehicle Tabs Functionality
function initializeVehicleTabs() {
    const tabButtons = document.querySelectorAll('.tab-btns');
    const vehicleTypes = document.querySelectorAll('.type');

    if (tabButtons.length > 0 && vehicleTypes.length > 0) {
        tabButtons.forEach(button => {
            button.addEventListener('click', function () {
                // Remove active class from all buttons
                tabButtons.forEach(btn => {
                    btn.classList.remove('tab-clicked');
                });

                // Add active class to clicked button
                this.classList.add('tab-clicked');

                // Get the target type
                const targetType = this.getAttribute('data-type');

                // Hide all vehicle types
                vehicleTypes.forEach(type => {
                    type.classList.remove('active');
                });

                // Show the target vehicle type
                const targetElement = document.querySelector(`.${targetType}`);
                if (targetElement) {
                    targetElement.classList.add('active');

                    // Smooth scroll to the section
                    setTimeout(() => {
                        targetElement.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }, 100);
                }
            });
        });
    }
}

// Navigation Active State
function setActiveNavigation() {
    const currentPage = window.location.pathname.split('/').pop() || 'index.php';
    const navLinks = document.querySelectorAll('.nav-link');
    const mobileNavLinks = document.querySelectorAll('#nav a');

    // Update desktop navigation
    navLinks.forEach(link => {
        const linkHref = link.getAttribute('href');
        if (currentPage === linkHref ||
            (currentPage === '' && linkHref === 'index.php') ||
            (currentPage === 'index.php' && linkHref === 'index.php')) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });

    // Update mobile navigation
    mobileNavLinks.forEach(link => {
        const linkHref = link.getAttribute('href');
        if (currentPage === linkHref ||
            (currentPage === '' && linkHref === 'index.php') ||
            (currentPage === 'index.php' && linkHref === 'index.php')) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
}

// Smooth Scrolling
function initializeSmoothScrolling() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();

            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                const headerHeight = document.querySelector('.navbar')?.offsetHeight || 70;
                const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - headerHeight;

                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
}

// Date Restrictions for Forms
function initializeDateRestrictions() {
    const today = new Date().toISOString().split('T')[0];

    // Set min dates for all date inputs
    document.querySelectorAll('input[type="date"]').forEach(input => {
        input.min = today;
    });
}

// Login Status Check
function checkLoginStatus() {
    fetch('check_session.php')
        .then(response => response.json())
        .then(data => {
            if (data.loggedIn) {
                updateUIForLoggedInUser(data.user);
            } else {
                updateUIForGuest();
            }
        })
        .catch(error => {
            console.error('Error checking session:', error);
            updateUIForGuest();
        });
}

function updateUIForLoggedInUser(user) {
    const signButtons = document.querySelectorAll('.sign');
    signButtons.forEach(button => {
        button.textContent = `Welcome, ${user.name}`;
        button.style.backgroundColor = '#28a745';
        button.onclick = null; // Remove any click handlers
    });
}

function updateUIForGuest() {
    const signButtons = document.querySelectorAll('.sign');
    signButtons.forEach(button => {
        button.textContent = 'Sign Up';
        button.style.backgroundColor = '#222a2f';
        // Add login/signup functionality here if needed
    });
}

// Book Test Drive Form Functions
function openBookForm() {
    document.getElementById("bookForm").style.display = "flex";
    document.body.style.overflow = "hidden"; // Prevent background scrolling
}

function openBookFormWithCar(carModel) {
    document.getElementById("bookForm").style.display = "flex";
    document.body.style.overflow = "hidden";

    if (carModel) {
        document.getElementById("car").value = carModel;
    }
}

function closeBookForm() {
    document.getElementById("bookForm").style.display = "none";
    document.body.style.overflow = "auto"; // Restore scrolling
    document.getElementById("bookForm").reset();
}

function submitBookForm() {
    const name = document.getElementById("name").value;
    const email = document.getElementById("email").value;
    const phone = document.getElementById("phone").value;
    const date = document.getElementById("testDriveDate").value;
    const time = document.getElementById("testDriveTime").value;
    const car = document.getElementById("car").value;
    const brand = "McLaren";

    if (!name || !email || !phone || !date || !time || !car) {
        showNotification('Please fill out all fields.', 'error');
        return;
    }

    if (!isValidEmail(email)) {
        showNotification('Please enter a valid email address.', 'error');
        return;
    }

    if (!isValidPhone(phone)) {
        showNotification('Please enter a valid phone number.', 'error');
        return;
    }

    // Create form data
    const formData = new FormData();
    formData.append('fullname', name);
    formData.append('email', email);
    formData.append('phone', phone);
    formData.append('date', date);
    formData.append('time', time);
    formData.append('model', car);
    formData.append('brand', brand);

    // Show loading state
    const submitBtn = document.querySelector('#bookForm button');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Booking...';
    submitBtn.disabled = true;

    // Send AJAX request to PHP
    fetch('../back-end/book_test_drive.php', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification(`Thank you, ${name}! ${data.message}`, 'success');
                closeBookForm();
            } else {
                showNotification(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('An error occurred. Please try again.', 'error');
        })
        .finally(() => {
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        });
}

// Rent a Car Form Functions
function openRentForm() {
    document.getElementById("rentForm").style.display = "flex";
    document.body.style.overflow = "hidden";
}

function openRentFormWithCar(carModel) {
    document.getElementById("rentForm").style.display = "flex";
    document.body.style.overflow = "hidden";

    if (carModel) {
        document.getElementById("rentCar").value = carModel;
    }
}

function closeRentForm() {
    document.getElementById("rentForm").style.display = "none";
    document.body.style.overflow = "auto";
    document.getElementById("rentForm").reset();
}

function submitRentForm() {
    const name = document.getElementById("rentFullName").value;
    const email = document.getElementById("rentEmail").value;
    const phone = document.getElementById("rentPhone").value;
    const car = document.getElementById("rentCar").value;
    const color = document.getElementById("rentColor").value;
    const startDate = document.getElementById("rentStart").value;
    const endDate = document.getElementById("rentEnd").value;
    const brand = "McLaren";

    if (!name || !email || !phone || !car || !color || !startDate || !endDate) {
        showNotification('Please fill out all fields.', 'error');
        return;
    }

    if (!isValidEmail(email)) {
        showNotification('Please enter a valid email address.', 'error');
        return;
    }

    if (!isValidPhone(phone)) {
        showNotification('Please enter a valid phone number.', 'error');
        return;
    }

    if (new Date(startDate) >= new Date(endDate)) {
        showNotification('End date must be after start date.', 'error');
        return;
    }

    // Create form data
    const formData = new FormData();
    formData.append('fullname', name);
    formData.append('email', email);
    formData.append('phone', phone);
    formData.append('model', car);
    formData.append('color', color);
    formData.append('from_date', startDate);
    formData.append('to_date', endDate);
    formData.append('brand', brand);

    // Show loading state
    const submitBtn = document.querySelector('#rentForm button');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Processing...';
    submitBtn.disabled = true;

    // Send AJAX request to PHP
    fetch('../back-end/rent_car.php', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification(`Thank you, ${name}! ${data.message}`, 'success');
                closeRentForm();
            } else {
                showNotification(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('An error occurred. Please try again.', 'error');
        })
        .finally(() => {
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        });
}

// Utility Functions
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function isValidPhone(phone) {
    const phoneRegex = /^\+?[\d\s\-\(\)]{7,15}$/;
    return phoneRegex.test(phone);
}

function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotification = document.querySelector('.custom-notification');
    if (existingNotification) {
        existingNotification.remove();
    }

    // Create notification element
    const notification = document.createElement('div');
    notification.className = `custom-notification custom-notification-${type}`;
    notification.innerHTML = `
        <span>${message}</span>
        <button onclick="this.parentElement.remove()">&times;</button>
    `;

    // Add styles if not already added
    if (!document.querySelector('#notification-styles')) {
        const styles = document.createElement('style');
        styles.id = 'notification-styles';
        styles.textContent = `
            .custom-notification {
                position: fixed;
                top: 100px;
                right: 20px;
                padding: 15px 20px;
                border-radius: 5px;
                color: white;
                font-weight: 500;
                z-index: 10000;
                max-width: 300px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                display: flex;
                justify-content: space-between;
                align-items: center;
                animation: slideIn 0.3s ease;
            }
            .custom-notification-success { background-color: #28a745; }
            .custom-notification-error { background-color: #dc3545; }
            .custom-notification-info { background-color: #17a2b8; }
            .custom-notification button {
                background: none;
                border: none;
                color: white;
                font-size: 18px;
                cursor: pointer;
                margin-left: 10px;
            }
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
        `;
        document.head.appendChild(styles);
    }

    document.body.appendChild(notification);

    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 5000);
}

// Close popups when clicking outside
document.addEventListener('click', function (e) {
    // Book form
    const bookForm = document.getElementById('bookForm');
    if (bookForm && e.target === bookForm) {
        closeBookForm();
    }

    // Rent form
    const rentForm = document.getElementById('rentForm');
    if (rentForm && e.target === rentForm) {
        closeRentForm();
    }
});

// Close popups with Escape key
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        closeBookForm();
        closeRentForm();
    }
});

// Export functions for global access (if needed in HTML onclick attributes)
window.openBookForm = openBookForm;
window.openBookFormWithCar = openBookFormWithCar;
window.closeBookForm = closeBookForm;
window.submitBookForm = submitBookForm;
window.openRentForm = openRentForm;
window.openRentFormWithCar = openRentFormWithCar;
window.closeRentForm = closeRentForm;
window.submitRentForm = submitRentForm;

// FAQ Dynamic Loader
function loadFAQ() {
    const faqContainer = document.getElementById('faq-container');
    if (!faqContainer) return; // Only run on pages that have the FAQ container

    fetch('faq_loader.php?ajax=load_faq')
        .then(response => response.json())
        .then(data => {
            const spinner = document.getElementById('faq-loader-spinner');
            if (spinner) spinner.style.display = 'none';

            if (data.success) {
                faqContainer.innerHTML = data.html;
            } else {
                faqContainer.innerHTML = `
                    <div class="alert alert-danger text-center">
                        Failed to load FAQ: ${data.message}
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading FAQ:', error);
            const spinner = document.getElementById('faq-loader-spinner');
            if (spinner) spinner.style.display = 'none';
            faqContainer.innerHTML = `
                <div class="alert alert-danger text-center">
                    Error loading FAQ. Please try again later.
                </div>
            `;
        });
}