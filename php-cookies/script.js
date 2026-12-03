const numberGuess = document.getElementById("numberGuess");
const resultBox = document.getElementById("resultBox");
const submitButton = document.getElementById("submitButton");
const form = document.getElementById("form");
const guessBox = document.getElementById("guessBox");

const answer = 78;
let guesses = 0; 

function higherOrLower(event) {
    event.preventDefault();

    let message;

    if (Number(numberGuess.value) > answer) {
        message = "Too high! Try again.";
        guesses += 1;
    } else if (Number(numberGuess.value) < answer) {
        message = "Too low! Try again.";
        guesses += 1;
    } else if (Number(numberGuess.value) === answer) {
        message = "Correct!";
        guesses += 1;
    } else {
        message = "Enter a proper value!";
    }

    resultBox.value = message;
    guessBox.value = "Total guesses: " + guesses;
}

form.addEventListener("submit", higherOrLower);