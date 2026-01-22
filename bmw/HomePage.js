  // Rental Modal
  const rentalModal = document.getElementById("rentalModal");
  const rentBtn = document.getElementById("Rent-btn");
  const rentalClose = document.querySelector(".rental-close");
  const rentalCancel = document.querySelector(".rental-cancel");

  rentBtn.onclick = () => rentalModal.style.display = "flex";
  rentalClose.onclick = () => rentalModal.style.display = "none";
  rentalCancel.onclick = () => rentalModal.style.display = "none";

  // Test Drive Modal
  const testModal = document.getElementById("testDriveModal");
  const testBtn = document.getElementById("test-btn");
  const testClose = document.querySelector(".test-close");
  const testCancel = document.querySelector(".test-cancel");

  testBtn.onclick = () => testModal.style.display = "flex";
  testClose.onclick = () => testModal.style.display = "none";
  testCancel.onclick = () => testModal.style.display = "none";

  // Close modal on outside click
  window.onclick = (e) => {
    if (e.target === rentalModal) rentalModal.style.display = "none";
    if (e.target === testModal) testModal.style.display = "none";
  };









  //color for each BMW

const modelColorMap = {
  "BMW 3 sedan": ["Alpine White", "Black Sapphire", "Portimao Blue"],
  "BMW 3 Hybrid": ["Mineral Grey", "Sunset Orange", "Melbourne Red"],
  "BMW I7": ["Frozen Deep Grey", "Oxide Grey", "Tanzanite Blue"],
  "BMW IX": ["Storm Bay Metallic", "Sophisto Grey", "Aventurine Red"],
  "BMW X6": ["Manhattan Grey", "Arctic Race Blue", "Carbon Black"],
  "BMW XM": ["Cape York Green", "Dravit Grey", "Marina Bay Blue"]
};

document.getElementById("modelSelect").addEventListener("change", function () {
  const selectedModel = this.value;
  const colorSelect = document.getElementById("colorSelect");

  // Clear previous options
  colorSelect.innerHTML = '<option value="">Pick a color</option>';

  // Add new options
  if (modelColorMap[selectedModel]) {
    modelColorMap[selectedModel].forEach(color => {
      const option = document.createElement("option");
      option.value = color;
      option.textContent = color;
      colorSelect.appendChild(option);
    });
  }
});




