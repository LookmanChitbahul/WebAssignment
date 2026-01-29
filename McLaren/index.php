<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Parallel World Dealership</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma,
                Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        ul {
            list-style: none;
        }

        img {
            max-width: 100%;
        }

        /* Header Styles */
        .navbar {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
            z-index: 1000;
        }

        .nav-cont {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            position: relative;
        }

        .nav-child1 .logo {
            height: 40px;
        }

        .nav-child2a {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        .nav-child2a .navbar-nav {
            display: flex;
            gap: 25px;
            justify-content: center;
        }

        .nav-child2a .nav-link {
            color: #333;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-child2a .nav-link:hover,
        .nav-child2a .nav-link.active {
            color: #007bff;
        }

        .nav-child3 {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .account {
            font-size: 24px;
            color: #333;
        }

        .sign {
            background-color: #222a2f;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .sign:hover {
            background-color: #3a4a52;
        }

        /* Hamburger Menu Styles */
        .nav-child2b {
            display: none;
        }

        .account {
            font-size: 24px;
            color: #333;
        }

        .sign {
            background-color: #222a2f;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .sign:hover {
            background-color: #3a4a52;
        }

        /* Hamburger Menu Styles */
        .nav-child2b {
            display: none;
        }

        .hamburger-icon {
            width: 30px;
            height: 20px;
            position: relative;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .icon-1,
        .icon-2,
        .icon-3 {
            height: 3px;
            width: 100%;
            background-color: #333;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .gap .icon-1 {
            transform: translateY(8px) rotate(45deg);
        }

        .gap .icon-2 {
            opacity: 0;
        }

        .gap .icon-3 {
            transform: translateY(-8px) rotate(-45deg);
        }

        #nav {
            position: fixed;
            top: 70px;
            right: -100%;
            width: 250px;
            height: calc(100vh - 70px);
            background-color: white;
            box-shadow: -5px 0 15px rgba(0, 0, 0, 0.1);
            transition: right 0.3s ease;
            z-index: 1000;
            padding: 20px;
        }

        #nav.show {
            right: 0;
        }

        .ul {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .li a {
            display: block;
            padding: 10px 0;
            font-weight: 500;
            border-bottom: 1px solid #eee;
            transition: color 0.3s;
        }

        .li a:hover {
            color: #007bff;
        }

        /* Front Page Styles */
        .front {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 100px 20px 50px;
            overflow: hidden;
        }

        .back {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
            opacity: 0.9;
        }

        .front-child1 {
            flex: 1;
            max-width: 600px;
            z-index: 1;
        }

        .front-child1 h1 {
            font-size: 3.5rem;
            margin-bottom: 30px;
            color: #222a2f;
            line-height: 1.2;
        }

        .LetterVid {
            color: #08cddb;
        }

        .view {
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            margin-right: 15px;
            margin-bottom: 15px;
        }

        .view {
            background-color: transparent;
            color: #222a2f;
            border: 2px solid #222a2f;
        }

        .view:hover {
            background-color: #222a2f;
            color: white;
        }

        .book-btn,
        .rent-btn {
            background-color: #222a2f;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            transition: background-color 0.3s;
            margin: 5px;
        }

        .book-btn:hover,
        .rent-btn:hover {
            background-color: #3a4a52;
        }

        .front-child2 {
            flex: 1;
            position: relative;
            height: 400px;
        }

        .car {
            position: absolute;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s;
        }

        .car1 {
            width: 300px;
            top: 0;
            right: 100px;
            z-index: 2;
        }

        .car2 {
            width: 250px;
            bottom: 0;
            right: 0;
            z-index: 1;
        }

        .car:hover {
            transform: translateY(-10px);
        }

        /* Products Section */
        .products {
            position: relative;
            padding: 80px 20px;
        }

        .back2 {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
            opacity: 0.05;
        }

        .cars1-topic,
        .cars2-topic {
            text-align: center;
            margin-bottom: 50px;
        }

        .cars1-topic h1,
        .cars2-topic h1 {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: #222a2f;
        }

        .cars1-topic p,
        .cars2-topic p {
            font-size: 1.1rem;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }

        .cars1-main {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .cars1-main-child,
        .cars2-main-child,
        .cars3-main-child {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .cars1-main-child:hover,
        .cars2-main-child:hover,
        .cars3-main-child:hover {
            transform: translateY(-10px);
        }

        .car-cont1 {
            height: 200px;
            overflow: hidden;
        }

        .f1-car,
        .f2-car,
        .f3-car {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .car-cont2 {
            padding: 20px;
        }

        .car-cont2 h1 {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: #222a2f;
        }

        .car-info-cont {
            display: flex;
            justify-content: space-between;
            margin: 15px 0;
            font-weight: 500;
        }

        .car-cont2 ul {
            margin: 15px 0;
        }

        .car-cont2 li {
            padding: 5px 0;
            color: #666;
            border-bottom: 1px solid #eee;
        }

        .feature-btn {
            background-color: #222a2f;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-weight: 500;
            transition: background-color 0.3s;
        }

        .feature-btn:hover {
            background-color: #3a4a52;
        }

        .feature-btn.clicked {
            background-color: #007bff;
        }

        /* Rental and Booking Form Styles */
        .popup-book,
        .popup-rent {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 10000;
            justify-content: center;
            align-items: center;
        }

        .form-button-container,
        .form-rent-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            position: relative;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .form-button-container h2,
        .form-rent-container h2 {
            margin-bottom: 20px;
            text-align: center;
            color: #222a2f;
        }

        .form-button-container input,
        .form-rent-container input,
        .form-button-container select,
        .form-rent-container select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }

        .form-button-container button,
        .form-rent-container button {
            background-color: #222a2f;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            cursor: pointer;
            border-radius: 5px;
            font-size: 1rem;
            margin-top: 10px;
            transition: background-color 0.3s;
        }

        .form-button-container button:hover,
        .form-rent-container button:hover {
            background-color: #3a4a52;
        }

        .close {
            position: absolute;
            top: 15px;
            right: 20px;
            cursor: pointer;
            font-size: 24px;
            color: #222a2f;
            font-weight: bold;
        }

        .close:hover {
            color: #007bff;
        }

        /* Footer Styles */
        .footer {
            background-color: #222a2f;
            color: white;
            padding: 50px 20px 20px;
        }

        .footer-childs {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto 40px;
        }

        .footer-childs h1 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: #fff;
        }

        .footer-childs p {
            margin-bottom: 15px;
            color: #ccc;
        }

        .footer-childs a {
            display: block;
            margin-bottom: 10px;
            color: #ccc;
            transition: color 0.3s;
        }

        .footer-childs a:hover {
            color: white;
        }

        .info-cont {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .info-cont i {
            font-size: 1.5rem;
            color: #007bff;
            width: 30px;
        }

        .social-cont {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-cont i {
            font-size: 1.5rem;
            color: #ccc;
            transition: color 0.3s;
            cursor: pointer;
        }

        .social-cont i:hover {
            color: white;
        }

        .footer-form {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .footer-form input[type="email"] {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 5px;
        }

        .footer-form input[type="submit"] {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .confirm-cont {
            display: flex;
            align-items: center;
            gap: 10px;
            background-color: #d4edda;
            color: #155724;
            padding: 10px 15px;
            border-radius: 5px;
            margin-top: 15px;
        }

        .copy {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #444;
            color: #999;
            font-size: 0.9rem;
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .nav-child2a {
                display: none;
            }

            .nav-child2b {
                display: block;
            }

            .front {
                flex-direction: column;
                text-align: center;
            }

            .front-child1 {
                margin-bottom: 50px;
            }

            .front-child1 h1 {
                font-size: 2.5rem;
            }

            .cars1-main {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .front-child1 h1 {
                font-size: 2rem;
            }

            .cars1-topic h1,
            .cars2-topic h1 {
                font-size: 2rem;
            }

            .footer-form {
                flex-direction: column;
            }
        }

        @media (max-width: 576px) {
            .nav-cont {
                padding: 0 10px;
            }

            .front-child1 h1 {
                font-size: 1.8rem;
            }

            .view,
            .book-btn,
            .rent-btn {
                display: block;
                width: 100%;
                margin-right: 0;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <nav class="navbar navbar-expand-sm fixed-top">
        <div class="container-fluid nav-cont">
            <div class="nav-child1">
                <a class="navbar-brand" href="index.php">
                    <img class="logo logo1" src="images/Logo.jpg" alt="Nova Logo">
                </a>
            </div>

            <div class="nav-child2a">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNavDropdown">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="navbar-collapse collapse" id="navbarNavDropdown">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="../index.html">← Back to Brands</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="vehicles.html">Vehicles</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="about.html">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="contact.html">Contact</a>
                        </li>

                    </ul>
                </div>
            </div>
            <div class="nav-child2b">
                <div class="hamburger-icon" id="icon">
                    <div class="icon-1"></div>
                    <div class="icon-2"></div>
                    <div class="icon-3"></div>
                </div>

                <div id="nav">
                    <ul class="ul">
                        <li class="li li1">
                            <a href="index.php">Home</a>
                        </li>
                        <li class="li li2">
                            <a href="vehicles.html">Vehicles</a>
                        </li>
                        <li class="li li3">
                            <a href="about.html">About</a>
                        </li>
                        <li class="li li5">
                            <a href="contact.html">Contact</a>
                        </li>

                    </ul>
                </div>
            </div>


        </div>
    </nav>

    <!-- Front Page Section -->
    <div class="front">
        <video class="back" autoplay muted loop playsinline>
            <source src="images\McLarenVid.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="front-child1">
            <h1>

                <span class="LetterVid">Welcome to the other side McLaren</span>
            </h1>
            <button class="view">
                <a href="vehicles.html">View Cars</a>
            </button>
            <button class="book-btn" onclick="openBookForm()">Book Test Drive</button>
            <button class="rent-btn" onclick="openRentForm()">Rent a Car</button>
        </div>
        <div class="front-child2">
            <img class="car car1" src="images/McLaren P1.jpg" alt="Car 1">
            <img class="car car2" src="images/McLaren W1.jpg" alt="Car 2">
        </div>
    </div>

    <!-- Products Section -->
    <div class="products" id="product">
        <div class="prod-cont">
            <div class="cars-child1">
                <div class="cars1-topic">
                    <h1>FEATURED MCLARENS</h1>
                    <p>"Exclusive McLaren Selection for Ultimate Driving Excellence."</p>
                </div>
                <div class="cars1-main">
                    <div class="cars1-main-child">
                        <div class="car-cont1">
                            <img class="f1-car" src="images/McLaren Artura.jpg" alt="McLaren Artura">
                        </div>
                        <div class="car-cont2">
                            <h1>McLaren Artura</h1>
                            <hr>
                            <div class="car-info-cont">
                                <p>Hybrid Supercar</p>
                                <p>$254,100</p>
                            </div>
                            <ul>
                                <li>Year: 2024</li>
                                <li>Model: Artura</li>
                                <li>Engine: 3.0L V6 Hybrid</li>
                                <li>Power: 671 hp</li>
                                <li>Transmission: 8-Speed SSG</li>
                                <li>Top Speed: 205 mph</li>
                            </ul>
                            <button class="feature-btn" onclick="openBookFormWithCar('McLaren Artura')">
                                BOOK TEST DRIVE
                            </button>
                            <button class="rent-btn" onclick="openRentFormWithCar('McLaren Artura')">
                                RENT THIS CAR
                            </button>
                        </div>
                    </div>
                    <div class="cars2-main-child">
                        <div class="car-cont1">
                            <img class="f2-car" src="images/McLaren Artura Spider.jpg" alt="McLaren Artura Spider">
                        </div>
                        <div class="car-cont2">
                            <h1>McLaren Artura Spider</h1>
                            <hr>
                            <div class="car-info-cont">
                                <p>Convertible Hybrid</p>
                                <p>$265,000</p>
                            </div>
                            <ul>
                                <li>Year: 2024</li>
                                <li>Model: Artura Spider</li>
                                <li>Engine: 3.0L V6 Hybrid</li>
                                <li>Power: 671 hp</li>
                                <li>Transmission: 8-Speed SSG</li>
                                <li>Top Speed: 205 mph</li>
                            </ul>
                            <button class="feature-btn" onclick="openBookFormWithCar('McLaren Artura Spider')">
                                BOOK TEST DRIVE
                            </button>
                            <button class="rent-btn" onclick="openRentFormWithCar('McLaren Artura Spider')">
                                RENT THIS CAR
                            </button>
                        </div>
                    </div>
                    <div class="cars3-main-child">
                        <div class="car-cont1">
                            <img class="f3-car" src="images/McLaren GT.jpg" alt="McLaren GT">
                        </div>
                        <div class="car-cont2">
                            <h1>McLaren GT</h1>
                            <hr>
                            <div class="car-info-cont">
                                <p>Grand Tourer</p>
                                <p>$209,000</p>
                            </div>
                            <ul>
                                <li>Year: 2024</li>
                                <li>Model: GT</li>
                                <li>Engine: 4.0L V8 Twin-Turbo</li>
                                <li>Power: 612 hp</li>
                                <li>Transmission: 7-Speed SSG</li>
                                <li>Top Speed: 203 mph</li>
                            </ul>
                            <button class="feature-btn" onclick="openBookFormWithCar('McLaren GT')">
                                BOOK TEST DRIVE
                            </button>
                            <button class="rent-btn" onclick="openRentFormWithCar('McLaren GT')">
                                RENT THIS CAR
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="footer-childs">
            <div class="footer-child1">
                <h1>NOVA</h1>
                <p>We offer a wide range of vehicles for all your driving needs. We have the perfect car to meet your
                    needs.</p>
                <div class="info-cont">
                    <i class="fa-solid fa-phone"></i>
                    <div>
                        <p>Call Us</p>
                        <p>(+230) 5234-5678</p>
                    </div>
                </div>
                <div class="info-cont">
                    <i class="fa-solid fa-envelope"></i>
                    <div>
                        <p>Email Us</p>
                        <p>paralleldealer@gmail.com</p>
                    </div>
                </div>
                <div class="social-cont">
                    <i class="fa-brands fa-facebook"></i>
                    <i class="fa-brands fa-twitter"></i>
                    <i class="fa-brands fa-instagram"></i>
                    <i class="fa-brands fa-youtube"></i>
                </div>
            </div>

            <div class="footer-child3">
                <h1>WORKING HOURS</h1>
                <p>Mon - Fri: 9:00AM - 9:00PM</p>
                <p>Sat: 9:00AM - 7:00PM</p>
                <p>Sun: Closed</p>
            </div>
            <div class="footer-child4">
                <h1>SUBSCRIPTION</h1>
                <p>Subscribe your Email address for latest news & updates.</p>
                <form class="footer-form" id="subscribeForm">
                    <input type="email" placeholder="Enter Email Address" required>
                    <input type="submit" value="Submit">
                </form>
                <div class="confirm-cont" id="subscribeConfirm" style="display: none;">
                    <i class="fa-solid fa-check"></i>
                    <p>Thank You for Subscribing!</p>
                </div>
            </div>
        </div>
        <div class="copy">
            <p>Copyright &copy; Parallel World Dealership. All Rights Reserved.</p>
        </div>
    </div>

    <!-- Book Test Drive Form -->
    <div id="bookForm" class="popup-book">
        <div class="form-button-container">
            <span class="close" onclick="closeBookForm()">&times;</span>
            <h2>Book a Test Drive</h2>
            <input type="text" id="name" placeholder="Your Name" required>
            <input type="email" id="email" placeholder="Your Email" required>
            <input type="tel" id="phone" placeholder="Your Phone Number" required>
            <input type="date" id="testDriveDate" required>
            <input type="time" id="testDriveTime" required>
            <select id="car" required>
                <option value="">Select Car Model</option>
                <option value="McLaren Artura">McLaren Artura</option>
                <option value="McLaren Artura Spider">McLaren Artura Spider</option>
                <option value="McLaren GT">McLaren GT</option>
                <option value="McLaren GTS">McLaren GTS</option>
                <option value="McLaren 750S">McLaren 750S</option>
                <option value="McLaren 750S Spider">McLaren 750S Spider</option>
                <option value="McLaren 765LT">McLaren 765LT</option>
                <option value="McLaren Senna">McLaren Senna</option>
                <option value="McLaren P1">McLaren P1</option>
                <option value="McLaren Elva">McLaren Elva</option>
                <option value="McLaren W1">McLaren W1</option>
                <option value="McLaren 650S">McLaren 650S</option>
                <option value="McLaren 600LT">McLaren 600LT</option>
                <option value="McLaren 720S">McLaren 720S</option>
                <option value="McLaren MP4-12C">McLaren MP4-12C</option>
                <option value="McLaren 570S">McLaren 570S</option>
                <option value="McLaren 570GT">McLaren 570GT</option>
            </select>
            <button onclick="submitBookForm()">Book Now</button>
        </div>
    </div>

    <!-- Rent a Car Form -->
    <div id="rentForm" class="popup-rent">
        <div class="form-rent-container">
            <span class="close" onclick="closeRentForm()">&times;</span>
            <h2>Rent a Car</h2>
            <input type="text" id="rentFullName" placeholder="Your Full Name" required>
            <input type="email" id="rentEmail" placeholder="Your Email" required>
            <input type="tel" id="rentPhone" placeholder="Your Phone Number" required>
            <select id="rentCar" required>
                <option value="">Select Car Model</option>
                <option value="McLaren Artura">McLaren Artura</option>
                <option value="McLaren Artura Spider">McLaren Artura Spider</option>
                <option value="McLaren GT">McLaren GT</option>
                <option value="McLaren GTS">McLaren GTS</option>
                <option value="McLaren 750S">McLaren 750S</option>
                <option value="McLaren 750S Spider">McLaren 750S Spider</option>
                <option value="McLaren 765LT">McLaren 765LT</option>
                <option value="McLaren Senna">McLaren Senna</option>
                <option value="McLaren P1">McLaren P1</option>
                <option value="McLaren Elva">McLaren Elva</option>
                <option value="McLaren W1">McLaren W1</option>
                <option value="McLaren 650S">McLaren 650S</option>
                <option value="McLaren 600LT">McLaren 600LT</option>
                <option value="McLaren 720S">McLaren 720S</option>
                <option value="McLaren MP4-12C">McLaren MP4-12C</option>
                <option value="McLaren 570S">McLaren 570S</option>
                <option value="McLaren 570GT">McLaren 570GT</option>
            </select>
            <select id="rentColor" required>
                <option value="">Select Color</option>
                <option value="White">White</option>
                <option value="Black">Black</option>
                <option value="Silver">Silver</option>
                <option value="Red">Red</option>
            </select>
            <input type="date" id="rentStart" placeholder="Start Date" required>
            <input type="date" id="rentEnd" placeholder="End Date" required>
            <button onclick="submitRentForm()">Rent Now</button>
        </div>
    </div>
    <script src="main.js?v=<?php echo time(); ?>"></script>


</body>

</html>