// ===== Navbar Scroll Effect =====
const navbar = document.querySelector(".custom-navbar");
let lastScroll = 0;

window.addEventListener("scroll", () => {
  const currentScroll = window.pageYOffset;

  if (currentScroll > 50) {
    navbar.style.boxShadow = "0 4px 30px rgba(0, 0, 0, 0.08)";
    navbar.style.borderBottomColor = "rgba(13, 110, 253, 0.15)";
  } else {
    navbar.style.boxShadow = "0 2px 20px rgba(0, 0, 0, 0.04)";
    navbar.style.borderBottomColor = "rgba(13, 110, 253, 0.12)";
  }

  lastScroll = currentScroll;
});

// ===== Close Mobile Menu on Link Click =====
document.querySelectorAll(".navbar-nav .nav-link").forEach((link) => {
  link.addEventListener("click", () => {
    const navbarCollapse = document.getElementById("navbarNav");
    const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
    if (bsCollapse) {
      bsCollapse.hide();
    }
  });
});

// ===== Smooth Scroll for Anchor Links =====
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
  anchor.addEventListener("click", function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute("href"));
    if (target) {
      target.scrollIntoView({
        behavior: "smooth",
        block: "start",
      });
    }
  });
});

// ===== Counter Animation =====
const counters = document.querySelectorAll(".counter");
const speed = 200;

const animateCounter = (counter) => {
  const target = parseInt(counter.getAttribute("data-target"));
  const increment = target / speed;

  let current = 0;
  const updateCounter = () => {
    current += increment;
    if (current < target) {
      counter.textContent = Math.ceil(current);
      requestAnimationFrame(updateCounter);
    } else {
      counter.textContent = target + (target === 98 ? "%" : "+");
    }
  };

  updateCounter();
};

// Intersection Observer for counters
const counterObserver = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        animateCounter(entry.target);
        counterObserver.unobserve(entry.target);
      }
    });
  },
  { threshold: 0.5 },
);

counters.forEach((counter) => counterObserver.observe(counter));

// ===== Contact Form Submission =====
const contactForm = document.getElementById("contactForm");

if (contactForm) {
  contactForm.addEventListener("submit", async (e) => {
    e.preventDefault();

    const submitBtn = contactForm.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;

    // Show loading state
    submitBtn.innerHTML =
      '<i class="fas fa-spinner fa-spin"></i> جاري الإرسال...';
    submitBtn.disabled = true;

    try {
      const formData = new FormData(contactForm);
      const response = await fetch("inc/send_message.php", {
        method: "POST",
        body: formData,
      });

      const result = await response.json();

      if (result.success) {
        // Show success message
        const alertDiv = document.createElement("div");
        alertDiv.className = "alert alert-success mt-3";
        alertDiv.textContent = result.message;
        contactForm.appendChild(alertDiv);
        contactForm.reset();

        // Remove alert after 5 seconds
        setTimeout(() => {
          alertDiv.remove();
        }, 5000);
      } else {
        throw new Error(result.message);
      }
    } catch (error) {
      // Show error message
      const alertDiv = document.createElement("div");
      alertDiv.className = "alert alert-danger mt-3";
      alertDiv.textContent = error.message || "حدث خطأ أثناء الإرسال";
      contactForm.appendChild(alertDiv);

      setTimeout(() => {
        alertDiv.remove();
      }, 5000);
    } finally {
      submitBtn.innerHTML = originalText;
      submitBtn.disabled = false;
    }
  });
}

// ===== AOS Initialization =====
document.addEventListener("DOMContentLoaded", function () {
  AOS.init({
    duration: 800,
    once: true,
    offset: 100,
    easing: "ease-in-out",
  });
});
