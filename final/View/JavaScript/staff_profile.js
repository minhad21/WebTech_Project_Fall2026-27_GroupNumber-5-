// Ask for confirmation before deleting the account
document.addEventListener("DOMContentLoaded", function ()
{
    let deleteForm = document.getElementById("deleteForm");

    if (deleteForm)
    {
        deleteForm.addEventListener("submit", function (event)
        {
            let sure = confirm("Are you sure you want to permanently delete your account?");

            if (!sure)
            {
                event.preventDefault();
            }
        });
    }
});
