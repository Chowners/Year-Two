// Find the elements we need
const colourBox = document.getElementById("colour");
const btnGo = document.getElementById("btnGo");
const display = document.getElementById("display");

// Change the colour and message depending on the choice
colour.addEventListener("change", function pickColour() {
    const colour = colourBox.value;

    if(colour === "red") {
        display.className = "red";
        display.textContent = "Red - the colour of danger!";
    } else if (colour === "blue") {
        display.className = "blue";
        display.textContent = "Blue - the colour of calm.";
    } else if (colour === "green") {
        display.className = "green";
        display.textContent = "Green - the colour of nature.";
    } else if (colour === "yellow") {
        display.className = "yellow";
        display.textContent = "Yellow - the colour of sunlight."
    } else if (colour === "cyan") {
        display.className = "cyan";
        display.textContent = "Cyan - the colour of the sea.";
    } else if (colour === "magenta") {
        display.className = "magenta";
        display.textContent = "Magenta - the colour of something.";
    } else {
        display.className = "";
        display.textContent = "Please choose a colour.";
    }
})

btnGo.addEventListener("click", pickColour);