$(document).ready(function () {

    console.log("Profile JS Loaded ✅");

    const email = localStorage.getItem("email");

    if (!email) {
        alert("Please login first");
        window.location.href = "login.html";
        return;
    }

    const API = "/guvi_internship/php/profile.php"; // ⭐ important


    // ======================
    // LOAD PROFILE
    // ======================
    $.ajax({
        url: API,
        type: "POST",
        dataType: "json",
        data: {
            action: "get",
            email: email
        },
        success: function (res) {

            console.log("GET:", res);

            if (res.success) {
                $("#name").val(res.data.name || "");
                $("#age").val(res.data.age || "");
                $("#phone").val(res.data.phone || "");
                $("#address").val(res.data.address || "");
                $("#bio").val(res.data.bio || "");
            }
        }
    });


    // ======================
    // SAVE PROFILE
    // ======================
    $("#saveBtn").click(function () {

        console.log("Save clicked ✅");

        $.ajax({
            url: API,
            type: "POST",
            dataType: "json",

            data: {
                action: "save",
                email: email,
                name: $("#name").val(),
                age: $("#age").val(),
                phone: $("#phone").val(),
                address: $("#address").val(),
                bio: $("#bio").val()
            },

            success: function (res) {

                console.log("SAVE:", res);

                alert(res.message);

                if (res.success) {
                    window.location.href = "dashboard.html";
                }
            },

            error: function (xhr) {
                console.log(xhr.responseText);
                alert("Server error. Check Mongo/XAMPP");
            }
        });

    });

});
