
// =====================================
// CUSTOMER REGISTRATION
// =====================================

function collect_data()
{
    let validName = validateName();
    let validAge = validAgeFunc();
    let validEmail = validateEmail();
    let validGender = validateGender();
    let validDOB = validateDOB();
    let validPhone = validatePhone();
    let validAddress = validateAddress();
    let validCountry = validateCountry();
    let validUsername = validateUsername();
    let validPassword = validatePassword();
    let validConfirmPassword = validateConfirmPassword();

    return (
        validName &&
        validAge &&
        validEmail &&
        validGender &&
        validDOB &&
        validPhone &&
        validAddress &&
        validCountry &&
        validUsername &&
        validPassword &&
        validConfirmPassword
    );
}


// =====================================
// NAME VALIDATION
// =====================================

function validateName()
{
    let name = document.getElementById("Name").value.trim();
    let error = document.getElementById("NameError");

    if (name === "") {
        error.innerHTML = "Name is required";
        return false;
    }

    if (!/^[a-zA-Z][a-zA-Z .]{2,49}$/.test(name)) {
        error.innerHTML = "Enter a valid name (3-50 characters)";
        return false;
    }

    error.innerHTML = "";
    return true;
}


// =====================================
// AGE VALIDATION
// =====================================

function validAgeFunc()
{
    let value = document.getElementById("Age").value;
    let age = Number(value);
    let error = document.getElementById("AgeError");

    if (value === "") {
        error.innerHTML = "Age is required";
        return false;
    }

    if (!Number.isInteger(age) || age < 18 || age > 100) {
        error.innerHTML = "Enter age between 18 and 100";
        return false;
    }

    error.innerHTML = "";
    return true;
}


// =====================================
// EMAIL VALIDATION
// =====================================

function validateEmail()
{
    let email = document.getElementById("Email").value.trim();
    let error = document.getElementById("EmailError");

    if (email === "") {
        error.innerHTML = "Email is required";
        return false;
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        error.innerHTML = "Enter a valid email address";
        return false;
    }

    error.innerHTML = "";
    return true;
}


// =====================================
// GENDER VALIDATION
// =====================================

function validateGender()
{
    let male = document.getElementById("Male");
    let female = document.getElementById("Female");
    let error = document.getElementById("GenderError");

    if (!male.checked && !female.checked) {
        error.innerHTML = "Please select your gender";
        return false;
    }

    error.innerHTML = "";
    return true;
}


// =====================================
// DATE OF BIRTH VALIDATION
// =====================================

function validateDOB()
{
    let dob = document.getElementById("DOB").value;
    let error = document.getElementById("DOBError");

    if (dob === "") {
        error.innerHTML = "Date of birth is required";
        return false;
    }

    let selectedDate = new Date(dob + "T00:00:00");

    if (
        isNaN(selectedDate.getTime()) ||
        selectedDate >= new Date(new Date().toDateString())
    ) {
        error.innerHTML = "Enter a valid date of birth";
        return false;
    }

    error.innerHTML = "";
    return true;
}


// =====================================
// PHONE VALIDATION
// =====================================

function validatePhone()
{
    let phone = document.getElementById("Phone").value.trim();
    let error = document.getElementById("PhoneError");

    if (phone === "") {
        error.innerHTML = "Phone number is required";
        return false;
    }

    if (!/^(?:\+88|88)?01[3-9]\d{8}$/.test(phone)) {
        error.innerHTML = "Enter a valid Bangladeshi phone number";
        return false;
    }

    error.innerHTML = "";
    return true;
}


// =====================================
// ADDRESS VALIDATION
// =====================================

function validateAddress()
{
    let address = document.getElementById("Address").value.trim();
    let error = document.getElementById("AddressError");

    if (address === "") {
        error.innerHTML = "Address is required";
        return false;
    }

    if (address.length > 255) {
        error.innerHTML = "Address is too long";
        return false;
    }

    error.innerHTML = "";
    return true;
}


// =====================================
// COUNTRY VALIDATION
// =====================================

function validateCountry()
{
    let country = document.getElementById("Country").value;
    let error = document.getElementById("CountryError");

    let validCountries = [
        "Bangladesh",
        "USA",
        "UK",
        "Australia",
        "Japan"
    ];

    if (!validCountries.includes(country)) {
        error.innerHTML = "Please select a valid country";
        return false;
    }

    error.innerHTML = "";
    return true;
}


// =====================================
// USERNAME VALIDATION
// =====================================

function validateUsername()
{
    let username = document.getElementById("username").value.trim();
    let error = document.getElementById("UsernameError");

    if (username === "") {
        error.innerHTML = "Username is required";
        return false;
    }

    if (!/^[a-zA-Z0-9_]{4,20}$/.test(username)) {
        error.innerHTML = "Username must be 4-20 characters";
        return false;
    }

    error.innerHTML = "";
    return true;
}


// =====================================
// PASSWORD VALIDATION
// =====================================

function validatePassword()
{
    let password = document.getElementById("password").value;
    let error = document.getElementById("PasswordError");

    if (password === "") {
        error.innerHTML = "Password is required";
        return false;
    }

    if (password.length < 8) {
        error.innerHTML = "Password must be at least 8 characters";
        return false;
    }

    if (!/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/.test(password)) {
        error.innerHTML = "Password needs uppercase, lowercase, number and special character";
        return false;
    }

    error.innerHTML = "";
    return true;
}


// =====================================
// CONFIRM PASSWORD VALIDATION
// =====================================

function validateConfirmPassword()
{
    let password = document.getElementById("password").value;

    let confirmPassword = document.getElementById("confirmPassword").value;

    let error = document.getElementById("ConfirmPasswordError");

    if (confirmPassword === "") {
        error.innerHTML = "Please confirm your password";
        return false;
    }

    if (password !== confirmPassword) {
        error.innerHTML = "Passwords do not match";
        return false;
    }

    error.innerHTML = "";
    return true;
}


// =====================================
// RESET FORM
// =====================================

function resetForm()
{
    let errors = [
        "NameError",
        "AgeError",
        "EmailError",
        "GenderError",
        "DOBError",
        "PhoneError",
        "AddressError",
        "CountryError",
        "UsernameError",
        "PasswordError",
        "ConfirmPasswordError"
    ];

    errors.forEach(function(id) {

        let element = document.getElementById(id);

        if (element) {
            element.innerHTML = "";
        }

    });
}
