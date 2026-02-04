$(document).ready(function(){

    $("#logoutBtn").click(function(){

        const email = localStorage.getItem("email");

        $.post("../php/logout.php", {
            email: email
        }, function(){

            localStorage.clear();

            window.location.href = "login.html";
        });

    });

});


