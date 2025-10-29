function login() {
    var x = document.getElementById("login");
    var y = document.getElementById("register");

    clearValidationMessage("username");
    clearValidationMessage("password");

    x.style.left = "4px";
    y.style.right = "-520px";

    var a = document.getElementById("loginBtn");
    var b = document.getElementById("registerBtn");

    a.classList.add("white-btn");
    b.classList.remove("white-btn");

    x.style.opacity = 1;
    y.style.opacity = 0;
}

function register() {
    var x = document.getElementById("login");
    var y = document.getElementById("register");

    clearValidationMessage("firstname");
    clearValidationMessage("lastname");
    clearValidationMessage("email");
    clearValidationMessage("register-password");
    clearValidationMessage("userType");

    x.style.left = "-510px";
    y.style.right = "5px";

    var a = document.getElementById("loginBtn");
    var b = document.getElementById("registerBtn");

    a.classList.remove("white-btn");
    b.classList.add("white-btn");

    x.style.opacity = 0;
    y.style.opacity = 1;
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
   
    if (username.trim() === "") {
        displayValidationMessage("username", "Please enter your email.");
        return false;
    }

    if (password.trim() === "") {
        displayValidationMessage("password", "Please enter your password.");
        return false;
    }

   
    
    return true;
}

function validateRegisterForm() {
    clearValidationMessage("firstname");
    clearValidationMessage("lastname");
    clearValidationMessage("email");
    clearValidationMessage("register-password");
    clearValidationMessage("userType");

    var firstname = document.getElementById("firstname").value;
    var lastname = document.getElementById("lastname").value;
    var email = document.getElementById("email").value;
    var password = document.getElementById("register-password").value;
    var userType = document.getElementById("userType").value;

    if (firstname.trim() === "") {
        displayValidationMessage("firstname", "Please enter your firstname.");
        return false;
    }

    if (lastname.trim() === "") {
        displayValidationMessage("lastname", "Please enter your lastname.");
        return false;
    }

    function ValidateEmail(uemail) {
        var emailRegex = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;
        return emailRegex.test(uemail);
    }

    if (!ValidateEmail(email)) {
        displayValidationMessage("email", "You have entered an invalid email address!");
        document.getElementById("email").focus();
        return false;
    }

    if (!userType || userType === "default") {
        displayValidationMessage("userType", "Please select your user type.");
        return false;
    }

    if (password.trim() === "") {
        displayValidationMessage("register-password", "Please enter your password.");
        return false;
    }

    // Perform registration logic here...
    alert("Registration successful!");

    return true;
}