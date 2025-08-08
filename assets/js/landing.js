document.addEventListener("DOMContentLoaded", function () {
	// 🎈 Floating Cricket Balls
	const heroSection = document.querySelector(".hero-section");
	if (heroSection) {
		const ballImages = [
			"./asset/image/ball.png",
			"./asset/image/white.png",
			"./asset/image/ball.png",
		];

		for (let i = 0; i < 3; i++) {
			const ball = document.createElement("div");
			ball.className = "floating-cricket-ball";
			ball.style.backgroundImage = `url('${ballImages[i]}')`;
			heroSection.appendChild(ball);
		}

		heroSection.addEventListener("mousemove", function (e) {
			const balls = document.querySelectorAll(".floating-cricket-ball");
			const x = e.clientX / window.innerWidth;
			const y = e.clientY / window.innerHeight;

			balls.forEach((ball, index) => {
				const delay = index * 0.1;
				ball.style.transform = `translate(${x * 20 - 10}px, ${
					y * 20 - 10
				}px) rotate(${x * 20}deg)`;
				ball.style.transition = `transform ${0.5 + delay}s ease-out`;
			});
		});
	}

	// 🧭 Sidebar Toggle
	const sidebar = document.querySelector(".sidebar");
	const backdrop = document.querySelector(".sidebar-backdrop");
	const toggleBtn = document.querySelector(".navbar-toggler");
	const body = document.body;

	if (toggleBtn && sidebar && backdrop) {
		toggleBtn.addEventListener("click", () => {
			sidebar.classList.toggle("show");
			backdrop.classList.toggle("show");
			body.classList.toggle("sidebar-open");
		});

		backdrop.addEventListener("click", () => {
			sidebar.classList.remove("show");
			backdrop.classList.remove("show");
			body.classList.remove("sidebar-open");
		});

		document.querySelectorAll(".sidebar-nav .nav-link").forEach((link) => {
			link.addEventListener("click", function () {
				if (window.innerWidth < 992) {
					sidebar.classList.remove("show");
					backdrop.classList.remove("show");
					body.classList.remove("sidebar-open");
				}
			});
		});
	}

	// 🖱️ Custom Cursor
	document.body.style.cursor = "url('./asset/image/white.png') 16 16, auto";
});

$(document).ready(function () {
	// 🟠 General carousel (skip team)
	$(".owl-carousel")
		.not(".team-carousel")
		.owlCarousel({
			loop: true,
			margin: 20,
			nav: true,
			dots: false,
			navText: [
				'<span class="owl-prevs">&#10094;</span>',
				'<span class="owl-nexts">&#10095;</span>',
			],
			responsive: {
				0: { items: 1 },
				768: { items: 2 },
				1024: { items: 3 },
			},
		});

	$(".team-carousel").owlCarousel({
		loop: true,
		margin: 40,
		nav: false, // 👈 This disables the prev/next arrows
		dots: true, // Still keeps the dot indicators
		autoplay: true,
		autoplayTimeout: 3500,
		autoplayHoverPause: true,
		smartSpeed: 800,
		responsive: {
			0: { items: 1 },
			576: { items: 2 },
			768: { items: 3 },
			992: { items: 4 },
		},
	});
});

// ------------------------ live score page

document.addEventListener("DOMContentLoaded", function () {
	const matchCard = document.getElementById("mainMatchCard");
	const viewMoreBtn = document.getElementById("viewMoreBtn");
	const viewLessBtn = document.getElementById("viewLessBtn");
	const expandedContent = document.getElementById("expandedContent");

	// Click handler for View More button
	viewMoreBtn.addEventListener("click", function (e) {
		e.stopPropagation();
		expandedContent.style.display = "block";
		viewMoreBtn.style.display = "none";
		viewLessBtn.style.display = "inline-block";
		matchCard.scrollIntoView({
			behavior: "smooth",
			block: "nearest",
		});
	});

	// Click handler for View Less button
	viewLessBtn.addEventListener("click", function (e) {
		e.stopPropagation();
		expandedContent.style.display = "none";
		viewMoreBtn.style.display = "inline-block";
		viewLessBtn.style.display = "none";
	});

	// Initialize Bootstrap tabs
	const tabElms = document.querySelectorAll(
		'#matchDetailTabs button[data-bs-toggle="tab"]'
	);
	tabElms.forEach((tabEl) => {
		tabEl.addEventListener("click", function (e) {
			e.stopPropagation();
		});
	});
});

// ------------------------ upcoming page

// Initialize Bootstrap modal
var matchDetailsModal = new bootstrap.Modal(
	document.getElementById("matchDetailsModal")
);

// Countdown timer functionality
function updateCountdown() {
	const matchDate = new Date("August 12, 2025 14:00:00").getTime();
	const now = new Date().getTime();
	const distance = matchDate - now;

	const days = Math.floor(distance / (1000 * 60 * 60 * 24));
	const hours = Math.floor(
		(distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)
	);
	const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));

	document.getElementById(
		"matchCountdown"
	).innerHTML = `${days} Days ${hours} Hrs ${minutes} Min`;

	if (distance < 0) {
		clearInterval(countdownTimer);
		document.getElementById("matchCountdown").innerHTML = "MATCH STARTED";
		document.getElementById("status").innerHTML = "Live Now";
		document.getElementById("status").className = "status text-success fw-bold";
	}
}

// Update countdown every minute
updateCountdown();
const countdownTimer = setInterval(updateCountdown, 60000);

let votes = {
	A: 0,
	B: 0,
};

document.getElementById("voteForm").addEventListener("submit", function (e) {
	e.preventDefault();
	const selected = document.querySelector('input[name="team"]:checked');
	if (!selected) return;

	const team = selected.value;
	votes[team] += 1;

	const total = votes.A + votes.B;
	const percentA = Math.round((votes.A / total) * 100);
	const percentB = 100 - percentA;

	document.getElementById("votesA").innerText = percentA;
	document.getElementById("votesB").innerText = percentB;
	document.getElementById("progressA").style.width = percentA + "%";
	document.getElementById("progressB").style.width = percentB + "%";
});

// ---------------- tournment page

    function shareImage(imageUrl) {
        if (navigator.share) {
            navigator.share({
                title: 'Tournament Poster',
                text: 'Check out this exciting tournament!',
                url: imageUrl
            }).catch((error) => console.log('Error sharing', error));
        } else {
            // Fallback for desktop
            const shareUrl = `${window.location.origin}${imageUrl}`;
            prompt("Copy this link to share:", shareUrl);
        }
    }

    function showFullImage(imageSrc) {
        document.getElementById('fullSizeImage-tournment').src = imageSrc;
    }


	