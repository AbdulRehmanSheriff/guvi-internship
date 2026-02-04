$(document).ready(function () {

    $("#loginBtn").click(function (e) {

        e.preventDefault(); // ⭐ STOP PAGE REFRESH

        const email = $("#email").val();
        const password = $("#password").val();

        if (!email || !password) {
            alert("Fill all fields");
            return;
        }

        $.ajax({
            url: "../php/login.php",
            type: "POST",
            dataType: "json",
            data: {
                email: email,
                password: password
            },
            success: function (res) {

                if (res.success) {

                    // store session in localStorage
                    localStorage.setItem("email", email);

                    alert("Login successful ✅");

                    window.location.href = "dashboard.html";
                }
                else {
                    alert(res.message);
                }
            },
            error: function () {
                alert("Server error");
            }
        });

    });

});
