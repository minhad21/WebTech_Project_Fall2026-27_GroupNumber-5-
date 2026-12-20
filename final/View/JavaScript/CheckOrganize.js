
function checkOrganizer()
{
    let organizerID = document.getElementById("organizerID").value;
    let response = document.getElementById("organizerResponse");

    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function()
    {
        if(this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if(this.readyState == 4)
        {
            response.innerHTML = "Error: " + this.responseText;
        }
    }

    xhttp.open("POST", "../../Controller/Organizer_Registration_Controllar.php", true);

    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhttp.send("checkOrganizer=1&organizerID=" + encodeURIComponent(organizerID));
}
