  
    function myMenuFunction() {
        var i = document.getElementById("navMenu"); 

        if (i.className === "nav-menu") {
            i.className += " responsive";
        } else {
            i.className = "nav-menu";
        }
    }

    var a = document.getElementById("loginBtn");
    var x = document.getElementById("login");

    function login() {
        clearValidationMessage("username");
        clearValidationMessage("password");

        x.style.left = "4px";
        a.classList.add("white-btn");
        x.style.opacity = 1;
    }

    function displayValidationMessage(elementId, message) {
        var errorMessageContainer = document.getElementById(elementId + "-error");
        errorMessageContainer.innerText = message;
    }

    function clearValidationMessage(elementId) {
        var errorMessageContainer = document.getElementById(elementId + "-error");
        errorMessageContainer.innerText = "";
    }

    function validateLoginForm() {
    clearValidationMessage("username");
    clearValidationMessage("password");

    var username = document.getElementById("username").value;
    var password = document.getElementById("password").value;

    // Check if both the entered username and password match the expected values
    if (username.trim() !== "Althaf" || password.trim() !== "123456") {
        displayValidationMessage("password", "Invalid username or password.");
        alert("Invalid username or password!");
        // Move the return statement here if you want to prevent further execution
        // window.location.href = "adminpage.html";
        return false;
    }

    alert("Welcome back ADMIN,Login successful as Admin");
    // Move the return statement here if you want to prevent further execution
    window.location.href = "adminpage.html";
}
