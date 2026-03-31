"use strict";

/* =========================================================
   تشغيل الكود بعد تحميل الصفحة
========================================================= */
document.addEventListener("DOMContentLoaded", function () {
  initJournalsCarousel();
  initNewsSlider();
  initStatsCounter();
  initFooterYear();
  initFooterSmoothScroll();
  initHeaderScrollBehavior();
  initOrgCards();
});

/* =========================================================
   كاروسيل المجلات
========================================================= */
function initJournalsCarousel() {
  const journalsCarousel = document.querySelector(".journals-carousel");
  if (!journalsCarousel) return;

  const list = journalsCarousel.querySelector(".journals-carousel__list");
  const items = journalsCarousel.querySelectorAll(".journals-carousel__item");
  const prevBtn = journalsCarousel.querySelector(
    ".journals-carousel__nav--prev",
  );
  const nextBtn = journalsCarousel.querySelector(
    ".journals-carousel__nav--next",
  );
  const progressBar = journalsCarousel.querySelector(
    ".journals-carousel__scroll-progress",
  );

  if (!list || !items.length) return;

  let isDragging = false;
  let startPos = 0;
  let currentTranslate = 0;
  let prevTranslate = 0;
  let animationID = null;

  const container =
    journalsCarousel.querySelector(".journals-carousel__collection") ||
    list.parentElement;

  function getItemWidth() {
    return items[0].offsetWidth;
  }

  function getSizes() {
    const listWidth = list.scrollWidth;
    const containerWidth = container
      ? container.clientWidth
      : list.parentElement.clientWidth;
    const maxScroll = Math.max(0, listWidth - containerWidth);

    return { listWidth, containerWidth, maxScroll };
  }

  function applyTranslate() {
    list.style.transform = `translateX(${currentTranslate}px)`;
  }

  function updateProgress() {
    const { maxScroll } = getSizes();

    if (progressBar && maxScroll > 0) {
      const progress = ((currentTranslate * -1) / maxScroll) * 100;
      progressBar.style.width = `${Math.min(100, Math.max(0, progress))}%`;
    }
  }

  function updateArrowVisibility() {
    const { maxScroll } = getSizes();

    if (prevBtn) {
      if (currentTranslate >= -10) {
        prevBtn.style.opacity = "0.5";
        prevBtn.style.pointerEvents = "none";
        prevBtn.setAttribute("disabled", "true");
      } else {
        prevBtn.style.opacity = "0.9";
        prevBtn.style.pointerEvents = "auto";
        prevBtn.removeAttribute("disabled");
      }
    }

    if (nextBtn) {
      if (currentTranslate <= -(maxScroll - 10)) {
        nextBtn.style.opacity = "0.5";
        nextBtn.style.pointerEvents = "none";
        nextBtn.setAttribute("disabled", "true");
      } else {
        nextBtn.style.opacity = "0.9";
        nextBtn.style.pointerEvents = "auto";
        nextBtn.removeAttribute("disabled");
      }
    }
  }

  function easeInOutQuad(t, b, c, d) {
    t /= d / 2;
    if (t < 1) return (c / 2) * t * t + b;
    t--;
    return (-c / 2) * (t * (t - 2) - 1) + b;
  }

  function smoothScroll(target) {
    const { maxScroll } = getSizes();

    if (animationID) {
      cancelAnimationFrame(animationID);
    }

    const start = currentTranslate;
    const change = target - start;
    const duration = 300;
    const increment = 16;
    let currentTime = 0;

    function animateScroll() {
      currentTime += increment;

      const value = easeInOutQuad(currentTime, start, change, duration);
      currentTranslate = Math.min(0, Math.max(-maxScroll, value));
      applyTranslate();

      if (currentTime < duration) {
        animationID = requestAnimationFrame(animateScroll);
      } else {
        currentTranslate = Math.min(0, Math.max(-maxScroll, target));
        applyTranslate();
        updateProgress();
        updateArrowVisibility();
      }
    }

    animateScroll();
  }

  function snapToClosestItem() {
    const { maxScroll } = getSizes();
    const itemWidth = getItemWidth();
    const itemsToScroll = Math.round(currentTranslate / -itemWidth);
    const target = Math.max(
      -maxScroll,
      Math.min(0, -itemsToScroll * itemWidth),
    );

    smoothScroll(target);
    updateArrowVisibility();
  }

  function scrollLeft() {
    const itemWidth = getItemWidth();
    if (currentTranslate >= 0) return;

    const scrollAmount = Math.min(itemWidth * 2, 600);
    const target = Math.min(0, currentTranslate + scrollAmount);
    smoothScroll(target);
  }

  function scrollRight() {
    const { maxScroll } = getSizes();
    const itemWidth = getItemWidth();

    if (currentTranslate <= -maxScroll) return;

    const scrollAmount = Math.min(itemWidth * 2, 600);
    const target = Math.max(-maxScroll, currentTranslate - scrollAmount);
    smoothScroll(target);
  }

  if (prevBtn) {
    prevBtn.addEventListener("click", scrollLeft);
  }

  if (nextBtn) {
    nextBtn.addEventListener("click", scrollRight);
  }

  /* سحب بالماوس */
  list.addEventListener("mousedown", function (e) {
    isDragging = true;
    startPos = e.clientX;
    prevTranslate = currentTranslate;
    list.style.cursor = "grabbing";

    if (animationID) {
      cancelAnimationFrame(animationID);
    }

    e.preventDefault();
  });

  document.addEventListener("mousemove", function (e) {
    if (!isDragging) return;

    const { maxScroll } = getSizes();
    const currentPosition = e.clientX;

    currentTranslate = prevTranslate + currentPosition - startPos;
    currentTranslate = Math.min(0, Math.max(-maxScroll, currentTranslate));

    applyTranslate();
    updateProgress();
  });

  document.addEventListener("mouseup", function () {
    if (!isDragging) return;

    isDragging = false;
    list.style.cursor = "grab";
    snapToClosestItem();
  });

  list.addEventListener("mouseleave", function () {
    if (!isDragging) return;

    isDragging = false;
    list.style.cursor = "grab";
    snapToClosestItem();
  });

  /* سحب باللمس */
  let touchStartX = 0;
  let touchStartTranslate = 0;

  list.addEventListener(
    "touchstart",
    function (e) {
      touchStartX = e.touches[0].clientX;
      touchStartTranslate = currentTranslate;

      if (animationID) {
        cancelAnimationFrame(animationID);
      }
    },
    { passive: true },
  );

  list.addEventListener(
    "touchmove",
    function (e) {
      const { maxScroll } = getSizes();
      const currentX = e.touches[0].clientX;
      const diff = touchStartX - currentX;

      currentTranslate = touchStartTranslate - diff;
      currentTranslate = Math.min(0, Math.max(-maxScroll, currentTranslate));

      applyTranslate();
      updateProgress();
    },
    { passive: true },
  );

  list.addEventListener(
    "touchend",
    function (e) {
      const { maxScroll } = getSizes();
      const itemWidth = getItemWidth();

      /* تم إصلاح الخطأ هنا: استخدام e بدل event */
      const touchEndX = e.changedTouches[0].clientX;
      const velocity = (touchStartX - touchEndX) / 16;

      let momentumTarget = currentTranslate + velocity * 10;
      momentumTarget = Math.max(-maxScroll, Math.min(0, momentumTarget));

      const itemsToScroll = Math.round(momentumTarget / -itemWidth);
      const target = Math.max(
        -maxScroll,
        Math.min(0, -itemsToScroll * itemWidth),
      );

      smoothScroll(target);
      updateArrowVisibility();
    },
    { passive: true },
  );

  /* دعم الأسهم من الكيبورد */
  document.addEventListener("keydown", function (e) {
    if (!journalsCarousel.contains(document.activeElement)) return;

    if (e.key === "ArrowLeft") {
      scrollLeft();
      e.preventDefault();
    } else if (e.key === "ArrowRight") {
      scrollRight();
      e.preventDefault();
    }
  });

  function handleResize() {
    const { maxScroll } = getSizes();

    if (Math.abs(currentTranslate) > maxScroll) {
      currentTranslate = -maxScroll;
      applyTranslate();
    }

    updateProgress();
    updateArrowVisibility();
  }

  window.addEventListener("resize", handleResize);

  function init() {
    list.style.cursor = "grab";
    updateProgress();
    updateArrowVisibility();

    items.forEach((item) => {
      item.setAttribute("tabindex", "0");

      item.addEventListener("keydown", function (e) {
        if (e.key === "Enter" || e.key === " ") {
          e.preventDefault();

          const link = item.querySelector(".journals-carousel__link");
          if (link) {
            window.location.href = link.href;
          }
        }
      });
    });
  }

  setTimeout(init, 100);
}

