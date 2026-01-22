<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign In - Car Rental</title>
    <link rel="stylesheet" href="/Web/Login.css">
    <link rel="icon" type="image/x-icon" href="logo.png">
</head>
<body>
  <form method="POST" action="/Web/Database.php">
    <h1 id="h1">Sign In</h1>

    <label for="name-">Name</label>
    <input id="name" name="fullname" type="text" placeholder="Your full name" required><br>

    <label for="email">Email</label>
    <input id="email" name="email" type="email" placeholder="e.g. email@gmail.com" required><br>

    <label for="password">Password</label>
    <input id="password" name="Password" type="password" placeholder="Enter Password" required><br>

    <button class="signup-btn" type="submit">Log in <span class="arrow"></span></button>
</form>

<script>
function validateForm() {
    const name = document.getElementById("fullname").value.trim();
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("Password").value;

    const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

    if (name.length < 3) {
        alert("Name must be at least 3 characters.");
        return false;
    }

    if (!email.match(emailPattern)) {
        alert("Please enter a valid email address.");
        return false;
    }

    if (password.length < 6) {
        alert("Password must be at least 6 characters.");
        return false;
    }

    return true;
}
</script>




</body>
</html>