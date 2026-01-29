<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rolls Royce</title>
    <link rel="stylesheet" href="style1.css">
</head>

<body>
    <header>
        <div class="logo">
            <img src="image/Rolls-Royce-logo.png">
        </div>
        <nav>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#cars">Cars</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
        <button class="book-btn" onclick="openForm()">Book a Test Drive</button>
        <button class="rent-btn" onclick="openRentForm()">Rent a Car</button>
    </header>
    <section id="home" class="motor">
        <div class="motor-content">
            <p>ROLLS-ROYCE MOTOR CARS PRESENTS</p>
            <h1>VOICE OF THE MAKER</h1>
            <p>AN INSPIRING GREATNESS SERIES</p>
            <button onclick="scrollToCars()">Explore Cars</button>
        </div>
    </section>
    <section id="cars" class="model-section">
        <h2>Our Latest Collection</h2>
        <div class="model-grid">
            <div class="model-card">
                <img src="image/spectre.webp" alt="Spectre">
                <div class="card-content">
                    <h3>SPECTRE</h3>
                    <button class="discover-btn" onclick="location.href='spectre-details.html'">Discover More</button>
                </div>
            </div>
            <div class="model-card">
                <img src="image/cullinan.jpg" alt="Cullinan">
                <div class="card-content">
                    <h3>CULLINAN SERIES II</h3>
                    <button class="discover-btn" onclick="location.href='cullinan-details.html'">Discover More</button>
                </div>
            </div>
            <div class="model-card">
                <img src="image/phantom.jpg" alt="Phantom">
                <div class="card-content">
                    <h3>PHANTOM</h3>
                    <button class="discover-btn" onclick="location.href='phantom-details.html'">Discover More</button>
                </div>
            </div>
        </div>
    </section>
    <section id="about" class="about-section">
        <h1>CONTINUE YOUR JOURNEY</h1>
        <h2>Delve further into stories of inspiring Greatness.</h2>
        <p>We have been at the forefront of innovation for more than a hundred years, helping to power, protect and
            connect the modern world.</p>
        <p>Today, we are working on a multi-year transformation to unlock our full potential. We are building on our
            enduring, distinctive strengths to create a high-performing, competitive, resilient and growing Rolls-Royce.
            We will continue to design, build and maintain systems that provide mission-critical power to customers.</p>
    </section>
    <section id="contact" class="contact-section">
        <h2>Contact Us</h2>
        <p>Email: @rolls-roycemotorcarsna.com | Phone: +1877 877 3735</p>
    </section>
    <div id="popupForm" class="popup-book">
        <div class="form-button-container">
            <span class="close" onclick="closeForm()">&times;</span>
            <h2>Book a Test Drive</h2>
            <input type="text" id="name" placeholder="Your Name" required>
            <input type="email" id="email" placeholder="Your Email" required>
            <input type="tel" id="bookPhone" placeholder="Phone Number" required>
            <select id="car" required>
                <option value="">Select Car Model</option>
                <option value="Spectre">Spectre</option>
                <option value="Cullinan Series II">Cullinan Series II</option>
                <option value="Phantom">Phantom</option>
            </select>

            <select id="bookColor" required>
                <option value="">Select Color</option>
                <option value="Black">Black</option>
                <option value="White">White</option>
                <option value="Silver">Silver</option>
                <option value="Blue">Blue</option>
                <option value="Red">Red</option>
                <option value="Grey">Grey</option>
                <option value="Champagne">Champagne</option>
                <option value="Navy">Navy</option>
            </select>
            <input type="date" id="bookDate" placeholder="Preferred Date" required>
            <input type="time" id="bookTime" placeholder="Preferred Time" required>
            <button onclick="submitForm()">Book Now</button>
        </div>
    </div>
    <div id="rentForm" class="popup-rent">
        <div class="form-rent-container">
            <span class="close" onclick="closeRentForm()">&times;</span>
            <h2>Rent a Car</h2>
            <input type="text" id="rentName" placeholder="Your Name" required>
            <input type="email" id="rentEmail" placeholder="Your Email" required>
            <input type="tel" id="rentPhone" placeholder="Phone Number" required>
            <select id="rentCar" required>
                <option value="">Select Car Model</option>
                <option value="Spectre">Spectre</option>
                <option value="Cullinan Series II">Cullinan Series II</option>
                <option value="Phantom">Phantom</option>
            </select>
            <select id="rentColor" required>
                <option value="">Select Color</option>
                <option value="Black">Black</option>
                <option value="White">White</option>
                <option value="Silver">Silver</option>
                <option value="Blue">Blue</option>
                <option value="Red">Red</option>
                <option value="Grey">Grey</option>
                <option value="Champagne">Champagne</option>
                <option value="Navy">Navy</option>
            </select>

            <input type="date" id="rentStart" placeholder="Start Date" required>
            <input type="date" id="rentEnd" placeholder="End Date" required>
            <button onclick="submitRentForm()">Rent Now</button>
        </div>
    </div>
    <footer>
        <p>ROLLS-ROYCE</p>
        <p>Motor Cars</p>
    </footer>
    <script src="script.js?v=<?php echo time(); ?>"></script>
</body>

</html>