/* =========================================================
   سلايدر الأخبار
========================================================= */
function initNewsSlider() {
  class HeroSlider {
    constructor() {
      /* نربط سلايدر الأخبار فقط وليس الهيرو الأساسي */
      this.slider = document.querySelector(".news-slider");
      this.slides = document.querySelectorAll(".news-slider .slide");
      this.dots = document.querySelectorAll(".dot");
      this.prevBtn = document.querySelector(".prev-btn");
      this.nextBtn = document.querySelector(".next-btn");
      this.currentSlide = 0;
      this.slideInterval = null;

      this.init();
    }

    init() {
      if (!this.slider || !this.slides.length) return;

      this.showSlide(this.currentSlide);

      this.prevBtn?.addEventListener("click", () => this.prevSlide());
      this.nextBtn?.addEventListener("click", () => this.nextSlide());

      this.dots.forEach((dot, index) => {
        dot.addEventListener("click", () => this.goToSlide(index));
      });

      this.startAutoSlide();
      this.slider.addEventListener("mouseenter", () => this.stopAutoSlide());
      this.slider.addEventListener("mouseleave", () => this.startAutoSlide());
    }

    showSlide(index) {
      this.slides.forEach((slide) => slide.classList.remove("active"));
      this.dots.forEach((dot) => dot.classList.remove("active"));

      this.slides[index]?.classList.add("active");
      this.dots[index]?.classList.add("active");
      this.currentSlide = index;
    }

    nextSlide() {
      let nextIndex = this.currentSlide + 1;
      if (nextIndex >= this.slides.length) nextIndex = 0;
      this.showSlide(nextIndex);
    }

    prevSlide() {
      let prevIndex = this.currentSlide - 1;
      if (prevIndex < 0) prevIndex = this.slides.length - 1;
      this.showSlide(prevIndex);
    }

    goToSlide(index) {
      if (index >= 0 && index < this.slides.length) {
        this.showSlide(index);
      }
    }

    startAutoSlide() {
      this.stopAutoSlide();
      this.slideInterval = setInterval(() => this.nextSlide(), 5000);
    }

    stopAutoSlide() {
      if (this.slideInterval) {
        clearInterval(this.slideInterval);
        this.slideInterval = null;
      }
    }
  }

  new HeroSlider();
}

