function validateForm() {

    let name = document.forms["biodataForm"]["fullname"].value;
    let phone = document.forms["biodataForm"]["phone"].value;

    if (name.trim() === "") {
        alert("Please enter your full name.");
        return false;
    }

    if (phone !== "" && !/^[0-9]{10}$/.test(phone)) {
        alert("Please enter a valid 10-digit phone number.");
        return false;
    }

    alert("Your biodata is ready to be saved!");
    return true;
}
$(document).ready(function() {

    $("input, textarea, select").focus(function() {
        $(this).css("background-color", "#e9ddff");
    });

    $("input, textarea, select").blur(function() {
        $(this).css("background-color", "#fafaff");
    });

});