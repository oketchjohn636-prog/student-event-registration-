document.getElementById("registrationForm").addEventListener("submit", function (event) {
  const form = event.target;
  const message = document.getElementById("message");

  if (!form.checkValidity()) {
    event.preventDefault();
    message.textContent = "Please complete all required fields before submitting.";
    message.style.color = "red";
    form.reportValidity();
    return;
  }

  const phone = document.getElementById("phone").value.trim();
  if (!/^07\d{8}$/.test(phone)) {
    event.preventDefault();
    message.textContent = "Please enter a valid Kenyan phone number, e.g. 0712345678.";
    message.style.color = "red";
    return;
  }

  message.textContent = "Form validated. Submitting...";
  message.style.color = "green";
});