/* =========================================================
   عدادات الإحصائيات
========================================================= */
function initStatsCounter() {
  const counters = document.querySelectorAll(".stat-number");
  const statItems = document.querySelectorAll(".stat-item");

  if (!counters.length || !statItems.length) return;

  counters.forEach((counter) => {
    const statItem = counter.closest(".stat-item");
    const label = statItem.querySelector(".stat-label").textContent;

    if (label.includes("Submissions") || label.includes("Conferences")) {
      counter.textContent = "0+";
    } else {
      counter.textContent = "0";
    }
  });

  function animateCounter(element) {
    const target = Number.parseInt(element.getAttribute("data-target"), 10);
    const duration = 2000;
    const increment = target / (duration / 16);
    let current = 0;

    const label = element
      .closest(".stat-item")
      .querySelector(".stat-label").textContent;

    const isPlusCounter =
      label.includes("Submissions") || label.includes("Conferences");

    function updateCounter() {
      current += increment;

      if (current < target) {
        if (isPlusCounter) {
          element.textContent = Math.floor(current) + "+";
        } else {
          element.textContent = Math.floor(current);
        }

        requestAnimationFrame(updateCounter);
      } else {
        if (isPlusCounter) {
          element.textContent = target + "+";
        } else {
          element.textContent = target;
        }
      }
    }

    updateCounter();
  }

  const observer = new IntersectionObserver(
    function (entries) {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;

        const statItem = entry.target;
        statItem.classList.add("visible");

        const counter = statItem.querySelector(".stat-number");
        if (counter) {
          setTimeout(() => {
            animateCounter(counter);
          }, 300);
        }

        observer.unobserve(statItem);
      });
    },
    {
      threshold: 0.3,
      rootMargin: "0px 0px -50px 0px",
    },
  );

  statItems.forEach((statItem) => {
    observer.observe(statItem);
  });
}

/* =========================================================
   سنة الفوتر
========================================================= */
function initFooterYear() {
  const currentYearElement = document.getElementById("currentYear");
  if (currentYearElement) {
    currentYearElement.textContent = new Date().getFullYear();
  }
}

/* =========================================================
   سكرول ناعم لروابط الفوتر الداخلية
========================================================= */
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

/* =========================================================
   إخفاء وإظهار الهيدر أثناء السكروول
========================================================= */
function initHeaderScrollBehavior() {
  const headerTop = document.querySelector(".header-top");
  if (!headerTop) return;

  let lastScrollY = 0;
  const SCROLL_THRESHOLD = 80;

  window.addEventListener(
    "scroll",
    function () {
      const current = window.scrollY;

      if (current > SCROLL_THRESHOLD && current > lastScrollY) {
        headerTop.classList.add("header-hidden");
      } else {
        headerTop.classList.remove("header-hidden");
      }

      lastScrollY = current;
    },
    { passive: true },
  );
}

/* =========================================================
   جعل كروت المؤتمرات قابلة للضغط بالكامل
========================================================= */
function initOrgCards() {
  document.querySelectorAll(".org-card").forEach((card) => {
    card.addEventListener("click", function () {
      const link = this.getAttribute("data-href");
      if (link) {
        window.location.href = link;
      }
    });
  });
}
