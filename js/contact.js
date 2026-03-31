"use strict";

document.addEventListener("DOMContentLoaded", function () {
  const subjectSelect = document.getElementById("subject");
  const journalsGroup = document.getElementById("journalsGroup");
  const journalsSelect = document.getElementById("journals");
  const servicesGroup = document.getElementById("servicesGroup");
  const servicesSelect = document.getElementById("service");
  const contactForm = document.getElementById("contactFormMain");

  function toggleGroup(groupElement, selectElement, shouldShow) {
    if (!groupElement || !selectElement) return;

    if (shouldShow) {
      groupElement.style.display = "block";
      setTimeout(() => groupElement.classList.add("show"), 10);
      selectElement.required = true;
    } else {
      groupElement.classList.remove("show");
      setTimeout(() => {
        groupElement.style.display = "none";
        selectElement.value = "";
      }, 300);
      selectElement.required = false;
    }
  }

  if (subjectSelect) {
    subjectSelect.addEventListener("change", function () {
      toggleGroup(journalsGroup, journalsSelect, this.value === "journals");
      toggleGroup(
        servicesGroup,
        servicesSelect,
        this.value === "academic-service",
      );
    });
  }

  /* ── Contact form submission → contact_handler.php ── */
  if (contactForm) {
    contactForm.addEventListener("submit", async function (e) {
      e.preventDefault();

      const submitBtn = contactForm.querySelector('button[type="submit"]');
      const origText = submitBtn ? submitBtn.textContent : "";

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = "Sending…";
      }

      const oldMsg = contactForm.querySelector(".form-status");
      if (oldMsg) oldMsg.remove();

      try {
        const res = await fetch("contact_handler.php", {
          method: "POST",
          body: new FormData(contactForm),
        });
        const result = await res.json();

        const statusEl = document.createElement("p");
        statusEl.className = "form-status";
        statusEl.style.cssText = "margin-top:1rem;font-weight:600;";

        if (result.success) {
          statusEl.style.color = "#2ecc71";
          statusEl.textContent = result.message;
          contactForm.reset();
          if (journalsGroup) journalsGroup.style.display = "none";
          if (servicesGroup) servicesGroup.style.display = "none";
        } else {
          statusEl.style.color = "#e74c3c";
          statusEl.textContent =
            result.message || "Something went wrong. Please try again.";
        }
        contactForm.appendChild(statusEl);
      } catch (err) {
        const statusEl = document.createElement("p");
        statusEl.className = "form-status";
        statusEl.style.cssText =
          "margin-top:1rem;font-weight:600;color:#e74c3c;";
        statusEl.textContent =
          "Network error. Please check your connection and try again.";
        contactForm.appendChild(statusEl);
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = origText;
        }
      }
    });
  }
});
