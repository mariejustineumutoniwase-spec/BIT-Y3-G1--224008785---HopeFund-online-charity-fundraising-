
"use strict";

const contactForm = document.getElementById("contactForm");
const formMessage = document.getElementById("formMessage");
const sendButton = document.getElementById("sendButton");

if (contactForm && formMessage && sendButton) {

    contactForm.addEventListener("submit", async function (event) {

        event.preventDefault();

        formMessage.textContent = "Sending your message...";
        sendButton.disabled = true;

        try {

            // Get the real CSRF token from the form
            const formData = new FormData(contactForm);

            const response = await fetch(contactForm.action, {
                method: "POST",
                body: formData,
                headers: {
                    "Accept": "application/json"
                }
            });

            const result = await response.json();

            formMessage.textContent = result.message ||
                "An unexpected response was received.";

            if (response.ok && result.success) {
                contactForm.reset();
            }

        } catch (error) {

            formMessage.textContent =
                "Something went wrong. Please try again.";

            console.error("Contact form error:", error);

        } finally {

            sendButton.disabled = false;

        }

    });

}
