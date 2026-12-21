
function customerLoginUser()
{
    let username = document.getElementById("username").value.trim();
    let password = document.getElementById("password").value;

    let usernameError = document.getElementById("usernameError");
    let passwordError = document.getElementById("passwordError");
    let loginError = document.getElementById("loginError");

    usernameError.innerHTML = "";
    passwordError.innerHTML = "";
    loginError.innerHTML = "";

    let valid = true;

    // Username or Email Validation
    if(username === "")
    {
        usernameError.innerHTML = "Username or Email is required";
        valid = false;
    }

    // Password Validation
    if(password === "")
    {
        passwordError.innerHTML = "Password is required";
        valid = false;
    }

    // Allow PHP to process login
    if(valid)
    {
        return true;
    }

    return false;
}


// Reset Function
function resetForm()
{
    document.getElementById("usernameError").innerHTML = "";
    document.getElementById("passwordError").innerHTML = "";
    document.getElementById("loginError").innerHTML = "";
}
