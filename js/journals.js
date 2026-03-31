// =========================
// فتح رابط المجلة عند الضغط على الكارت
// =========================
const projectCards = document.querySelectorAll('.project-card');

projectCards.forEach((card) => {
  card.addEventListener('click', () => {
    const link = card.getAttribute('data-href');

    if (link) {
      window.location.href = link;
    }
  });
});
