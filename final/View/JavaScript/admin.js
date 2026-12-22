

function validateSummaryForm()
{
    let validUsers = validateCount("TotalUsers", "UsersError", "Total Users");
    let validEvents = validateCount("TotalEvents", "EventsError", "Total Events");
    let validBookings = validateCount("TotalBookings", "BookingsError", "Total Bookings");

    document.getElementById("SummaryResult").textContent = "";

    return validUsers && validEvents && validBookings;
}


function validateCount(inputId, errorId, label)
{
    let value = document.getElementById(inputId).value.trim();
    let Error = document.getElementById(errorId);

    if(value === "")
    {
        Error.textContent = "Please Enter " + label;
        return false;
    }
    else if(!/^\d+$/.test(value))
    {
        Error.textContent = label + " Must Be a Whole Number (0 or more)";
        return false;
    }
    else if(Number(value) > 2147483647)
    {
        Error.textContent = label + " Is Too Large";
        return false;
    }
    else
    {
        Error.textContent = "";
        return true;
    }
}


function validateCategoryForm()
{
    let name = document.getElementById("CategoryName").value.trim();
    let Error = document.getElementById("CategoryError");
    let Message = document.getElementById("CategoryMessage");
    let table = document.getElementById("categoryList");
    let regexpression = /^[a-zA-Z][a-zA-Z0-9 &'-]{1,29}$/;

    Message.textContent = "";

    if(name === "")
    {
        Error.textContent = "Category Name Is Required";
        return false;
    }
    else if(!regexpression.test(name))
    {
        Error.textContent = "Category Name Must be 2-30 characters and start with a letter";
        return false;
    }

    let rows = table.getElementsByTagName("tr");
    for(let i = 1; i < rows.length; i++)
    {
        if(rows[i].cells.length > 1 && rows[i].cells[0].textContent.trim().toLowerCase() === name.toLowerCase())
        {
            Error.textContent = "This Category Already Exists";
            return false;
        }
    }

    Error.textContent = "";
    return true;
}
