// Main UI interactions for the public layout (navbar, mobile menu, cursor effects)

const initPublicLayout = () => {
  // Mobile navigation toggle
  const mobileMenuButton = document.getElementById("mobileMenuButton");
  const mobileMenu = document.getElementById("mobileMenu");

  const toggleMobileMenu = () => {
    const expanded = mobileMenuButton.getAttribute("aria-expanded") === "true";
    mobileMenuButton.setAttribute("aria-expanded", String(!expanded));
    mobileMenu.classList.toggle("hidden");
  };

  mobileMenuButton?.addEventListener("click", toggleMobileMenu);

  // Close menu when tapping any link (event delegation)
  mobileMenu?.addEventListener("click", (event) => {
    const target = event.target;
    if (target instanceof HTMLElement && target.closest("a")) {
      if (!mobileMenu.classList.contains("hidden")) {
        toggleMobileMenu();
      }
    }
  });

  // Services dropdown (desktop)
  const servicesToggle = document.getElementById("servicesToggle");
  const servicesDropdown = document.getElementById("servicesDropdown");
  const servicesClose = document.getElementById("servicesClose");

  const toggleServicesDropdown = () => {
    const expanded = servicesToggle?.getAttribute("aria-expanded") === "true";
    servicesToggle?.setAttribute("aria-expanded", String(!expanded));
    servicesDropdown?.classList.toggle("hidden");
  };

  const closeServicesDropdown = () => {
    servicesToggle?.setAttribute("aria-expanded", "false");
    servicesDropdown?.classList.add("hidden");
  };

  servicesToggle?.addEventListener("click", (event) => {
    event.preventDefault();
    toggleServicesDropdown();
  });

  servicesClose?.addEventListener("click", closeServicesDropdown);

  // Close dropdown when clicking outside
  document.addEventListener("click", (event) => {
    if (
      servicesDropdown &&
      servicesToggle &&
      !servicesDropdown.contains(event.target) &&
      !servicesToggle.contains(event.target)
    ) {
      closeServicesDropdown();
    }
  });

  // Mobile: Services accordion inside the mobile menu
  const mobileServicesToggle = document.createElement("button");
  const mobileServicesList = document.createElement("div");

  if (mobileMenu) {
    const mobileLinks = mobileMenu.querySelectorAll("a[href='#']");
    const servicesLink = mobileLinks[0];
    if (servicesLink) {
      servicesLink.replaceWith(mobileServicesToggle);
      mobileServicesToggle.innerHTML =
        "<span class='text-sm font-medium text-gray-600'>Services</span>";
      mobileServicesToggle.type = "button";
      mobileServicesToggle.className =
        "flex w-full items-center justify-between text-sm font-medium text-gray-600 hover:text-brand-black";
      mobileServicesToggle.addEventListener("click", () => {
        mobileServicesList.classList.toggle("hidden");
      });

      mobileServicesList.className = "hidden space-y-2 pl-4 pt-2";
      mobileServicesList.innerHTML = `
          <a href="/infra" class="block text-sm font-medium text-gray-600 hover:text-brand-black">Infrastructures IT</a>
          <a href="/networks" class="block text-sm font-medium text-gray-600 hover:text-brand-black">Réseaux & Connectivité</a>
          <a href="/phone" class="block text-sm font-medium text-gray-600 hover:text-brand-black">Téléphonie sur IP</a>
          <a href="/security" class="block text-sm font-medium text-gray-600 hover:text-brand-black">Smart Security</a>
          <a href="/cloud" class="block text-sm font-medium text-gray-600 hover:text-brand-black">Solutions Cloud</a>
          <a href="/development" class="block text-sm font-medium text-gray-600 hover:text-brand-black">Développement</a>
        `;

      mobileMenu
        .querySelector(".px-6.py-4.space-y-3")
        ?.appendChild(mobileServicesList);
    }
  }

  // Cursor-centered dot zoom effect + directional wave motion
  const root = document.documentElement;

  const clamp = (value, min, max) => Math.min(Math.max(value, min), max);

  let lastX = window.innerWidth / 2;
  let lastY = window.innerHeight / 2;
  let targetDx = 0;
  let targetDy = 0;
  let currentDx = 0;
  let currentDy = 0;

  const setCursorVars = (x, y) => {
    root.style.setProperty("--cursor-x", `${x}px`);
    root.style.setProperty("--cursor-y", `${y}px`);
  };

  const setWaveVars = (dx, dy) => {
    root.style.setProperty("--cursor-dx", `${dx.toFixed(2)}px`);
    root.style.setProperty("--cursor-dy", `${dy.toFixed(2)}px`);
  };

  const onMouseMove = (event) => {
    const x = event.clientX;
    const y = event.clientY;

    // direction vector, dampened
    if (lastX !== null && lastY !== null) {
      const rawDx = x - lastX;
      const rawDy = y - lastY;

      const scaledDx = clamp(rawDx * 1.15, -50, 50);
      const scaledDy = clamp(rawDy * 1.15, -50, 50);

      targetDx = scaledDx;
      targetDy = scaledDy;
    }

    lastX = x;
    lastY = y;

    setCursorVars(x, y);
    document.body.classList.add("has-cursor");
  };

  const onMouseLeave = () => {
    document.body.classList.remove("has-cursor");
    targetDx = 0;
    targetDy = 0;
  };

  const tick = () => {
    // smooth movement towards target direction
    currentDx += (targetDx - currentDx) * 0.18;
    currentDy += (targetDy - currentDy) * 0.18;
    setWaveVars(currentDx, currentDy);
    window.requestAnimationFrame(tick);
  };

  window.addEventListener("mousemove", onMouseMove);
  window.addEventListener("mouseleave", onMouseLeave);
  window.addEventListener("blur", onMouseLeave);

  requestAnimationFrame(tick);

  // Particle trail: particles follow mouse with slight lag
  const particleCount = 18;
  const particles = [];
  const particleContainer = document.createElement("div");
  particleContainer.style.position = "fixed";
  particleContainer.style.inset = "0";
  particleContainer.style.pointerEvents = "none";
  document.body.appendChild(particleContainer);

  for (let i = 0; i < particleCount; i += 1) {
    const p = document.createElement("div");
    p.className = "cursor-particle";
    particleContainer.appendChild(p);
    particles.push({
      el: p,
      x: window.innerWidth / 2,
      y: window.innerHeight / 2,
      vx: 0,
      vy: 0,
    });
  }

  const particleTick = () => {
    particles.forEach((particle, index) => {
      const k = 0.15 + index * 0.02;
      const dx = lastX - particle.x;
      const dy = lastY - particle.y;
      particle.vx += dx * k;
      particle.vy += dy * k;
      particle.vx *= 0.85;
      particle.vy *= 0.85;
      particle.x += particle.vx;
      particle.y += particle.vy;

      particle.el.style.transform =
        `translate(${particle.x}px, ${particle.y}px) scale(${0.2 + index * 0.03})`;
      particle.el.style.opacity = `${0.15 + index * 0.04}`;
    });

    window.requestAnimationFrame(particleTick);
  };

  requestAnimationFrame(particleTick);
};

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initPublicLayout);
} else {
  initPublicLayout();
}
