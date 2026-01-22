// Scroll to car section
function scrollToCars() {
    document.getElementById("cars").scrollIntoView({ behavior: "smooth" });
}

// Open popup form
function openForm() {
    document.getElementById("popupForm").style.display = "flex";
}

// Close popup form
function closeForm() {
    document.getElementById("popupForm").style.display = "none";
}

// Submit form
function submitForm() {
    const name = document.getElementById("name").value;
    const email = document.getElementById("email").value;
    const car = document.getElementById("car").value;

    if (name && email && car) {
        alert(`Thank you, ${name}! Your test drive for ${car} has been booked.`);
        closeForm();
    } else {
        alert("Please fill out all fields.");
    }
}

function openForm() {
    document.getElementById("popupForm").style.display = "flex";
}

function closeForm() {
    document.getElementById("popupForm").style.display = "none";
}

function submitForm() {
    alert("Test drive booked successfully!");
    closeForm();
}

function submitForm() {
    const name = document.getElementById("name").value;
    const email = document.getElementById("email").value;
    const car = document.getElementById("car").value;

    if (name && email && car) {
        alert(`Thank you, ${name}! Your test drive for ${car} has been booked.`);
        closeForm();
    } else {
        alert("Please fill out all fields.");
    }
}
function openRentForm() {
    document.getElementById("rentForm").style.display = "flex";
}
function closeRentForm() {
    document.getElementById("rentForm").style.display = "none";
}
function submitRentForm() {
    const name = document.getElementById("rentName").value;
    const email = document.getElementById("rentEmail").value;
    const phone = document.getElementById("rentPhone").value;
    const car = document.getElementById("rentCar").value;
    const color = document.getElementById("rentColor").value;
    const startDate = document.getElementById("rentStart").value;
    const endDate = document.getElementById("rentEnd").value;

    if (name && email && phone && car && color && startDate && endDate) {
        alert(`Thank you, ${name}! Your rental for the ${color} ${car} from ${startDate} to ${endDate} has been submitted!`);
        closeRentForm();
    } else {
        alert("Please fill out all fields.");
    }
}

function scrollToCars() {
    document.getElementById("cars").scrollIntoView({ behavior: "smooth" });
}
