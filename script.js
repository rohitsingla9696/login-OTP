
let resendTimer;
let currentEmail = "";

// Message Function
function showMessage(text, type = "error") {
    const message = document.getElementById("message");

    message.innerText = text;
    message.className = type;
}

// Send OTP
async function sendOTP() {

    const email = document.getElementById("email").value.trim();
    const sendBtn = document.getElementById("sendBtn");
    const resendBtn = document.getElementById("resendBtn");

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        showMessage("Please enter a valid email address!");
        return;
    }

    sendBtn.disabled = true;
    resendBtn.disabled = true;

    showMessage("Sending OTP to your email...", "success");

    try {

        const response = await fetch("send-otp.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ email })
        });

        const data = await response.json();

        if (!data.success) {
            showMessage(data.message);
            resendBtn.disabled = false;
            return;
        }

        currentEmail = email;

        document.getElementById("email-section").style.display = "none";
        document.getElementById("otp-section").style.display = "block";

        document.getElementById("email-display").innerText = email;

        clearOTPBoxes();

        showMessage(data.message, "success");

        startResendTimer();

        document.querySelector(".otp-digit").focus();

    } catch (error) {

        showMessage("Server connection failed!");

    } finally {

        sendBtn.disabled = false;
    }
}


// OTP Boxes
const otpInputs = document.querySelectorAll(".otp-digit");

otpInputs.forEach((input, index) => {

    input.addEventListener("input", () => {

        input.value = input.value.replace(/\D/g, "").slice(-1);

        if (input.value && index < 5) {
            otpInputs[index + 1].focus();
        }

        if (getOTP().length === 6) {
            showMessage("OTP entered. Click Verify & Login.", "success");
        }

    });

    input.addEventListener("keydown", (event) => {

        if (event.key === "Backspace" && !input.value && index > 0) {
            otpInputs[index - 1].focus();
        }

        if (event.key === "Enter") {
            verifyOTP();
        }

    });

    input.addEventListener("paste", (event) => {

        event.preventDefault();

        const pasted = event.clipboardData
            .getData("text")
            .replace(/\D/g, "")
            .slice(0, 6);

        otpInputs.forEach((box, i) => {
            box.value = pasted[i] || "";
        });

        otpInputs[Math.min(pasted.length, 5)].focus();

    });

});

function getOTP() {
    return Array.from(otpInputs)
        .map(input => input.value)
        .join("");
}

function clearOTPBoxes() {
    otpInputs.forEach(input => input.value = "");
}


// Resend Timer
function startResendTimer() {

    let seconds = 60;

    const btn = document.getElementById("resendBtn");

    clearInterval(resendTimer);

    btn.disabled = true;
    btn.innerText = `Resend OTP (${seconds}s)`;

    resendTimer = setInterval(() => {

        seconds--;

        btn.innerText = `Resend OTP (${seconds}s)`;

        if (seconds <= 0) {

            clearInterval(resendTimer);

            btn.disabled = false;
            btn.innerText = "Resend OTP";

        }

    }, 1000);
}


// Verify OTP
async function verifyOTP() {

    const otp = getOTP();
    const verifyBtn = document.getElementById("verifyBtn");

    if (!currentEmail || !/^\d{6}$/.test(otp)) {
        showMessage("Please enter all 6 OTP digits!");
        return;
    }

    verifyBtn.disabled = true;

    showMessage("Verifying OTP...", "success");

    try {

        const response = await fetch("verify-otp.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                email: currentEmail,
                otp: otp
            })
        });

        const data = await response.json();

        if (data.success) {

            clearInterval(resendTimer);

            showMessage("Login successful! Redirecting...", "success");

            window.location.href = "dashboard.php";

        } else {

            showMessage(data.message);

        }

    } catch (error) {

        showMessage("Verification failed. Please try again!");

    } finally {

        verifyBtn.disabled = false;

    }
}


// Change Email
function changeEmail() {

    clearInterval(resendTimer);

    currentEmail = "";

    document.getElementById("otp-section").style.display = "none";
    document.getElementById("email-section").style.display = "block";

    clearOTPBoxes();

    showMessage("");

    document.getElementById("email").focus();
}
