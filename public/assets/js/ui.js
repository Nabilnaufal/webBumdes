document.addEventListener("DOMContentLoaded", () => {
  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
  const header = $(".site-header");
  const nav = $(".nav-links");
  const menu = $("[data-menu]");
  let panel = $("[data-mobile-panel]");

  const setOpen = (target, open) => {
    target.classList.toggle("open", open);
    target.setAttribute("aria-hidden", String(!open));
  };

  const bindMenu = (button, target, bar, backdrop) => {
    if (!button || !target) return;
    button.addEventListener("click", () => {
      const open = !target.classList.contains("open");
      target.classList.toggle("open", open);
      backdrop?.classList.toggle("open", open);
      button.setAttribute("aria-expanded", String(open));
      button.setAttribute("aria-label", open ? "Tutup menu" : "Buka menu");
      target.setAttribute("aria-hidden", String(!open));
      button.textContent = open ? "×" : "☰";
      bar?.classList.remove("nav-hidden");
    });
  };

  if (menu && header && nav && !panel) {
    panel = document.createElement("nav");
    panel.className = "mobile-panel container";
    panel.dataset.mobilePanel = "";
    panel.setAttribute("aria-label", "Menu mobile");
    panel.innerHTML = nav.innerHTML;
    header.appendChild(panel);
  }

  const currentPage = window.location.pathname.split("/").pop() || "index.html";
  $$(".nav-links a, .mobile-panel a").forEach((link) => {
    if (link.getAttribute("href")?.split("/").pop() === currentPage) {
      link.classList.add("active");
      link.setAttribute("aria-current", "page");
    }
  });

  bindMenu(menu, panel, header);

  const adminTopbar = $(".admin-topbar");
  const mobileAdminBar = $(".admin-mobile-bar");
  const adminSidebar = $(".admin-sidebar");
  const adminBackdrop = $(".admin-menu-backdrop");
  const adminClose = $(".admin-drawer-close");
  let adminMenu = $(".admin-menu");

  if (adminTopbar && adminSidebar && !adminMenu) {
    adminMenu = document.createElement("button");
    adminMenu.className = "admin-menu";
    adminMenu.type = "button";
    adminMenu.textContent = "☰";
    adminMenu.setAttribute("aria-label", "Buka sidebar");
    adminTopbar.prepend(adminMenu);
  }

  bindMenu(adminMenu, adminSidebar, mobileAdminBar || adminTopbar, adminBackdrop);

  adminClose?.addEventListener("click", () => adminMenu?.click());
  adminBackdrop?.addEventListener("click", () => {
    if (adminSidebar?.classList.contains("open")) adminMenu?.click();
  });

  const bars = [header, adminTopbar].filter(Boolean);
  if (mobileAdminBar) bars.push(mobileAdminBar);
  if (bars.length) {
    let lastScrollY = window.scrollY;
    let ticking = false;
    const showBars = (show) => bars.forEach((bar) => bar.classList.toggle("nav-hidden", !show));
    const pinned = () =>
      panel?.classList.contains("open") ||
      adminSidebar?.classList.contains("open") ||
      document.activeElement?.closest?.(".site-header, .admin-topbar, .admin-mobile-bar");

    const updateBars = () => {
      const currentY = Math.max(window.scrollY, 0);
      const delta = currentY - lastScrollY;
      if (currentY <= 90 || pinned()) showBars(true);
      else if (Math.abs(delta) >= 6) showBars(delta < 0);
      lastScrollY = currentY;
      ticking = false;
    };

    window.addEventListener(
      "scroll",
      () => {
        if (!ticking) window.requestAnimationFrame(updateBars);
        ticking = true;
      },
      { passive: true }
    );
    bars.forEach((bar) => ["focusin", "pointerenter"].forEach((event) => bar.addEventListener(event, () => showBars(true))));
  }

  const top = $("[data-scroll-top]");
  if (top) {
    window.addEventListener("scroll", () => top.classList.toggle("show", window.scrollY > 500));
    top.addEventListener("click", () => window.scrollTo({ top: 0, behavior: "smooth" }));
  }

  // Live Image Preview Handler for All File Uploads
  document.addEventListener("change", (event) => {
    const input = event.target;
    if (input && input.type === "file" && input.files && input.files[0]) {
      const file = input.files[0];
      if (file.type.startsWith("image/")) {
        const previewTarget = input.dataset.preview 
          ? document.querySelector(input.dataset.preview) 
          : input.closest(".form-field")?.querySelector("img.preview-img");
          
        const placeholderTarget = input.dataset.placeholder 
          ? document.querySelector(input.dataset.placeholder) 
          : input.closest(".form-field")?.querySelector(".placeholder-box");
        
        if (previewTarget) {
          const reader = new FileReader();
          reader.onload = (e) => {
            previewTarget.src = e.target.result;
            previewTarget.classList.remove("hidden");
            previewTarget.style.display = "block";
            if (placeholderTarget) {
              placeholderTarget.classList.add("hidden");
              placeholderTarget.style.display = "none";
            }
          };
          reader.readAsDataURL(file);
        }
      }
    }
  });

  if (window.AOS) {
    document.body.classList.add("aos-enabled");
    AOS.init({
      duration: 650,
      easing: "ease-out-cubic",
      once: true,
      offset: 80,
      disable: () => window.matchMedia("(prefers-reduced-motion: reduce)").matches,
    });
  }

  document.addEventListener("click", (event) => {
    const source = event.target.closest ? event.target : event.target.parentElement;
    const openBtn = source?.closest("[data-modal-open]");
    const closeBtn = source?.closest("[data-modal-close]");
    const toastBtn = source?.closest("[data-demo-toast]");
    const image = source?.closest("[data-gallery-image]");

    if (openBtn) {
      const modal = $(openBtn.dataset.modalOpen);
      if (modal) setOpen(modal, true);
    }

    if (closeBtn) {
      const modal = closeBtn.closest(".modal");
      if (modal) setOpen(modal, false);
    }

    if (toastBtn) {
      const toast = $("[data-toast]");
      if (toast) {
        toast.classList.add("show");
        setTimeout(() => toast.classList.remove("show"), 2600);
      }
    }

    if (image) {
      const modal = $("#lightbox");
      const target = $("#lightbox-image");
      if (modal && target) {
        target.src = image.src;
        target.alt = image.alt;
        setOpen(modal, true);
      }
    }
  });
});
