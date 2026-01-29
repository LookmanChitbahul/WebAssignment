// Scroll to car section
function scrollToCars() {
    document.getElementById("cars").scrollIntoView({ behavior: "smooth" });
}

// --- Test Drive Form ---

function openForm() {
    document.getElementById("popupForm").style.display = "flex";
}

function closeForm() {
    document.getElementById("popupForm").style.display = "none";
}

function submitForm() {
    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const phone = document.getElementById("bookPhone").value.trim();
    const car = document.getElementById("car").value;
    const date = document.getElementById("bookDate").value;
    const time = document.getElementById("bookTime").value;

    if (!name || !email || !phone || !car || !date || !time) {
        alert("Please fill out all fields.");
        return;
    }

    const formData = new FormData();
    formData.append('fullname', name);
    formData.append('email', email);
    formData.append('phone', phone);
    formData.append('model', car);
    formData.append('date', date);
    formData.append('time', time);
    formData.append('brand', 'rollsroyce');

    fetch('../back-end/book_test_drive.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            closeForm();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
    });
}

// --- Rental Form ---

function openRentForm() {
    document.getElementById("rentForm").style.display = "flex";
}

function closeRentForm() {
    document.getElementById("rentForm").style.display = "none";
}

function submitRentForm() {
    const name = document.getElementById("rentName").value.trim();
    const email = document.getElementById("rentEmail").value.trim();
    const phone = document.getElementById("rentPhone").value.trim();
    const car = document.getElementById("rentCar").value;
    const color = document.getElementById("rentColor").value;
    const startDate = document.getElementById("rentStart").value;
    const endDate = document.getElementById("rentEnd").value;
    
    // Notes are optional in PHP but let's send em if we had a field, but we don't in HTML so skipping

    if (!name || !email || !phone || !car || !color || !startDate || !endDate) {
        alert("Please fill out all fields.");
        return;
    }

    const formData = new FormData();
    formData.append('fullname', name);
    formData.append('email', email);
    formData.append('phone', phone);
    formData.append('model', car);
    formData.append('color', color);
    formData.append('start_Date', startDate);
    formData.append('end_Date', endDate);
    formData.append('brand', 'rollsroyce');

    fetch('../back-end/rent_car.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            closeRentForm();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
    });
}
