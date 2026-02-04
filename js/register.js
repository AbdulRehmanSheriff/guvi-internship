$(document).ready(function () {

  $("#registerBtn").click(function () {

    let name = $("#name").val();
    let email = $("#email").val();
    let password = $("#password").val();

    if (name === "" || email === "" || password === "") {
      alert("All fields required");
      return;
    }

    $.ajax({
      url: "../php/register.php",
      type: "POST",
      dataType: "json",
      data: {
        name: name,
        email: email,
        password: password
      },
      success: function (response) {
        alert(response.message);
      },
      error: function () {
        alert("Server error");
      }
    });

  });

});
