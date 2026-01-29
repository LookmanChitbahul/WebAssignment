<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Porsche - Models & Services</title>
  <link rel="stylesheet" href="porsche.css" />
  <link rel="icon" type="image/x-icon" href="images/logo.jpeg">
</head>

<body>
  <header>
    <nav class="navbar" role="navigation" aria-label="Porsche main navigation">
      <div class="nav-brand">Porsche</div>
      <ul class="nav-links">
        <li><a href="../index.html" tabindex="0">← Back to Brands</a></li>
        <li><a href="../index.html" tabindex="0">Home</a></li>
        <li><button id="rentBtn" tabindex="0" aria-haspopup="dialog" aria-controls="rentModal">Rent a Porsche</button>
        </li>
        <li><button id="testDriveBtn" tabindex="0" aria-haspopup="dialog" aria-controls="testDriveModal">Book a Test
            Drive</button></li>
      </ul>
    </nav>
  </header>

  <main>
    <section class="hero" aria-label="Porsche introduction video">
      <video id="intro-video" autoplay muted loop playsinline poster="videos/intro-poster.jpg" tabindex="-1">
        <source src="videos/intro.mp4" type="video/mp4" />
        Your browser does not support the video tag.
      </video>
      <div class="overlay"></div>
      <h1 class="hero-title">Experience Porsche Excellence</h1>
    </section>

    <section class="models" aria-label="Porsche car models">
      <h2>Our Models</h2>
      <div class="model-cards">
        <a href="models/taycan.html" class="model-card" tabindex="0" aria-label="Taycan model details">
          <img src="images/taycan.webp" alt="Porsche Taycan" />
          <h3>Taycan</h3>
        </a>
        <a href="models/cayenne.html" class="model-card" tabindex="0" aria-label="Cayenne model details">
          <img src="images/cayenne.avif" alt="Porsche Cayenne" />
          <h3>Cayenne</h3>
        </a>
        <a href="models/panamera.html" class="model-card" tabindex="0" aria-label="Panamera model details">
          <img src="images/panamera.avif" alt="Porsche Panamera" />
          <h3>Panamera</h3>
        </a>
        <a href="models/carrera.html" class="model-card" tabindex="0" aria-label="911 Carrera model details">
          <img src="images/carrera.jpeg" alt="Porsche 911 Carrera" />
          <h3>911 Carrera</h3>
        </a>
        <a href="models/macan.html" class="model-card" tabindex="0" aria-label="Macan model details">
          <img src="images/macan.jpeg" alt="Porsche Macan" />
          <h3>Macan</h3>
        </a>
        <a href="models/718cayman.html" class="model-card" tabindex="0" aria-label="718 Cayman model details">
          <img src="images/718cayman.jpeg" alt="Porsche 718 Cayman" />
          <h3>718 Cayman</h3>
        </a>
      </div>
    </section>
  </main>

  <!-- Rent a Porsche Modal -->
  <div id="rentModal" class="modal" role="dialog" aria-modal="true" aria-labelledby="rentModalTitle" aria-hidden="true">
    <div class="modal-content">
      <button class="close-btn" aria-label="Close Rent a Porsche form">&times;</button>
      <h2 id="rentModalTitle">Rent a Porsche</h2>
      <form id="rentForm" method="post" action="../back-end/rent_car.php" novalidate>
        <label for="rentName">Name *</label>
        <input type="text" id="rentName" name="fullname" required />

        <label for="rentEmail">Email *</label>
        <input type="email" id="rentEmail" name="email" required />

        <label for="rentPhone">Phone *</label>
        <input type="tel" id="rentPhone" name="phone" required pattern="^\+?[0-9\s\-]{7,15}$" />

        <label for="rentModel">Model *</label>
        <select id="rentModel" name="model" required>
          <option value="" disabled selected>Select a model</option>
          <option value="Taycan">Taycan</option>
          <option value="Cayenne">Cayenne</option>
          <option value="Panamera">Panamera</option>
          <option value="911 Carrera">911 Carrera</option>
          <option value="Macan">Macan</option>
          <option value="718 Cayman">718 Cayman</option>
        </select>

        <label for="rentColor">Color *</label>
        <input type="text" id="rentColor" name="color" required />

        <label for="rentFromDate">From Date *</label>
        <input type="date" id="rentFromDate" name="from_date" required />

        <label for="rentToDate">To Date *</label>
        <input type="date" id="rentToDate" name="to_date" required />

        <label for="rentNotes">Notes</label>
        <textarea id="rentNotes" name="notes" rows="3" placeholder="Additional information..."></textarea>

        <button type="submit">Submit Rental Request</button>
        <div id="rentFormMessage" role="alert" aria-live="polite"></div>
      </form>
    </div>
  </div>

  <!-- Book a Test Drive Modal -->
  <div id="testDriveModal" class="modal" role="dialog" aria-modal="true" aria-labelledby="testDriveModalTitle"
    aria-hidden="true">
    <div class="modal-content">
      <button class="close-btn" aria-label="Close Book a Test Drive form">&times;</button>
      <h2 id="testDriveModalTitle">Book a Test Drive</h2>
      <form id="testDriveForm" method="post" action="../back-end/book_test_drive.php" novalidate>
        <label for="testName">Name *</label>
        <input type="text" id="testName" name="fullname" required />

        <label for="testEmail">Email *</label>
        <input type="email" id="testEmail" name="email" required />

        <label for="testPhone">Phone *</label>
        <input type="tel" id="testPhone" name="phone" required pattern="^\+?[0-9\s\-]{7,15}$" />

        <label for="testModel">Model *</label>
        <select id="testModel" name="model" required>
          <option value="" disabled selected>Select a model</option>
          <option value="Taycan">Taycan</option>
          <option value="Cayenne">Cayenne</option>
          <option value="Panamera">Panamera</option>
          <option value="911 Carrera">911 Carrera</option>
          <option value="Macan">Macan</option>
          <option value="718 Cayman">718 Cayman</option>
        </select>

        <label for="testDate">Date *</label>
        <input type="date" id="testDate" name="date" required />

        <label for="testTime">Time *</label>
        <input type="time" id="testTime" name="time" required />

        <button type="submit">Book Test Drive</button>
        <div id="testDriveFormMessage" role="alert" aria-live="polite"></div>
      </form>
    </div>
  </div>

  <script src="porsche.js?v=<?php echo time(); ?>"></script>
</body>

</html>