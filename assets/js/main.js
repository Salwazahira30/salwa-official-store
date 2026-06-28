document.addEventListener("DOMContentLoaded", () => {
	const navToggle = document.querySelector("[data-nav-toggle]");
	const navLinks = document.querySelector("[data-nav-links]");
	const scrollTopButton = document.querySelector("[data-scroll-top]");
	const revealElements = document.querySelectorAll(".reveal");

	if (navToggle && navLinks) {
		navToggle.addEventListener("click", () => {
			navLinks.classList.toggle("open");
			navToggle.setAttribute(
				"aria-expanded",
				navLinks.classList.contains("open") ? "true" : "false",
			);
		});

		navLinks.querySelectorAll("a").forEach((link) => {
			link.addEventListener("click", () => {
				navLinks.classList.remove("open");
				navToggle.setAttribute("aria-expanded", "false");
			});
		});
	}

	if (scrollTopButton) {
		const toggleScrollButton = () => {
			scrollTopButton.classList.toggle("show", window.scrollY > 500);
		};

		window.addEventListener("scroll", toggleScrollButton, { passive: true });
		toggleScrollButton();

		scrollTopButton.addEventListener("click", () => {
			window.scrollTo({ top: 0, behavior: "smooth" });
		});
	}

	if ("IntersectionObserver" in window && revealElements.length > 0) {
		const observer = new IntersectionObserver(
			(entries) => {
				entries.forEach((entry) => {
					if (entry.isIntersecting) {
						entry.target.classList.add("is-visible");
						observer.unobserve(entry.target);
					}
				});
			},
			{ threshold: 0.12 },
		);

		revealElements.forEach((element) => observer.observe(element));
	} else {
		revealElements.forEach((element) => element.classList.add("is-visible"));
	}

	document.querySelectorAll("[data-delete-form]").forEach((form) => {
		form.addEventListener("submit", (event) => {
			event.preventDefault();

			if (typeof Swal === "undefined") {
				form.submit();
				return;
			}

			Swal.fire({
				title: "Hapus produk ini?",
				text: "Data produk akan dihapus permanen dari database.",
				icon: "warning",
				showCancelButton: true,
				confirmButtonColor: "#ef4444",
				cancelButtonColor: "#334155",
				confirmButtonText: "Ya, hapus",
				cancelButtonText: "Batal",
			}).then((result) => {
				if (result.isConfirmed) {
					form.submit();
				}
			});
		});
	});
});
