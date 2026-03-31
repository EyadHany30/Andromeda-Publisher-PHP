"use strict";

document.addEventListener("DOMContentLoaded", function () {
  initHeaderScrollBehavior();
  initFooterYear();
  initFooterSmoothScroll();
});

const currentPage = window.location.pathname.split("/").pop();
const navLinks = document.querySelectorAll(".nav-list a");

navLinks.forEach((link) => {
  const linkPage = link.getAttribute("href");
  if (linkPage === currentPage) {
    link.classList.add("active");
  } else {
    link.classList.remove("active");
  }

  link.addEventListener("click", function () {
    navLinks.forEach((l) => l.classList.remove("active"));
    this.classList.add("active");
  });
});
const burgerBtn = document.getElementById("burgerBtn");
const mobileOverlay = document.getElementById("mobileOverlay");

// فانكشن القفل عشان نكررها بسهولة
function closeMenu() {
  burgerBtn.classList.remove("active");
  mobileOverlay.classList.remove("open");
}

burgerBtn.addEventListener("click", (e) => {
  e.stopPropagation(); // عشان الضغطة متعتبرش "بره" في نفس اللحظة
  burgerBtn.classList.toggle("active");
  mobileOverlay.classList.toggle("open");
});

// السحر هنا: لو داس على الـ Overlay (الخلفية) تقفل
mobileOverlay.addEventListener("click", (e) => {
  // لو الضغطة حصلت على الـ overlay نفسه مش على اللينكات اللي جواه
  if (e.target === mobileOverlay) {
    closeMenu();
  }
});

// وكمان نقفل لو داس Esc من الكيبورد (زيادة احترافية)
document.addEventListener("keydown", (e) => {
  if (e.key === "Escape") closeMenu();
});

function initHeaderScrollBehavior() {
  const headerTop = document.querySelector(".header-top");
  const mobileOverlay = document.getElementById("mobileOverlay"); // مسكنا المنيو
  if (!headerTop) return;

  let lastScrollY = 0;
  const SCROLL_THRESHOLD = 80;

  window.addEventListener(
    "scroll",
    function () {
      const current = window.scrollY;

      // التعديل المهم: لو المنيو مفتوحة، الهيدر ميهربش أبداً
      const isMenuOpen =
        mobileOverlay && mobileOverlay.classList.contains("open");

      if (!isMenuOpen && current > SCROLL_THRESHOLD && current > lastScrollY) {
        headerTop.classList.add("header-hidden");
      } else {
        headerTop.classList.remove("header-hidden");
      }

      lastScrollY = current;
    },
    { passive: true },
  );
}

function initFooterYear() {
  const currentYearElement = document.getElementById("currentYear");
  if (currentYearElement) {
    currentYearElement.textContent = new Date().getFullYear();
  }
}
function initFooterSmoothScroll() {
  document.querySelectorAll(".footer-links a").forEach((link) => {
    const href = link.getAttribute("href");

    if (href && href.startsWith("#")) {
      link.addEventListener("click", function (e) {
        e.preventDefault();

        const targetId = href.substring(1);
        const targetElement = document.getElementById(targetId);

        if (targetElement) {
          targetElement.scrollIntoView({
            behavior: "smooth",
            block: "start",
          });
        }
      });
    }
  });
}