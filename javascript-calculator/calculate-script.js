// Find the elements we need
const number1Box = document.getElementById("number1");
const number2Box = document.getElementById("number2");
const display = document.getElementById("display");
const btnAdd = document.getElementById("btnAdd");
const btnClear = document.getElementById("btnClear");

// Add the two numbers together and display the result
function addNumbers() {
    const number1 = Number(number1Box.value);
    const number2 = Number(number2Box.value);
    const total = number1 + number2;

    display.textContent = `${number1} + ${number2} = ${total}`;
}

// Subtract the first number from the second and display the result
function subtractNumbers() {
    const number1 = Number(number1Box.value);
    const number2 = Number(number2Box.value);
    const total = number1 - number2;

    display.textContent = `${number1} - ${number2} = ${total}`;
}

// Multiply the two numbers together and display the result
function multiplyNumbers() {
    const number1 = Number(number1Box.value);
    const number2 = Number(number2Box.value);
    const total = number1 * number2;

    display.textContent = `${number1} * ${number2} = ${total}`;
}

// Divide the first number from the second and display the result
function divideNumbers() {
    const number1 = Number(number1Box.value);
    const number2 = Number(number2Box.value);
    let total = number1 / number2;
    if(!Number.isFinite(total)){
        total = "Doesn't work!";
    }

    total = total.toFixed(2);
    display.textContent = `${number1} / ${number2} = ${total}`;
}

// Reset both boxes and clear the result
function clearAll() {
    number1Box.value = 0;
    number2Box.value = 0;
    display.textContent = "";
}

// Attach the functions to the buttons
btnAdd.addEventListener("click", addNumbers);
btnSubtract.addEventListener("click", subtractNumbers);
btnMultiply.addEventListener("click", multiplyNumbers);
btnDivide.addEventListener("click", divideNumbers);
btnClear.addEventListener("click", clearAll);