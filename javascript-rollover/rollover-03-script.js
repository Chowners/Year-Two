// Find the elements we need
const btn = document.getElementById("btn")
const display = document.getElementById("display")

// Change the paragrah when the user hovers over the button
function hoverOver() {
    display.textContent = "You hovered over the button!";
}

// Change the paragraph when the user moves the mouse pointer away
function moveAway() {
    display.textContent = "You moved away from the button!";
}

// Change the paragraph when the user clicks the button
function buttonClick() {
    display.textContent = "You clicked the button!";
}

// Change the paragraph when the user double-clicks the button
function doubleClick() {
    display.textContent = "You double-clicked the button!";
}

// Attach the function to events
btn.addEventListener("mouseover", hoverOver);
btn.addEventListener("mouseout", moveAway);
btn.addEventListener("click", buttonClick);
btn.addEventListener("dblclick", doubleClick);