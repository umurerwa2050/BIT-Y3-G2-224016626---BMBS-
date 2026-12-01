
const bookingForm = document.querySelector("#booking-form");

if (bookingForm) {
    const nameInput = document.querySelector("#bride-name");
    const emailInput = document.querySelector("#email");
    const dateInput = document.querySelector("#booking-date");
    const artistInput = document.querySelector("#artist_id");
    const serviceInput = document.querySelector("#service_id");
    const message = document.querySelector("#form-message");

    // Display only services belonging to the selected artist
    artistInput.addEventListener("change", function () {
        const selectedArtist = artistInput.value;

        serviceInput.value = "";

        Array.from(serviceInput.options).forEach(function (option, index) {
            if (index === 0) {
                option.hidden = false;
            } else {
                option.hidden =
                    option.dataset.artistId !== selectedArtist;
            }
        });
    });

    bookingForm.addEventListener("submit", function (event) {
        event.preventDefault();

        function showMessage(text, isError, invalidInput) {
            message.textContent = text;
            message.classList.toggle("is-error", isError);
            message.classList.toggle("is-success", !isError);

            if (invalidInput) {
                invalidInput.setAttribute("aria-invalid", "true");
                invalidInput.focus();
            }
        }

        const inputs = [
            nameInput,
            emailInput,
            dateInput,
            artistInput,
            serviceInput
        ];

        inputs.forEach(function (input) {
            input.removeAttribute("aria-invalid");
        });

        if (!nameInput.value.trim()) {
            showMessage("Please enter your name.", true, nameInput);
            return;
        }

        const email = emailInput.value.trim();

        if (!email) {
            showMessage("Please enter your email address.", true, emailInput);
            return;
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            showMessage("Please enter a valid email address.", true, emailInput);
            return;
        }

        if (!artistInput.value) {
            showMessage("Please choose a makeup artist.", true, artistInput);
            return;
        }

        if (!serviceInput.value) {
            showMessage("Please choose a makeup service.", true, serviceInput);
            return;
        }

        const selectedService =
            serviceInput.options[serviceInput.selectedIndex];

        if (selectedService.dataset.artistId !== artistInput.value) {
            showMessage("Please choose a service belonging to the selected artist.", true, serviceInput);
            return;
        }

        if (!dateInput.value) {
            showMessage("Please choose a booking date.", true, dateInput);
            return;
        }

        if (dateInput.value < new Date().toLocaleDateString("en-CA")) {
            showMessage("Please choose today or a future date.", true, dateInput);
            return;
        }

        // Send the validated booking to PHP

        bookingForm.submit();
    });
}