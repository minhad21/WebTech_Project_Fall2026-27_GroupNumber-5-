

function validateRegistration()
{
    let validName = validateFullName();
    let validEmailResult = validateEmail();
    let validPhoneResult = validatePhone();
    let validUser = validateRegUserName();
    let validPass = validateRegPassword();
    let validConfirm = validateConfirmPassword();

    document.getElementById("RegisterResult").textContent = "";

    // true = the form goes to PHP, false = stay here and show the errors
    return validName && validEmailResult && validPhoneResult && validUser && validPass && validConfirm;
}


function validateFullName()
{
    let Name = document.getElementById("Name").value.trim();
    let Error = document.getElementById("NameError");
    let regexpression = /^[a-zA-Z][a-zA-Z .]{2,49}$/;

    if(Name == "")
    {
        Error.textContent = "Enter The Full Name";
        return false;
    }
    else if(!regexpression.test(Name))
    {
        Error.textContent = "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
        return false;
    }
    else
    {
        Error.textContent = "";
        return true;
    }
}


function validateEmail()
{
    let Email = document.getElementById("Email").value.trim();
    let Error = document.getElementById("EmailError");
    let regexpression = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if(Email === "")
    {
        Error.textContent = "Please Enter The Email";
        return false;
    }
    else if(!regexpression.test(Email))
    {
        Error.textContent = "Enter a Valid Email Address";
        return false;
    }
    else
    {
        Error.textContent = "";
        return true;
    }
}


function validatePhone()
{
    let Phone = document.getElementById("Phone").value.trim();
    let Error = document.getElementById("PhoneError");
    let regexpression = /^(?:\+88|88)?01[3-9]\d{8}$/;

    if(Phone === "")
    {
        Error.textContent = "Please Enter The Phone Number";
        return false;
    }
    else if(!regexpression.test(Phone))
    {
        Error.textContent = "Enter a valid Bangladeshi number (e.g. 01712345678 or +8801712345678)";
        return false;
    }
    else
    {
        Error.textContent = "";
        return true;
    }
}


function validateRegUserName()
{
    let Username = document.getElementById("Username").value.trim();
    let Error = document.getElementById("UserNameError");
    let regexpression = /^[a-zA-Z0-9_]{4,15}$/;

    if(Username == "")
    {
        Error.textContent = "Please Enter The Username";
        return false;
    }
    else if(!regexpression.test(Username))
    {
        Error.textContent = "Username Must be 4-15 characters (letters, numbers, underscore)";
        return false;
    }
    else
    {
        // "already taken" is checked by PHP in the database
        Error.textContent = "";
        return true;
    }
}


function validateRegPassword()
{
    let Password = document.getElementById("Password").value;
    let Error = document.getElementById("PasswordError");
    let regexpression = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;

    if(Password == "")
    {
        Error.textContent = "Please Enter The Password";
        return false;
    }
    else if(Password.length < 8)
    {
        Error.textContent = "Password Must be at least 8 characters";
        return false;
    }
    else if(!regexpression.test(Password))
    {
        Error.textContent = "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
        return false;
    }
    else
    {
        Error.textContent = "";
        return true;
    }
}


function validateConfirmPassword()
{
    let Password = document.getElementById("Password").value;
    let Confirm = document.getElementById("ConfirmPassword").value;
    let Error = document.getElementById("ConfirmPasswordError");

    if(Confirm == "")
    {
        Error.textContent = "Please Confirm The Password";
        return false;
    }
    else if(Password != Confirm)
    {
        Error.textContent = "Password And Confirm Password Do Not Match";
        return false;
    }
    else
    {
        Error.textContent = "";
        return true;
    }
}


function clearRegisterErrors()
{
    let ids = ["NameError", "EmailError", "PhoneError", "UserNameError",
               "PasswordError", "ConfirmPasswordError", "RegisterResult"];

    for(let i = 0; i < ids.length; i++)
    {
        document.getElementById(ids[i]).textContent = "";
    }
}
