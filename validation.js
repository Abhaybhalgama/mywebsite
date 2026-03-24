$(document).ready(function () {

  function validateInput(input) {
    var field = $(input);

    // Skip hidden fields
    if (!field.is(":visible")) return;

    var value = field.val().trim();
    var errorfield = $("#" + field.attr("name") + "_error");
    var validationType = field.data("validation");
    var minLength = field.data("min") || 0;
    var maxLength = field.data("max") || 9999;

    let errorMessage = "";

    if (validationType && typeof validationType === "string") {

      if (validationType.includes("required") && value === "") {
        errorMessage = "This field is required.";
      }

      if (validationType.includes("min") && value.length < minLength) {
        errorMessage = `Minimum ${minLength} characters required.`;
      }

      if (validationType.includes("max") && value.length > maxLength) {
        errorMessage = `Maximum ${maxLength} characters allowed.`;
      }

      if (validationType.includes("email")) {
        const emailRegex = /^[\w-\.]+@([\w-]+\.)+[\w]{2,4}$/;
        if (!emailRegex.test(value)) {
          errorMessage = "Invalid email.";
        }
      }

      if (validationType.includes("number")) {
        const numberRegex = /^[0-9]+$/;
        if (!numberRegex.test(value)) {
          errorMessage = "Only numbers allowed.";
        }
      }

      if (validationType.includes("select") && value === "") {
        errorMessage = "Please select an option.";
      }
      if (validationType.includes("new_password") && value === "") {
        errorMessage = "Please enter a new password.";
      }


      if (errorMessage) {
        errorfield.text(errorMessage).show();
        field.addClass("is-invalid").removeClass("is-valid");
      } else {
        errorfield.text("").hide();
        field.removeClass("is-invalid").addClass("is-valid");
      }
    }
  }

  // Validate on input/change
  $("input, textarea, select").on("input change", function () {
    validateInput(this);
  });

  // Validate on submit
  $("form").on("submit", function (e) {
    let isValid = true;

    $(this).find("input, textarea, select").each(function () {
      validateInput(this);

      // Only check error if field is visible
      if ($(this).is(":visible")) {
        let errorfield = $("#" + $(this).attr("name") + "_error");
        if (errorfield.text().trim() !== "") {
          isValid = false;
        }
      }
    });

    if (!isValid) {
      e.preventDefault();
    }
  });

});