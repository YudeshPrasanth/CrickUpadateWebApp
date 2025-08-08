const logoutBtn = document.getElementById("logoutBtn");
const confirmLogout = document.getElementById("confirmLogout");
const logoutModal = new bootstrap.Modal(document.getElementById("logoutModal"));

logoutBtn.addEventListener("click", () => logoutModal.show());
confirmLogout.addEventListener("click", () => {
	alert("You have logged out.");
	logoutModal.hide();
});

// Simulate Live Score Update
setInterval(() => {
	const scoreEl = document.getElementById("liveScore");
	const barEl = document.getElementById("progressBar");
	let [runs, wickets] = scoreEl.textContent.split("/");

	runs = parseInt(runs) + Math.floor(Math.random() * 4);
	scoreEl.textContent = `${runs}/${wickets}`;

	let newWidth = Math.min(100, parseInt(barEl.style.width) + 3);
	barEl.style.width = `${newWidth}%`;
}, 8000);
