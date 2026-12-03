/*
    Validate the registration form.
    Checks that the first name and surname boxes are not empty.
*/

// Find the elements we need
const form = document.getElementById("regForm");
const fname = document.getElementById("fname");
const sname = document.getElementById("sname");
const errors = document.getElementById("errors")

// Check the form when the user tries to submit it
function validateForm(event) {
    let message = "";

    fname.classList.remove("error");
    sname.classList.remove("error");


    // Check the first name
    if(fname.value.trim() === "") {
        message = message + "Please enter your first name. \n";
        fname.classList.add("error");
    }

    // Check the surname
    if (sname.value.trim() === "") {
        message = message + "Please enter your surname. \n";
        sname.classList.add("error");
    }

    if (message !== "") {
        event.preventDefault();
    }
    errors.textContent = message;
}

// Run validateForm whenever the form is submitted
form.addEventListener("submit", validateForm);