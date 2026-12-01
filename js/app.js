// Bridal Beauty - JavaScript

const projectName = "Bridal Beauty";
const projectType = "Online Bridal Makeup Booking System";
let totalBookings = 0;
let availableArtists = 20;

console.log("Welcome to " + projectName);
console.log(projectType);
console.log("Total bookings: " + totalBookings);
console.log("Available artists: " + availableArtists);

document.addEventListener("DOMContentLoaded", function () {
    const welcomeMessage = document.querySelector("#welcome-message");

    if (welcomeMessage) {
        welcomeMessage.textContent =
            "Find the best makeup artist for your wedding!";
    }

    const searchInput = document.querySelector("#artist-search");
    const results = document.querySelector("#artist-results");
    const searchStatus = document.querySelector("#artist-search-status");

    if (searchInput && results && searchStatus) {
        const artistCards = Array.from(results.querySelectorAll(".artist-card"));

        searchInput.addEventListener("input", function () {
            const searchText = searchInput.value.trim().toLowerCase();
            let visibleArtists = 0;

            artistCards.forEach(function (card) {
                const matches = card.textContent.toLowerCase().includes(searchText);
                card.hidden = !matches;

                if (matches) {
                    visibleArtists += 1;
                }
            });

            searchStatus.textContent = visibleArtists === 0
                ? "No makeup artists match your search."
                : "";
        });
    }

    console.log("Bridal Beauty website is ready!");
});