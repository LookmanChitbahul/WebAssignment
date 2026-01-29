<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register - Car Rental</title>
    <link rel="stylesheet" href="Login.css">
    <link rel="icon" type="image/x-icon" href="logo.png">
</head>

<body>

    <div class="container-1">
        <div class="left-box">
            <p id="left-text">Join Us<br>Start Your Journey!</p>
        </div>

        <div class="sign-box">
            <div class="form-content">
                <form id="registerForm">
                    <h1 id="h1">Create Account</h1>

                    <div id="message" style="display:none; padding: 10px; margin-bottom: 10px; border-radius: 5px;">
                    </div>

                    <label for="name-box">Full Name</label>
                    <input id="name-box" name="name" type="text" placeholder="Enter your name" required><br>

                    <label for="email-box">Email</label>
                    <input id="email-box" name="email" type="email" placeholder="e.g. email@gmail.com" required><br>

                    <label for="password-box">Password</label>
                    <input id="password-box" name="password" type="password" placeholder="At least 6 characters"
                        required><br>

                    <label for="confirm-password-box">Confirm Password</label>
                    <input id="confirm-password-box" name="confirm_password" type="password"
                        placeholder="Re-enter password" required><br>

                    <button class="signup-btn" type="submit">
                        Register <span class="arrow"></span>
                    </button><br>

                    <p style="margin-top: 10px;">
                        Already have an account?
                        <a id="reference" href="loginPage.php">Sign in!</a>
                    </p>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('registerForm').addEventListener('submit', function (e) {
            e.preventDefault();

            const messageDiv = document.getElementById('message');
            const name = document.getElementById('name-box').value;
            const email = document.getElementById('email-box').value;
            const password = document.getElementById('password-box').value;
            const confirmPassword = document.getElementById('confirm-password-box').value;

            // Client-side validation
            if (password !== confirmPassword) {
                messageDiv.style.display = 'block';
                messageDiv.style.backgroundColor = '#f8d7da';
                messageDiv.style.color = '#721c24';
                messageDiv.textContent = 'Passwords do not match!';
                return;
            }

            const formData = new FormData();
            formData.append('name', name);
            formData.append('email', email);
            formData.append('password', password);

            fetch('register.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    messageDiv.style.display = 'block';
                    if (data.success) {
                        messageDiv.style.backgroundColor = '#d4edda';
                        messageDiv.style.color = '#155724';
                        messageDiv.textContent = data.message;
                        setTimeout(() => {
                            window.location.href = '../index.html';
                        }, 1500);
                    } else {
                        messageDiv.style.backgroundColor = '#f8d7da';
                        messageDiv.style.color = '#721c24';
                        messageDiv.textContent = data.message;
                    }
                })
                .catch(error => {
                    messageDiv.style.display = 'block';
                    messageDiv.style.backgroundColor = '#f8d7da';
                    messageDiv.style.color = '#721c24';
                    messageDiv.textContent = 'An error occurred. Please try again.';
                    console.error('Error:', error);
                });
        });
    </script>

</body>

</html>