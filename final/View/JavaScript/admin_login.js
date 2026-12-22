

function validateLogin()
{
    let Username = document.getElementById("username").value.trim();
    let Password = document.getElementById("password").value;
    let UserError = document.getElementById("LoginUserNameError");
    let PassError = document.getElementById("LoginPasswordError");
    let Result = document.getElementById("LoginResult");

    UserError.textContent = "";
    PassError.textContent = "";
    Result.textContent = "";

    let ok = true;

    if(Username == "")
    {
        UserError.textContent = "Please Enter The Username";
        ok = false;
    }
    else if(!/^[a-zA-Z0-9_]{4,15}$/.test(Username))
    {
        UserError.textContent = "Username Must be 4-15 characters (letters, numbers, underscore)";
        ok = false;
    }

    if(Password == "")
    {
        PassError.textContent = "Please Enter The Password";
        ok = false;
    }
    else if(Password.length < 8)
    {
        PassError.textContent = "Password Must be at least 8 characters";
        ok = false;
    }
    else if(!/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/.test(Password))
    {
        PassError.textContent = "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
        ok = false;
    }

    // true = the form goes to PHP, false = stay here and show the errors
    return ok;
}


function clearLoginErrors()
{
    let ids = ["LoginUserNameError", "LoginPasswordError", "LoginResult"];

    for(let i = 0; i < ids.length; i++)
    {
        document.getElementById(ids[i]).textContent = "";
    }
}
