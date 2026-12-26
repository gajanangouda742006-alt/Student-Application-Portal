
$(document).ready(function () {

    $("#studentForm").submit(function (event) {

        let name = $("#name").val().trim();
        let dob = $("#dob").val();
        let email = $("#email").val().trim();
        let mobile = $("#mobile").val().trim();
        let gender = $("#gender").val();
        let course = $("#course").val();
        let qualification = $("#qualification").val().trim();
        let address = $("#address").val().trim();

        // Check empty fields
        if (name === "" || dob === "" || email === "" ||
            mobile === "" || gender === "" || course === "" ||
            qualification === "" || address === "") {

            alert("Please fill all required fields.");
            event.preventDefault();
            return;
        }

        // Validate email
        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!emailPattern.test(email)) {
            alert("Please enter a valid email address.");
            event.preventDefault();
            return;
        }

        // Validate mobile number
        if (!/^[0-9]{10}$/.test(mobile)) {
            alert("Mobile number must contain 10 digits.");
            event.preventDefault();
            return;
        }

        // Check confirmation
        if (!$("#confirm").is(":checked")) {
            alert("Please confirm your information.");
            event.preventDefault();
            return;
        }

        alert("Application submitted successfully!");

    });

    // Allow only numbers in mobile field
    $("#mobile").on("input", function () {
        this.value = this.value.replace(/\D/g, "").slice(0, 10);
    });

});
