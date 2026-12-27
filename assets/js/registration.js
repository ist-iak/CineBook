function checkField(field, value, boxId) {
    var box = document.getElementById(boxId);

    if (value.trim() === "") {
        box.innerHTML = "";
        return;
    }

    var xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            box.innerHTML = this.responseText;
        }
    };

    xhttp.open("GET", "../controller/checkController.php?" + field + "=" + encodeURIComponent(value), true);
    xhttp.send();
}