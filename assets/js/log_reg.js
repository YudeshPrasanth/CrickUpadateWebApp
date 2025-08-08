// Tab switching
const loginTabBtn = document.getElementById("loginTabBtn");
const registerTabBtn = document.getElementById("registerTabBtn");
const loginForm = document.getElementById("loginForm");
const registerForm = document.getElementById("registerForm");
const switchToRegisterLink = document.getElementById("switchToRegisterLink");
const switchToLoginLink = document.getElementById("switchToLoginLink");

function showLogin() {
	loginTabBtn.classList.add("active");
	registerTabBtn.classList.remove("active");
	loginForm.classList.remove("hidden");
	registerForm.classList.add("hidden");
}

function showRegister() {
	registerTabBtn.classList.add("active");
	loginTabBtn.classList.remove("active");
	registerForm.classList.remove("hidden");
	loginForm.classList.add("hidden");
}

loginTabBtn.addEventListener("click", showLogin);
registerTabBtn.addEventListener("click", showRegister);
switchToRegisterLink.addEventListener("click", (e) => {
	e.preventDefault();
	showRegister();
});
switchToLoginLink.addEventListener("click", (e) => {
	e.preventDefault();
	showLogin();
});

// Password toggle
function togglePassword(fieldId) {
	const field = document.getElementById(fieldId);
	const icon = field.nextElementSibling.querySelector("i");

	if (field.type === "password") {
		field.type = "text";
		icon.classList.remove("fa-eye");
		icon.classList.add("fa-eye-slash");
	} else {
		field.type = "password";
		icon.classList.remove("fa-eye-slash");
		icon.classList.add("fa-eye");
	}
}

// Password strength checker
function checkPasswordStrength(password) {
	const strengthMeter = document.getElementById("strengthMeter");
	let strength = 0;

	if (password.length >= 8) strength++;
	if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
	if (password.match(/[0-9]/)) strength++;
	if (password.match(/[^a-zA-Z0-9]/)) strength++;

	strengthMeter.setAttribute("data-strength", strength);
}

// Ripple effect for buttons
function createRipple(event) {
	const button = event.currentTarget;
	const circle = document.createElement("span");
	const diameter = Math.max(button.clientWidth, button.clientHeight);
	const radius = diameter / 2;

	circle.style.width = circle.style.height = `${diameter}px`;
	circle.style.left = `${
		event.clientX - button.getBoundingClientRect().left - radius
	}px`;
	circle.style.top = `${
		event.clientY - button.getBoundingClientRect().top - radius
	}px`;
	circle.classList.add("ripple");

	const ripple = button.getElementsByClassName("ripple")[0];
	if (ripple) {
		ripple.remove();
	}

	button.appendChild(circle);
}

// Add ripple effect to buttons
const buttons = document.querySelectorAll(".btn");
buttons.forEach((button) => {
	button.addEventListener("click", createRipple);
});

// Form submission with improved animation
document.getElementById("loginForm").addEventListener("submit", (e) => {
	e.preventDefault();

	const btn = document.getElementById("loginBtn");
	const btnText = btn.querySelector(".btn-text");
	btn.disabled = true;
	btnText.innerHTML =
		'<i class="fas fa-spinner fa-spin"></i> Authenticating...';

	const formData = new FormData(e.target);

	fetch("auth/login", {
		method: "POST",
		body: formData,
	})
		.then((res) => res.json())
		.then((data) => {
			console.log("Login Response:", data);

			if (data.success) {
				btnText.innerHTML = '<i class="fas fa-check"></i> Login Successful!';
				btn.style.background = "linear-gradient(to right, #2ecc71, #27ae60)";
				setTimeout(() => {
					window.location.href = "dashboard";
				}, 1500);
			} else {
				showLoginError(data.message || "Invalid email or password");
				btnText.innerHTML = "Login";
				btn.disabled = false;
			}
		})
		.catch((error) => {
			console.error("Login error:", error);
			showLoginError("Something went wrong. Please try again.");
			btnText.innerHTML = "Login";
			btn.disabled = false;
		});
});

// Function to show error in modal and auto-hide after 10s
function showLoginError(message) {
	const errorDiv = document.getElementById("loginErrorMessage");
	errorDiv.innerText = message;

	const loginErrorModal = new bootstrap.Modal(
		document.getElementById("loginErrorPopup")
	);
	loginErrorModal.show();

	setTimeout(() => {
		loginErrorModal.hide();
	}, 10000);
}

document.addEventListener("DOMContentLoaded", function () {
	// Show correct tab based on PHP flag
	if (typeof ACTIVE_TAB !== "undefined" && ACTIVE_TAB === "register") {
		showRegister();
	} else {
		showLogin();
	}
});

