
$(document).ready(function () {

    $("#studentForm").submit(function (event) {
        event.preventDefault();

        let form = $(this);
        let submitButton = form.find(".submit-btn");

        let name = $("#name").val().trim();
        let dob = $("#dob").val();
        let email = $("#email").val().trim();
        let mobile = $("#mobile").val().trim();
        let gender = $("#gender").val();
        let course = $("#course").val();
        let qualification = $("#qualification").val().trim();
        let address = $("#address").val().trim();

        if (!name || !dob || !email || !mobile || !gender ||
            !course || !qualification || !address) {
            alert("Please fill all required fields.");
            return;
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            alert("Please enter a valid email address.");
            return;
        }

        if (!/^[0-9]{10}$/.test(mobile)) {
            alert("Mobile number must contain 10 digits.");
            return;
        }

        if (!$("#confirm").is(":checked")) {
            alert("Please confirm your information.");
            return;
        }

        submitButton.prop("disabled", true).text("Submitting...");

        $.ajax({
            url: "submit.php",
            type: "POST",
            data: form.serialize(),

            success: function (response) {
                $("#formSection").hide();
                $("#resultSection").html(response).show();
                window.scrollTo(0, 0);
            },

            error: function () {
                alert("Something went wrong. Please try again.");
            },

            complete: function () {
                submitButton.prop("disabled", false).text("Submit Application");
            }
        });
    });

    $("#mobile").on("input", function () {
        this.value = this.value.replace(/\D/g, "").slice(0, 10);
    });

});

// Edit application
function editApplication() {
    $("#resultSection").hide().empty();
    $("#formSection").show();
    window.scrollTo(0, 0);
}

// Fill another application
function fillAnotherForm() {
    $("#studentForm")[0].reset();
    $("#resultSection").hide().empty();
    $("#formSection").show();
    window.scrollTo(0, 0);
}

// Close page
function closePage() {
    window.close();

    setTimeout(function () {
        alert("Please close this browser tab manually if it does not close automatically.");
    }, 300);
}
