document.addEventListener("DOMContentLoaded", () => {
  if (typeof AOS !== "undefined" && AOS && typeof AOS.init === "function") {
    AOS.init({
      duration: 800,
      once: true,
      offset: 50,
      easing: "ease-out-cubic",
    });
  }

  //   const hamburger = document.querySelector(".hamburger");

  //   // Ensure overlay exists
  //   let overlay = document.querySelector(".overlay");
  //   if (!overlay) {
  //     overlay = document.createElement('div');
  //     overlay.className = 'overlay';
  //     document.body.appendChild(overlay);
  //   }

  //   if (!hamburger) {
  //     console.warn('No .hamburger element found ,sidebar toggle will not be available');
  //     return;
  //   }

  //   const sidebar = document.createElement("nav");
  //   sidebar.className = "sidebar";
  //   sidebar.innerHTML = `
  //     <div class="close-btn">&times;</div>
  //     <a href="./index.html">Home</a>
  //             <a href="./about_us.html">About</a>
  //             <a href="./events.html">Events</a>
  //             <a href="./our_teams.html">Team</a>
  //             <a href="./index.html#contact">Contact</a>
  //   `;
  //   document.body.appendChild(sidebar);

  //   const closeBtn = sidebar.querySelector(".close-btn");

  //   function toggleSidebar(open) {
  //     sidebar.classList.toggle("open", open);
  //     overlay.classList.toggle("show", open);
  //   }

  //   hamburger.addEventListener("click", () => toggleSidebar(true));
  //   if (closeBtn) closeBtn.addEventListener("click", () => toggleSidebar(false));
  //   overlay.addEventListener("click", () => toggleSidebar(false));

  //   sidebar.querySelectorAll("a").forEach(link => {
  //     link.addEventListener("click", () => toggleSidebar(false));
  //   });

  const hamburger = document.getElementById("hamburger");
  const sidebar = document.getElementById("sidebar");
  const overlay = document.getElementById("overlay");
  const closeBtn = document.getElementById("closeBtn");
  const navLinks = document.querySelectorAll(".sidebar-nav a");
  const particleContainer = document.getElementById("particleContainer");

  function openSidebar() {
    hamburger.classList.add("active");
    sidebar.classList.add("open");
    overlay.classList.add("show");
  }

  function closeSidebar() {
    hamburger.classList.remove("active");
    sidebar.classList.remove("open");
    overlay.classList.remove("show");
  }

  hamburger.addEventListener("click", openSidebar);
  closeBtn.addEventListener("click", closeSidebar);
  overlay.addEventListener("click", closeSidebar);

  // Particle burst effect on hover
  navLinks.forEach((link) => {
    link.addEventListener("mouseenter", (e) => {
      const rect = link.getBoundingClientRect();
      const sidebarRect = sidebar.getBoundingClientRect();

      for (let i = 0; i < 12; i++) {
        const particle = document.createElement("div");
        particle.className = "particle";

        const startX = rect.left - sidebarRect.left + rect.width / 2;
        const startY = rect.top - sidebarRect.top + rect.height / 2;

        particle.style.left = startX + "px";
        particle.style.top = startY + "px";

        const angle = (Math.PI * 2 * i) / 12;
        const distance = 50 + Math.random() * 30;
        const tx = Math.cos(angle) * distance;
        const ty = Math.sin(angle) * distance;

        particle.style.setProperty("--tx", tx + "px");
        particle.style.setProperty("--ty", ty + "px");
        particle.style.animation = `particle-burst 0.8s ease-out ${
          i * 0.03
        }s forwards`;

        particleContainer.appendChild(particle);

        setTimeout(() => particle.remove(), 1000);
      }
    });

    link.addEventListener("click", (e) => {
      setTimeout(closeSidebar, 300);
    });
  });

  // Close sidebar on escape key
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && sidebar.classList.contains("open")) {
      closeSidebar();
    }
  });

  // Prevent body scroll when sidebar is open
  const body = document.body;
  const observer = new MutationObserver(() => {
    if (sidebar.classList.contains("open")) {
      body.style.overflow = "hidden";
    } else {
      body.style.overflow = "";
    }
  });
  observer.observe(sidebar, { attributes: true, attributeFilter: ["class"] });
});

// number increasing animation

document.addEventListener("DOMContentLoaded", () => {
  const counters = document.querySelectorAll(".big-number");

  const animateCounter = (counter) => {
    const target = +counter.getAttribute("data-target");
    const duration = 2000;
    const frameRate = 30;
    const totalFrames = Math.round(duration / frameRate);
    let frame = 0;

    const countTo = () => {
      frame++;
      const progress = frame / totalFrames;
      const current = Math.round(target * progress);
      counter.innerText = current;
      if (frame < totalFrames) {
        setTimeout(countTo, frameRate);
      } else {
        counter.innerText = `${target}+`;
      }
    };
    countTo();
  };

  const observer = new IntersectionObserver(
    (entries, obs) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          const counter = entry.target.querySelector(".big-number");
          animateCounter(counter);
          obs.unobserve(entry.target); // run once per box
        }
      });
    },
    { threshold: 0.6 } // trigger when 60% visible
  );

  document.querySelectorAll(".stat-box").forEach((box) => {
    observer.observe(box);
  });
});
