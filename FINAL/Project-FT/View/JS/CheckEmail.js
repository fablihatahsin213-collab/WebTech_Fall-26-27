function CheckEmail() {
    let email = document.getElementById("email").value;
    let response = document.getElementById("emailErr");
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            response.innerHTML = this.responseText;
        } else if (this.readyState == 4) {
            response.innerHTML = "Error" + this.responseText;
        }
    };
    xhttp.open("POST", "../../Controller/AdminRegController.php", false);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkEmail=1&email=" + encodeURIComponent(email));
}
