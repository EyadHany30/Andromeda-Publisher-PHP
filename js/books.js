// عند النزول في الصفحة نضيف كلاس للـ navbar
// علشان لو حابب تستخدمه لاحقًا في التنسيق أو التأثيرات
window.addEventListener("scroll", function () {
  const nav = document.getElementById("mainNav");

  if (!nav) return;

  if (window.scrollY > 50) {
    nav.classList.add("fixed-nav");
  } else {
    nav.classList.remove("fixed-nav");
  }
});

// جعل كل كارت كتاب قابل للضغط
// بمجرد الضغط ينتقل للرابط الموجود داخل data-href
const projectCards = document.querySelectorAll(".project-card");

projectCards.forEach((card) => {
  card.addEventListener("click", () => {
    const href = card.getAttribute("data-href");

    if (href) {
      window.location.href = href.trim();
    }
  });
});

// تحديث السنة الحالية تلقائيًا في الفوتر
const currentYear = document.getElementById("currentYear");
if (currentYear) {
  currentYear.textContent = new Date().getFullYear();
}