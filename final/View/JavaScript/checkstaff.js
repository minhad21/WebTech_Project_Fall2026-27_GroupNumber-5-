function checkStaff()
{
    let username = document.getElementById("username").value;
    let response = document.getElementById("userresponse");
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(){
        if(this.readyState == 4  && this.status ==200)
        {
            response.innerHTML=this.responseText;
        }
        else if (this.readyState==4)
        {
            response.innerHTML ="Error"+this.responseText;
        }
    }
    xhttp.open("POST", "../../Controller/Staff_Registration_Controller.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkUser=1&username=" +encodeURIComponent(username));


}

document.addEventListener("DOMContentLoaded", function ()
{
    let dashboard = document.getElementById("dashboard");
    if (!dashboard)
    {
        return;
    }

    dashboard.addEventListener("submit", function (event)
    {
        event.preventDefault();

        // Collect the form fields and the button that was clicked
        let data = new FormData(event.target);
        let button = event.submitter || event.target.querySelector("button[type=submit]");
        data.append(button.name, button.value);

        let xhttp = new XMLHttpRequest();

        xhttp.onreadystatechange = function ()
        {
            if (this.readyState != 4)
            {
                return;
            }

            if (this.status != 200)
            {
                alert("Something went wrong. Please try again.");
                return;
            }

            let page = new DOMParser().parseFromString(this.responseText, "text/html");
            let updated = page.getElementById("dashboard");

            if (updated)
            {
                dashboard.innerHTML = updated.innerHTML;
            }
            else
            {
                // Session ended, so go to the login page
                window.location.href = "StaffLogin.php";
            }
        };

        xhttp.open("POST", "StaffDashboard.php", true);
        xhttp.send(data);
    });
});