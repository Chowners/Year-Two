// Get the current day (0 = Sunday ... 6 = Saturday) and hour (0 - 23)
const now = new Date();
const day = now.getDay();
const hour = now.getHours();

const display = document.getElementById("display");
let message;

// || (OR) - true if EITHER condition is true
if (day === 0 || day === 6) {
    message = "Sorry, we are closed at weekends.";
    // && (AND) - true only if BOTH conditions are true
}   else if (hour >= 9 && hour < 17) {
    message = "We are open now!";
}   else {
    message = "Sorry, we aer closed at the moment.";
}

display.textContent = message;