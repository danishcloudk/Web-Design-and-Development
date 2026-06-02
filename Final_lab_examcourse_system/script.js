function validateForm() {

    let code = document.getElementById("course_code").value;
    let title = document.getElementById("course_title").value;
    let credit = document.getElementById("credit_hour").value;
    let contact = document.getElementById("contact_hour").value;
    let dept = document.getElementById("department").value;

    if (code == "" || title == "" || credit == "" || contact == "" || dept == "") {
        alert("All fields are required!");
        return false;
    }

    if (credit <= 0 || contact <= 0) {
        alert("Credit and Contact hours must be greater than 0");
        return false;
    }

    return true;
}