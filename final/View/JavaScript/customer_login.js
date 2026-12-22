
// =====================================
// CUSTOMER LOGIN VALIDATION
// =====================================

function customerLoginUser()
{
    let username = document.getElementById("username").value.trim();

    let password = document.getElementById("password").value;

    let usernameError = document.getElementById("usernameError");

    let passwordError = document.getElementById("passwordError");

    let loginError = document.getElementById("loginError");


    // Clear previous errors

    usernameError.innerHTML = "";

    passwordError.innerHTML = "";

    loginError.innerHTML = "";


    let valid = true;


    // =====================================
    // USERNAME OR EMAIL VALIDATION
    // =====================================

    if (username === "")
    {
        usernameError.innerHTML = "Username or Email is required";

        valid = false;
    }
    else
    {
        let usernamePattern = /^[a-zA-Z0-9_]{4,20}$/;

        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (
            !usernamePattern.test(username) &&
            !emailPattern.test(username)
        )
        {
            usernameError.innerHTML = "Enter a valid Username or Email";

            valid = false;
        }
    }


    // =====================================
    // PASSWORD VALIDATION
    // =====================================

    if (password === "")
    {
        passwordError.innerHTML = "Password is required";

        valid = false;
    }


    // =====================================
    // FORM SUBMISSION
    // =====================================

    if (valid)
    {
        // Allow PHP Controller to process login

        return true;
    }

    return false;
}



// =====================================
// RESET FUNCTION
// =====================================

function resetForm()
{
    document.getElementById("usernameError").innerHTML = "";

    document.getElementById("passwordError").innerHTML = "";

    document.getElementById("loginError").innerHTML = "";
}

