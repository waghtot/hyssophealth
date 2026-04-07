$(document).ready(function () {
  var cf = {
    initiate: function () {
      $("#send").on("click", function () {
        var query = {
          name: $("#name").val(),
          email: $("#email").val(),
          message: $("#message").val(),
        };

        if (cf.formvalidate() == true) {
          cf.sendemail(query);
        }
      });
    },

    formvalidate: function () {
      var isValid = $("#contact").validate({
        rules: {
          email: {
            required: true,
            email: true,
          },
          query: {
            required: true,
          },
        },
      });
      return isValid.form();
    },

    sendemail: function (query) {
      $.ajax({
        type: "post",
        dataType: "json",
        url: "view/email.php",
        data: query,
      }).done(function (res) {
        if (res.code == 200) {
          cf.clearform();
          swal("Success", "Your message has been sent successfully", "success");
        }
      });
    },

    clearform: function () {
      $("#contact")[0].reset();
    },
  };

  var init = function () {
    cf.initiate();
  };
  init();
});
