// Cursor Trace Animation
const traces = [];
const traceCount = 15;

document.addEventListener("mousemove", (e) => {
  const trace = document.createElement("div");
  trace.className = "cursor-trace";
  trace.style.left = e.clientX + "px";
  trace.style.top = e.clientY + "px";
  document.body.appendChild(trace);

  traces.push({
    el: trace,
    x: e.clientX,
    y: e.clientY,
    age: 0,
  });

  if (traces.length > traceCount) {
    const old = traces.shift();
    old.el.remove();
  }

  // Floating cards slight drift (under 3rem)
  const cards = document.querySelectorAll(".floating-card");
  cards.forEach((card, index) => {
    const rect = card.getBoundingClientRect();
    const cardCenterX = rect.left + rect.width / 2;
    const cardCenterY = rect.top + rect.height / 2;

    // Map mouse position to small movement range
    const moveX =
      ((e.clientX - window.innerWidth / 2) / window.innerWidth) * 48; // max ±3rem
    const moveY =
      ((e.clientY - window.innerHeight / 2) / window.innerHeight) * 48;

    gsap.to(card, {
      x: moveX * (index === 0 ? 1 : -1), // opposite subtle directions
      y: moveY * (index === 0 ? -1 : 1),
      duration: 0.8,
      ease: "power2.out",
    });
  });

  // Slight parallax drift for stars
  const stars = document.querySelectorAll(".parallax-star");
  stars.forEach((star, index) => {
    const moveX =
      ((e.clientX - window.innerWidth / 2) / window.innerWidth) * 32; // ±2rem
    const moveY =
      ((e.clientY - window.innerHeight / 2) / window.innerHeight) * 32;
    gsap.to(star, {
      x: moveX * (index % 2 ? 1 : -1),
      y: moveY * (index % 2 ? -1 : 1),
      duration: 1.2,
      ease: "power1.out",
    });
  });
});

// Button interactions
document.querySelectorAll(".started-btn").forEach((btn) => {
  btn.addEventListener("click", function () {
    this.style.transform = "scale(0.95)";
    setTimeout(() => {
      this.style.transform = "";
    }, 100);
  });
});
