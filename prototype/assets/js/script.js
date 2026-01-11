/**
 * assets/js/script.js
 * Λειτουργία Δυναμικού Χαιρετισμού
 */

function setGreeting() {
    const date = new Date();
    const hour = date.getHours();
    let message = "";
    let icon = "";

    // Λογική: Αν είναι πριν τις 12 το μεσημέρι -> Καλημέρα
    // Αλλιώς -> Καλησπέρα
    if (hour >= 5 && hour < 12) {
        message = "Καλημέρα";
        icon = '<i class="fa-solid fa-sun" style="color: gold;"></i>';
    } else if (hour >= 12 && hour < 19) {
        message = "Καλησπέρα";
        icon = '<i class="fa-solid fa-cloud-sun" style="color: orange;"></i>';
    } else {
        message = "Καλησπέρα"; // Ή Καληνύχτα
        icon = '<i class="fa-solid fa-moon" style="color: #72cccc;"></i>';
    }

    // Εντοπισμός του στοιχείου στο HTML και αλλαγή κειμένου
    const greetingElement = document.getElementById('dynamic-greeting');
    if (greetingElement) {
        greetingElement.innerHTML = icon + " " + message;
    }
}