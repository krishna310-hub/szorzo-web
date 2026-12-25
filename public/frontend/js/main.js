/**
 * SZORZO Shared Navigation, Mega Menu & Interactive Controls
 */
(function () {
  const GCC_MENU = [
    { title: "Enterprise Formation", desc: "End-to-end India GCC setup & legal entity formation", href: "gcc-services.html" },
    { title: "Enterprise Digitalization", desc: "AI-led transformation & modern cloud architecture", href: "enterprise-digitalization.html" },
    { title: "Marketing As A Service (MaaS)", desc: "Full-funnel B2B & brand growth engines", href: "maas.html" },
    { title: "Organization Capacity Assessment", desc: "Workforce readiness, gap analysis & scaling plans", href: "organization-capacity-assessment.html" },
    { title: "Enterprise Learning Solutions", desc: "Role-based upskilling & leadership academies", href: "enterprise-learning-solutions.html" },
    { title: "Operation & Infrastructure Offerings", desc: "HR, payroll, workspace & operational backbone", href: "operation-infrastructure-offerings.html" },
    { title: "Merger And Acquisition Services", desc: "Due diligence, integration & M&A execution", href: "merger-and-acquisition-services.html" }
  ];

  const IT_MENU = [
    { title: "Data Center - Design, Built & Maintain", desc: "Turnkey tier-ready data center engineering", href: "data-center-design-built-maintain.html" },
    { title: "IT Infrastructure Services", desc: "Resilient enterprise networks, cloud & endpoints", href: "it-infrastructure-services.html" },
    { title: "Data Center - Managed Services", desc: "24/7 NOC monitoring, SLA uptime & optimization", href: "data-center-managed-services.html" },
    { title: "Cyber Security Services", desc: "Zero-trust defense, SOC & threat intelligence", href: "cyber-security-services.html" },
    { title: "Certification & Compliance", desc: "ISO, SOC2, GDPR & regulatory readiness", href: "certification-and-compliance.html" },
    { title: "Hardware + Software Integration", desc: "Seamless OEM systems & enterprise stack delivery", href: "hardware-software-integration.html" }
  ];

  function currentPage() {
    const path = window.location.pathname.split("/").pop();
    return path || "index.html";
  }

  function renderMegaItems(items, activeFile) {
    return items
      .map((item) => {
        const isActive = item.href === activeFile;
        const icon = isActive ? "assets/9305af19d143fdb4.svg" : "assets/36750f555a735a94.svg";
        return `
          <a href="${item.href}" class="mega-menu__item ${isActive ? "is-active" : ""}">
            <img src="${icon}" alt="" class="mega-menu__arrow" />
            <div>
              <div class="mega-menu__item-title">${item.title}</div>
              <div class="mega-menu__item-desc">${item.desc}</div>
            </div>
          </a>
        `;
      })
      .join("");
  }

  function buildHeader() {
    const host = document.getElementById("site-header");
    if (!host) return;
    const active = currentPage();
    const isGccActive = GCC_MENU.some((i) => i.href === active);
    const isItActive = IT_MENU.some((i) => i.href === active);

    host.innerHTML = `
      <nav class="main-nav" aria-label="Primary Navigation">
        <div class="container main-nav__inner">
          <a href="index.html" class="brand-logo" aria-label="SZORZO Home">
            <img src="assets/43394dd25ddfabc3.png" alt="SZORZO" />
          </a>

          <div class="nav-menu">
            <a href="index.html" class="nav-link ${active === "index.html" ? "is-active" : ""}">Home</a>

            <div class="nav-item-has-mega" data-mega="gcc">
              <a href="gcc-services.html" class="nav-link ${isGccActive ? "is-active" : ""}">
                <span>GCC Services</span>
                <img src="assets/982478a1e824c48f.svg" alt="" class="nav-link__chevron" />
              </a>
              <div class="mega-menu" role="region" aria-label="GCC Services Mega Menu">
                <div class="mega-menu__grid">
                  <div>
                    <div class="mega-menu__col-title">GCC &amp; Enterprise Offerings</div>
                    <div class="mega-menu__list">
                      ${renderMegaItems(GCC_MENU, active)}
                    </div>
                  </div>
                  <div class="mega-menu__promo">
                    <div>
                      <span class="mega-menu__promo-badge">India GCC Hub</span>
                      <h4>Build to Scale. Structured to Exit.</h4>
                      <p>Launch and scale your Global Capability Center in India with legal, talent, digital, and operational excellence.</p>
                    </div>
                    <a href="gcc-services.html" class="mega-menu__promo-link">
                      Explore GCC Services &rarr;
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <div class="nav-item-has-mega" data-mega="it">
              <a href="it-infrastructure-services.html" class="nav-link ${isItActive ? "is-active" : ""}">
                <span>IT Services</span>
                <img src="assets/982478a1e824c48f.svg" alt="" class="nav-link__chevron" />
              </a>
              <div class="mega-menu" role="region" aria-label="IT Services Mega Menu">
                <div class="mega-menu__grid">
                  <div>
                    <div class="mega-menu__col-title">Technology &amp; Infrastructure</div>
                    <div class="mega-menu__list">
                      ${renderMegaItems(IT_MENU, active)}
                    </div>
                  </div>
                  <div class="mega-menu__promo">
                    <div>
                      <span class="mega-menu__promo-badge">Enterprise IT</span>
                      <h4>Resilient Infrastructure &amp; Zero-Trust Security</h4>
                      <p>From turnkey data centers to 24/7 managed operations, compliance, and hardware-software integration.</p>
                    </div>
                    <a href="it-infrastructure-services.html" class="mega-menu__promo-link">
                      Explore IT Services &rarr;
                    </a>
                  </div>
                </div>
              </div>
            </div>

            <a href="szorzo-ai.html" class="nav-link ${active === "szorzo-ai.html" ? "is-active" : ""}">Szorzo AI</a>
            <a href="products.html" class="nav-link ${active === "products.html" ? "is-active" : ""}">Products</a>
            <a href="telecom-services.html" class="nav-link ${active === "telecom-services.html" ? "is-active" : ""}">Telecom Services</a>
            <a href="about-us.html" class="nav-link ${active === "about-us.html" ? "is-active" : ""}">About Us</a>
          </div>

          <a href="contact-us.html" class="btn-pill main-nav__cta">
            <span class="btn-pill__text-wrap">
              <span class="btn-pill__text btn-pill__text--default">Get in Touch</span>
              <span class="btn-pill__text btn-pill__text--hover">Get in Touch</span>
            </span>
            <span class="btn-pill__arrow">
              <img src="assets/bc6a03eea5290efa.svg" alt="" />
            </span>
          </a>

          <button type="button" class="mobile-toggle" id="mobile-menu-open" aria-label="Open menu">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="3" y1="6" x2="21" y2="6"></line>
              <line x1="3" y1="12" x2="21" y2="12"></line>
              <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
          </button>
        </div>
      </nav>

      <div class="mobile-drawer" id="mobile-drawer" aria-hidden="true">
        <div class="mobile-drawer__head">
          <a href="index.html" class="brand-logo"><img src="assets/43394dd25ddfabc3.png" alt="SZORZO" /></a>
          <button type="button" class="mobile-drawer__close" id="mobile-menu-close" aria-label="Close menu">&times;</button>
        </div>
        <div class="mobile-nav-list">
          <a href="index.html" class="mobile-nav-link ${active === "index.html" ? "is-active" : ""}">Home</a>
          <div>
            <button type="button" class="mobile-nav-link" data-accordion="gcc" style="width:100%;border:none;cursor:pointer;font-family:inherit;">
              <span>GCC Services</span><span>+</span>
            </button>
            <div class="mobile-sub-list" id="mobile-sub-gcc">
              ${GCC_MENU.map((i) => `<a href="${i.href}">${i.title}</a>`).join("")}
            </div>
          </div>
          <div>
            <button type="button" class="mobile-nav-link" data-accordion="it" style="width:100%;border:none;cursor:pointer;font-family:inherit;">
              <span>IT Services</span><span>+</span>
            </button>
            <div class="mobile-sub-list" id="mobile-sub-it">
              ${IT_MENU.map((i) => `<a href="${i.href}">${i.title}</a>`).join("")}
            </div>
          </div>
          <a href="szorzo-ai.html" class="mobile-nav-link ${active === "szorzo-ai.html" ? "is-active" : ""}">Szorzo AI</a>
          <a href="products.html" class="mobile-nav-link ${active === "products.html" ? "is-active" : ""}">Products</a>
          <a href="telecom-services.html" class="mobile-nav-link ${active === "telecom-services.html" ? "is-active" : ""}">Telecom Services</a>
          <a href="about-us.html" class="mobile-nav-link ${active === "about-us.html" ? "is-active" : ""}">About Us</a>
        </div>
      </div>
    `;

    const megaItems = host.querySelectorAll(".nav-item-has-mega");
    megaItems.forEach((item) => {
      let closeTimer = null;
      const panel = item.querySelector(".mega-menu");
      const openMenu = () => {
        if (closeTimer) {
          clearTimeout(closeTimer);
          closeTimer = null;
        }
        megaItems.forEach((other) => {
          if (other !== item) other.classList.remove("is-open");
        });
        item.classList.add("is-open");
      };
      const scheduleClose = () => {
        if (closeTimer) clearTimeout(closeTimer);
        closeTimer = setTimeout(() => {
          item.classList.remove("is-open");
        }, 320);
      };

      item.addEventListener("mouseenter", openMenu);
      item.addEventListener("mouseleave", scheduleClose);
      panel?.addEventListener("mouseenter", openMenu);
      panel?.addEventListener("mouseleave", scheduleClose);

      const trigger = item.querySelector(":scope > .nav-link");
      trigger?.addEventListener("click", (e) => {
        if (!item.classList.contains("is-open")) {
          e.preventDefault();
          openMenu();
        }
      });
    });

    document.addEventListener("click", (e) => {
      if (!host.contains(e.target)) {
        megaItems.forEach((item) => item.classList.remove("is-open"));
      }
    });

    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") {
        megaItems.forEach((item) => item.classList.remove("is-open"));
      }
    });

    const drawer = document.getElementById("mobile-drawer");
    const openBtn = document.getElementById("mobile-menu-open");
    const closeBtn = document.getElementById("mobile-menu-close");
    if (openBtn && drawer) {
      openBtn.addEventListener("click", () => {
        drawer.classList.add("is-open");
        drawer.setAttribute("aria-hidden", "false");
      });
    }
    if (closeBtn && drawer) {
      closeBtn.addEventListener("click", () => {
        drawer.classList.remove("is-open");
        drawer.setAttribute("aria-hidden", "true");
      });
    }
    drawer?.querySelectorAll("[data-accordion]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const id = btn.getAttribute("data-accordion");
        const sub = document.getElementById(`mobile-sub-${id}`);
        sub?.classList.toggle("is-open");
      });
    });
  }

  function buildFooter() {
    const host = document.getElementById("site-footer");
    if (!host) return;
    host.className = "site-footer";
    host.innerHTML = `
      <div class="footer-watermark-top">sZORZO</div>
      <div class="footer-glow-left"></div>
      <div class="footer-glow-right"></div>

      <div class="container footer-top-grid">
        <div class="footer-brand">
          <a href="index.html" class="brand-logo"><img src="assets/43394dd25ddfabc3.png" alt="SZORZO" /></a>
          <p>Your Global Partner for Enterprise, IT and GCC Services.</p>
          <div class="social-row">
            <span>Follow us:</span>
            <div class="social-row__icons">
              <a href="#youtube" aria-label="YouTube"><img src="assets/46df1732f1126408.png" alt="YouTube" /></a>
              <a href="#instagram" aria-label="Instagram"><img src="assets/1e545559246cf673.png" alt="Instagram" /></a>
              <a href="#linkedin" aria-label="LinkedIn"><img src="assets/015a12b1a0e8b88f.png" alt="LinkedIn" /></a>
              <a href="#x" aria-label="X"><img src="assets/bb1fcd834970a42f.png" alt="X" /></a>
            </div>
          </div>
          <img src="assets/dc569eecec864ea4.png" alt="" class="footer-rhino" />
        </div>

        <div class="footer-col">
          <h4>Quick Links</h4>
          <div class="footer-links">
            <a href="about-us.html"><img src="assets/b50a511fe7053d86.svg" alt="" />About Us</a>
            <a href="contact-us.html"><img src="assets/a28e86917a5d28c8.svg" alt="" />Contact Us</a>
            <a href="szorzo-ai.html"><img src="assets/b50a511fe7053d86.svg" alt="" />SZORZO AI</a>
            <a href="products.html"><img src="assets/b50a511fe7053d86.svg" alt="" />Products</a>
            <a href="gcc-services.html"><img src="assets/b50a511fe7053d86.svg" alt="" />GCC Services</a>
            <a href="telecom-services.html"><img src="assets/b50a511fe7053d86.svg" alt="" />Telecom Services</a>
            <a href="about-us.html#careers"><img src="assets/b50a511fe7053d86.svg" alt="" />Careers</a>
            <a href="about-us.html#industries"><img src="assets/b50a511fe7053d86.svg" alt="" />Industries</a>
          </div>
        </div>

        <div class="footer-col">
          <h4>Enterprise Services</h4>
          <div class="footer-links">
            <a href="gcc-services.html"><img src="assets/b50a511fe7053d86.svg" alt="" />Enterprise Formation</a>
            <a href="enterprise-digitalization.html"><img src="assets/b50a511fe7053d86.svg" alt="" />Enterprise Digitalization</a>
            <a href="enterprise-learning-solutions.html"><img src="assets/b50a511fe7053d86.svg" alt="" />Enterprise Learning Solutions</a>
            <a href="maas.html"><img src="assets/b50a511fe7053d86.svg" alt="" />Marketing As A Service (MaaS)</a>
            <a href="organization-capacity-assessment.html"><img src="assets/b50a511fe7053d86.svg" alt="" />Organization Capacity Assessment</a>
            <a href="operation-infrastructure-offerings.html"><img src="assets/b50a511fe7053d86.svg" alt="" />Operations And HR Infrastructure Offerings</a>
            <a href="merger-and-acquisition-services.html"><img src="assets/b50a511fe7053d86.svg" alt="" />Merger And Acquisition Services</a>
          </div>
        </div>

        <div class="footer-col">
          <h4>IT Services</h4>
          <div class="footer-links">
            <a href="it-infrastructure-services.html"><img src="assets/b50a511fe7053d86.svg" alt="" />IT Infrastructure Services</a>
            <a href="data-center-design-built-maintain.html"><img src="assets/b50a511fe7053d86.svg" alt="" />Data Center - Design, Built &amp; Maintain</a>
            <a href="data-center-managed-services.html"><img src="assets/b50a511fe7053d86.svg" alt="" />Data Center - Managed Services</a>
            <a href="cyber-security-services.html"><img src="assets/b50a511fe7053d86.svg" alt="" />Cyber Security Services</a>
            <a href="certification-and-compliance.html"><img src="assets/b50a511fe7053d86.svg" alt="" />Certification &amp; Compliance</a>
            <a href="hardware-software-integration.html"><img src="assets/b50a511fe7053d86.svg" alt="" />Hardware + Software Integration</a>
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        <div class="container footer-bottom__inner">
          <div>&copy; 2026 <span style="color:var(--primary-brand);font-weight:700;">SZORZO</span> Technologies. All Rights Reserved</div>
          <div class="footer-bottom__links">
            <a href="#privacy">Privacy Policy</a>
            <span>|</span>
            <a href="#terms">Terms of Use</a>
            <span>|</span>
            <a href="#cookies">Cookie Policy</a>
          </div>
        </div>
      </div>
    `;
  }

  function initHeaderInteractions() {
    const host = document.getElementById("site-header");
    if (!host) return;
    if (!host.children.length) {
      buildHeader();
      return;
    }

    const megaItems = host.querySelectorAll(".nav-item-has-mega");
    megaItems.forEach((item) => {
      let closeTimer = null;
      const panel = item.querySelector(".mega-menu");
      const openMenu = () => {
        if (closeTimer) {
          clearTimeout(closeTimer);
          closeTimer = null;
        }
        megaItems.forEach((other) => {
          if (other !== item) other.classList.remove("is-open");
        });
        item.classList.add("is-open");
      };
      const scheduleClose = () => {
        if (closeTimer) clearTimeout(closeTimer);
        closeTimer = setTimeout(() => {
          item.classList.remove("is-open");
        }, 320);
      };

      item.addEventListener("mouseenter", openMenu);
      item.addEventListener("mouseleave", scheduleClose);
      panel?.addEventListener("mouseenter", openMenu);
      panel?.addEventListener("mouseleave", scheduleClose);

      const trigger = item.querySelector(":scope > .nav-link");
      trigger?.addEventListener("click", (e) => {
        if (!item.classList.contains("is-open")) {
          e.preventDefault();
          openMenu();
        }
      });
    });

    document.addEventListener("click", (e) => {
      if (!host.contains(e.target)) {
        megaItems.forEach((item) => item.classList.remove("is-open"));
      }
    });

    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") {
        megaItems.forEach((item) => item.classList.remove("is-open"));
      }
    });

    const drawer = document.getElementById("mobile-drawer");
    const openBtn = document.getElementById("mobile-menu-open");
    const closeBtn = document.getElementById("mobile-menu-close");
    if (openBtn && drawer) {
      openBtn.addEventListener("click", () => {
        drawer.classList.add("is-open");
        drawer.setAttribute("aria-hidden", "false");
      });
    }
    if (closeBtn && drawer) {
      closeBtn.addEventListener("click", () => {
        drawer.classList.remove("is-open");
        drawer.setAttribute("aria-hidden", "true");
      });
    }
    drawer?.querySelectorAll("[data-accordion]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const id = btn.getAttribute("data-accordion");
        const sub = document.getElementById(`mobile-sub-${id}`);
        sub?.classList.toggle("is-open");
      });
    });
  }

  document.addEventListener("DOMContentLoaded", () => {
    const headerHost = document.getElementById("site-header");
    if (headerHost && headerHost.children.length > 0) {
      initHeaderInteractions();
    } else {
      buildHeader();
    }

    const footerHost = document.getElementById("site-footer");
    if (footerHost && footerHost.children.length === 0) {
      buildFooter();
    }

    const contactForm = document.getElementById("szorzo-contact-form");
    if (contactForm && !contactForm.hasAttribute("data-laravel-submit")) {
      contactForm.addEventListener("submit", (e) => {
        e.preventDefault();
        const status = document.getElementById("form-status");
        if (status) {
          status.textContent = "Thank you! Our team will reach out to you shortly.";
          status.style.display = "block";
        }
        contactForm.reset();
      });
    }
  });
})();
