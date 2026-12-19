// account dropdown button
const accountButton = document.getElementById("accountButton");
const dropdown = document.getElementById("myDropdown");

if (accountButton && dropdown) {
    accountButton.addEventListener("click", function () {
        const isOpen = dropdown.classList.toggle("show");
        accountButton.setAttribute("aria-expanded", isOpen);
    });

    document.addEventListener("click", function (event) {
        if (!accountButton.contains(event.target) && !dropdown.contains(event.target)) {
            dropdown.classList.remove("show");
            accountButton.setAttribute("aria-expanded", "false");
        }
    });
}

// Leaflet
const mapElement = document.getElementById("map");

if (mapElement) {
    const libraryLocation = [39.63405, 22.4178];
    const map = L.map("map").setView(libraryLocation, 16);

    L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);
    
    L.marker(libraryLocation).addTo(map).bindPopup("Library of Larissa");
}

// Add browser validation to the authentication forms
const authForms = document.querySelectorAll(".auth-container form");
authForms.forEach(form => {
    const requiredFields = form.querySelectorAll("[required]");
    requiredFields.forEach(field => {
        field.addEventListener("input", function () {
            field.setCustomValidity("");
        });

        field.addEventListener("change", function () {
            field.setCustomValidity("");
        });
    });

    form.addEventListener("submit", function (event) {
        for (const field of requiredFields) {
            if (["text", "email", "password"].includes(field.type) && field.value.trim() === "") {
                field.setCustomValidity("Please complete this field.");
                event.preventDefault();
                field.reportValidity();
                return;
            }
        }
    });
});