// Find the elements we need
const colourBox = document.getElementById("colour");
const btnGo = document.getElementById("btnGo");
const display = document.getElementById("display");


// Group the colour into warm and cool using a switch statement
function pickColour() {
    const colour = colourBox.value;
    let message;

    switch (colour) {
        case "red":
        case "orange":
        case "yellow":
            message = "That's a warm colour.";
            break;
        case "blue":
        case "green":
        case "purple":
            message = "That's a cool colour.";
            break;
        default:
            message = "Please choose a colour.";
    }

    display.className = colour;
    display.textContent = message;
}

btnGo.addEventListener("click", pickColour);