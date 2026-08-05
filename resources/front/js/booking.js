/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Other/javascript.js to edit this template
 */

//document.addEventListener("DOMContentLoaded", function () {
//
//    let form = document.getElementById("bookingForm");
//
//    if (!form) {
//        console.error("bookingForm not found in the page.");
//        return;
//    }
//
//    form.addEventListener("submit", function (e) {
//        e.preventDefault();
//
//        let name = document.getElementById("name").value.trim();
//        let email = document.getElementById("email").value.trim();
//        let phone = document.getElementById("phone").value.trim();
//        let service = document.getElementById("service").value;
//        let message = document.getElementById("message").value.trim();
//
//        let modeInput = document.querySelector('input[name="mode"]:checked');
//        let mode = modeInput ? modeInput.value : "";
//
//        let msg = document.getElementById("formMessage");
//        msg.className = "";
//        msg.innerHTML = "";
//
//        if (name === "") {
//            msg.className = "error-message";
//            msg.innerHTML = "Name not filled.";
//            return;
//        }
//        if (email === "") {
//            msg.className = "error-message";
//            msg.innerHTML = "Email not filled.";
//            return;
//        }
//
//        let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
//        if (!emailPattern.test(email)) {
//            msg.className = "error-message";
//            msg.innerHTML = "Please enter a valid email address.";
//            return;
//        }
//
//        if (phone === "") {
//            msg.className = "error-message";
//            msg.innerHTML = "Phone number not filled.";
//            return;
//        }
//        if (service === "") {
//            msg.className = "error-message";
//            msg.innerHTML = "Please select a service.";
//            return;
//        }
//        if (message === "") {
//            msg.className = "error-message";
//            msg.innerHTML = "Message not filled.";
//            return;
//        }
//
//        // All fields valid
//        msg.className = "success-message";
//        msg.innerHTML = "✓ Your form has been successfully submitted.";
//
//        // Uncomment below when you have a PHP endpoint ready to receive the data
//        /*
//        let submitBtn = document.getElementById("submitBtn");
//        if (submitBtn) submitBtn.disabled = true;
//
//        let formData = new FormData();
//        formData.append("name", name);
//        formData.append("email", email);
//        formData.append("phone", phone);
//        formData.append("service", service);
//        formData.append("message", message);
//        formData.append("mode", mode);
//
//        fetch("resources/front/php/save_booking.php", {
//            method: "POST",
//            body: formData
//        })
//        .then(response => response.text())
//        .then(data => {
//            msg.className = "success-message";
//            msg.innerHTML = "✓ Your form has been successfully submitted.";
//            form.reset();
//        })
//        .catch(error => {
//            msg.className = "error-message";
//            msg.innerHTML = "Something went wrong. Please try again.";
//            console.error("Error:", error);
//        })
//        .finally(() => {
//            if (submitBtn) submitBtn.disabled = false;
//        });
//        */
//    });
//
//});