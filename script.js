const btn = document.getElementById("button");

document.getElementById("form").addEventListener("submit", function (event) {
    event.preventDefault();

    btn.value = "Sending...";

    const serviceID = "default_service";
    const templateID = "template_4und4s";

    emailjs.sendForm(serviceID, templateID, event.target)
        .then(() => {
            btn.value = "Send Email";
            alert("Sent!");
        })
        .catch((err) => {
            btn.value = "Send Email";
            console.log(JSON.stringify(err));
        });
});