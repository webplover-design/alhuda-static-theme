const whatsappNumber = "923325554881";
const whatsappMessage = "Assalamu Alaikum, I am interested in online Quran classes at Al-Huda Online Quran Academy. Please share details.";
const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(whatsappMessage)}`;

document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll("[data-whatsapp]").forEach((link) => {
    link.setAttribute("href", whatsappUrl);
    link.setAttribute("target", "_blank");
    link.setAttribute("rel", "noreferrer");
  });

  document.querySelectorAll(".page-hero, .hero, .section, .cta, .modern-footer").forEach((section) => {
    section.classList.add("reveal-section");
  });

  const revealSections = document.querySelectorAll(".reveal-section");
  if ("IntersectionObserver" in window) {
    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.18 });
    revealSections.forEach((section) => revealObserver.observe(section));
  } else {
    revealSections.forEach((section) => section.classList.add("is-visible"));
  }

  const menuToggle = document.querySelector("[data-menu-toggle]");
  const nav = document.querySelector("[data-nav]");
  if (menuToggle && nav) {
    menuToggle.addEventListener("click", () => {
      const isOpen = nav.classList.toggle("open");
      menuToggle.setAttribute("aria-expanded", String(isOpen));
    });
  }

  const modal = document.querySelector("[data-modal]");
  const modalCourse = modal ? modal.querySelector("[data-modal-course]") : null;
  const modalForm = modal ? modal.querySelector("[data-enrollment-form]") : null;
  const modalSuccess = modal ? modal.querySelector("[data-enrollment-success]") : null;

  function openModal(course = "") {
    if (!modal) return;
    modal.classList.add("show");
    document.body.style.overflow = "hidden";
    if (modalCourse && course) modalCourse.value = course;
    if (modalForm && modalSuccess) {
      modalForm.classList.remove("hide");
      modalSuccess.classList.remove("show");
    }
  }

  function closeModal() {
    if (!modal) return;
    modal.classList.remove("show");
    document.body.style.overflow = "";
  }

  document.querySelectorAll("[data-open-modal]").forEach((button) => {
    button.addEventListener("click", () => openModal(button.getAttribute("data-course") || ""));
  });

  document.querySelectorAll("[data-close-modal]").forEach((button) => button.addEventListener("click", closeModal));
  if (modal) modal.addEventListener("click", (event) => { if (event.target === modal) closeModal(); });
  document.addEventListener("keydown", (event) => { if (event.key === "Escape") closeModal(); });

  document.querySelectorAll("[data-enrollment-form]").forEach((form) => {
    const success = form.nextElementSibling && form.nextElementSibling.matches("[data-enrollment-success]")
      ? form.nextElementSibling
      : null;
    form.addEventListener("submit", (event) => {
      event.preventDefault();
      form.classList.add("hide");
      if (success) success.classList.add("show");
    });
  });

  document.querySelectorAll("[data-contact-form]").forEach((form) => {
    form.addEventListener("submit", (event) => {
      event.preventDefault();
      const target = document.querySelector(form.getAttribute("data-success-target"));
      form.classList.add("hide");
      if (target) target.classList.add("show");
    });
  });

  document.querySelectorAll("[data-testimonial-carousel]").forEach((carousel) => {
    const track = carousel.querySelector("[data-testimonial-track]");
    const cards = Array.from(carousel.querySelectorAll(".testimonial-card"));
    const prev = carousel.querySelector("[data-testimonial-prev]");
    const next = carousel.querySelector("[data-testimonial-next]");
    const dots = carousel.querySelector("[data-testimonial-dots]");
    let index = 0;

    function visibleCount() {
      if (window.innerWidth <= 640) return 1;
      if (window.innerWidth <= 980) return 2;
      return 3;
    }

    function updateCarousel() {
      if (!track || !cards.length) return;
      const cardWidth = cards[0].getBoundingClientRect().width + 24;
      const maxIndex = Math.max(0, cards.length - visibleCount());
      index = Math.min(index, maxIndex);
      track.style.transform = `translateX(-${index * cardWidth}px)`;
      if (dots) {
        dots.querySelectorAll("button").forEach((dot, dotIndex) => {
          dot.classList.toggle("active", dotIndex === index);
        });
      }
    }

    if (dots) {
      const dotCount = Math.max(1, cards.length - visibleCount() + 1);
      dots.innerHTML = "";
      for (let i = 0; i < dotCount; i += 1) {
        const dot = document.createElement("button");
        dot.type = "button";
        dot.setAttribute("aria-label", `Show testimonial ${i + 1}`);
        dot.addEventListener("click", () => { index = i; updateCarousel(); });
        dots.appendChild(dot);
      }
    }

    if (prev) prev.addEventListener("click", () => { index = Math.max(0, index - 1); updateCarousel(); });
    if (next) next.addEventListener("click", () => { index = Math.min(cards.length - visibleCount(), index + 1); updateCarousel(); });
    window.addEventListener("resize", updateCarousel);
    updateCarousel();
  });

  document.querySelectorAll(".faq-question").forEach((button) => {
    button.addEventListener("click", () => {
      const item = button.closest(".faq-item");
      if (!item) return;
      const faq = item.closest(".faq");
      const willOpen = !item.classList.contains("active");
      if (faq) {
        faq.querySelectorAll(".faq-item").forEach((faqItem) => {
          faqItem.classList.remove("active");
          const faqButton = faqItem.querySelector(".faq-question");
          if (faqButton) faqButton.setAttribute("aria-expanded", "false");
        });
      }
      if (willOpen) {
        item.classList.add("active");
        button.setAttribute("aria-expanded", "true");
      }
    });
  });
});