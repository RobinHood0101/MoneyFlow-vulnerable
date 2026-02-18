"use strict";

const passwordField = document.querySelector("#passwordInput");
const passwordValidationField = document.querySelector("#password-validation-field");
const submitBtn = document.querySelector("input[type='submit']");
const error = document.getElementById("error");

submitBtn.addEventListener("click", (event) => {
    if (passwordField.value !== passwordValidationField.value) {
        event.preventDefault();
        error.style.color = "red";
        error.innerText = "Passwords don't match";
    }
});

if (error.innerText === "Registration successful. You can now login.") {
    error.style.color = "green";
}
