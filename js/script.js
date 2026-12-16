/* ==========================================================================
   YULIA NURITNASARI — INTERAKTIVITAS PORTOFOLIO + INTEGRASI BACKEND SQLITE
   ========================================================================== */

document.addEventListener("DOMContentLoaded", () => {
  const htmlEl = document.documentElement;
  const header = document.getElementById("header");
  const themeToggle = document.getElementById("themeToggle");
  const menuToggle = document.getElementById("menuToggle");
  const mobileNav = document.getElementById("mobileNav");
  const backToTop = document.getElementById("backToTop");
  const printCvBtn = document.getElementById("printCvBtn");
  const currentYearEl = document.getElementById("currentYear");

  const esc = (str) =>
    String(str ?? "")
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#39;");

  // --------------------------------------------------------------------------
  // 1. Tahun Dinamis di Footer
  // --------------------------------------------------------------------------
  if (currentYearEl) {
    currentYearEl.textContent = String(new Date().getFullYear());
  }

  // --------------------------------------------------------------------------
  // 2. Mode Terang / Gelap (LocalStorage)
  // --------------------------------------------------------------------------
  const savedTheme = localStorage.getItem("yn-portfolio-theme");
  if (savedTheme === "dark" || savedTheme === "light") {
    htmlEl.setAttribute("data-theme", savedTheme);
  }

  if (themeToggle) {
    themeToggle.addEventListener("click", () => {
      const current = htmlEl.getAttribute("data-theme") === "dark" ? "dark" : "light";
      const next = current === "dark" ? "light" : "dark";
      htmlEl.setAttribute("data-theme", next);
      localStorage.setItem("yn-portfolio-theme", next);
    });
  }

  // --------------------------------------------------------------------------
  // 3. Menu Navigasi Mobile
  // --------------------------------------------------------------------------
  if (menuToggle && mobileNav) {
    const closeMobileMenu = () => {
      menuToggle.classList.remove("open");
      mobileNav.classList.remove("open");
      menuToggle.setAttribute("aria-expanded", "false");
    };

    menuToggle.addEventListener("click", () => {
      const isOpen = mobileNav.classList.toggle("open");
      menuToggle.classList.toggle("open", isOpen);
      menuToggle.setAttribute("aria-expanded", String(isOpen));
    });

    mobileNav.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", closeMobileMenu);
    });
  }

  // --------------------------------------------------------------------------
  // 4. Efek Scroll Header, Tombol Kembali ke Atas & Link Aktif
  // --------------------------------------------------------------------------
  const navLinks = document.querySelectorAll(".nav-desktop .nav-link");
  const sections = document.querySelectorAll("main section[id]");

  const handleScroll = () => {
    const scrollY = window.scrollY;

    if (header) {
      header.classList.toggle("scrolled", scrollY > 18);
    }

    if (backToTop) {
      backToTop.classList.toggle("visible", scrollY > 420);
    }

    let activeId = "";
    sections.forEach((sec) => {
      const top = sec.offsetTop - 130;
      const bottom = top + sec.offsetHeight;
      if (scrollY >= top && scrollY < bottom) {
        activeId = sec.getAttribute("id") || "";
      }
    });

    navLinks.forEach((link) => {
      const target = link.getAttribute("href")?.replace("#", "");
      link.classList.toggle("active", target === activeId);
    });
  };

  window.addEventListener("scroll", handleScroll, { passive: true });
  handleScroll();

  if (backToTop) {
    backToTop.addEventListener("click", () => {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  }

  // --------------------------------------------------------------------------
  // 5. Tombol Cetak / Simpan PDF
  // --------------------------------------------------------------------------
  if (printCvBtn) {
    printCvBtn.addEventListener("click", () => {
      window.print();
    });
  }

  // --------------------------------------------------------------------------
  // 6. Animasi Scroll Reveal & Bar Keahlian
  // --------------------------------------------------------------------------
  const observeAnimations = () => {
    const revealElements = document.querySelectorAll(".reveal:not(.is-visible)");
    const skillFills = document.querySelectorAll(".skill-fill");

    if ("IntersectionObserver" in window) {
      const revealObserver = new IntersectionObserver(
        (entries, observer) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              entry.target.classList.add("is-visible");
              observer.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.1, rootMargin: "0px 0px -20px 0px" }
      );

      revealElements.forEach((el) => revealObserver.observe(el));

      const skillObserver = new IntersectionObserver(
        (entries, observer) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              const width = entry.target.getAttribute("data-width") || "0";
              entry.target.style.width = `${width}%`;
              observer.unobserve(entry.target);
            }
          });
        },
        { threshold: 0.2 }
      );

      skillFills.forEach((bar) => skillObserver.observe(bar));
    } else {
      revealElements.forEach((el) => el.classList.add("is-visible"));
      skillFills.forEach((bar) => {
        bar.style.width = `${bar.getAttribute("data-width") || "0"}%`;
      });
    }
  };

  observeAnimations();

  // --------------------------------------------------------------------------
  // 7. Data Proyek Default (Fallback jika dibuka tanpa PHP Server) & Modal
  // --------------------------------------------------------------------------
  let projectDetailsMap = {
    "1": {
      category: "Web Development",
      title: "Web Manajemen Jadwal Kuliah & Tugas",
      meta: "2026 • Proyek Mandiri / Praktikum Web",
      challenge:
        "Mahasiswa sering kesulitan memantau jadwal kelas, praktikum laboratorium, serta tenggat pengumpulan tugas dari beberapa mata kuliah sekaligus.",
      solution:
        "Membangun aplikasi web ringan berbasis HTML5, CSS3, dan JavaScript dengan fitur daftar jadwal mingguan, penanda prioritas tugas, serta penyimpanan lokal agar praktis diakses dari laptop maupun ponsel.",
      tags: ["HTML5", "CSS3", "JavaScript", "Responsive Web"],
      demo_url: "",
    },
    "2": {
      category: "UI/UX Design",
      title: "Prototipe Aplikasi Informasi Kampus",
      meta: "2026 • UI/UX Designer (Proyek IMK)",
      challenge:
        "Mahasiswa baru kerap bingung mencari informasi ruang kuliah, pengumuman fakultas, serta jadwal kegiatan UKM yang tersebar di berbagai kanal.",
      solution:
        "Merancang prototipe aplikasi mobile yang bersih dengan navigasi berbasis kartu, pencarian cepat gedung kampus, serta notifikasi pengumuman akademik yang terstruktur.",
      tags: ["Figma", "Wireframing", "Mobile UI", "User Flow"],
      demo_url: "",
    },
    "3": {
      category: "Sistem & Basis Data",
      title: "Sistem Inventaris Laboratorium Komputer",
      meta: "2025 • Pengembang Sistem & Database",
      challenge:
        "Pencatatan peminjaman perangkat dan kondisi komputer laboratorium yang masih manual rentan menyebabkan data tidak sinkron dan sulit ditelusuri.",
      solution:
        "Merancang skema relasional database serta antarmuka web CRUD berbasis PHP untuk mendata perangkat, status peminjaman, hingga riwayat perawatan laboratorium secara terpusat.",
      tags: ["PHP", "MySQL", "SQLite", "CRUD", "Basis Data"],
      demo_url: "",
    },
    "4": {
      category: "Web Development",
      title: "Portal Pendaftaran Seminar Teknologi Kampus",
      meta: "2025 • Front-End Developer",
      challenge:
        "Informasi jadwal acara, profil narasumber, dan formulir pendaftaran seminar sebelumnya tersebar di berbagai pesan singkat sehingga menyulitkan peserta.",
      solution:
        "Membangun satu halaman portal informasi terpusat dengan tampilan jadwal interaktif, profil pembicara, bagian FAQ, dan formulir registrasi yang ramah seluler.",
      tags: ["HTML5", "CSS3", "JavaScript", "Aksesibilitas Web"],
      demo_url: "",
    },
    "5": {
      category: "UI/UX Design",
      title: "Redesign Dashboard E-Learning Mahasiswa",
      meta: "2025 • UI/UX Designer",
      challenge:
        "Mahasiswa sering melewatkan tenggat kuis dan tugas karena hierarki informasi pada dashboard kelas daring kurang menonjolkan prioritas mingguan.",
      solution:
        "Menata ulang struktur tata letak dengan fokus pada progres mata kuliah, kartu tugas mendekati tenggat, serta ringkasan absensi yang langsung terlihat saat masuk.",
      tags: ["UI Redesign", "Figma", "IMK", "Prototyping"],
      demo_url: "",
    },
    "6": {
      category: "Sistem & Pemrograman",
      title: "Aplikasi Pencatatan Penjualan UMKM",
      meta: "2024 • Proyek Pemrograman Terstruktur",
      challenge:
        "Pelaku usaha kecil membutuhkan alat sederhana untuk mencatat transaksi harian, menghitung total otomatis, dan memantau sisa stok barang.",
      solution:
        "Mengembangkan aplikasi pencatatan transaksi dengan penerapan struktur data dan logika pemrograman terstruktur yang menghasilkan rekap laporan penjualan harian secara cepat.",
      tags: ["C++", "Python", "Algoritma", "Struktur Data"],
      demo_url: "",
    },
  };

  const modal = document.getElementById("projectModal");
  const modalClose = document.getElementById("modalClose");
  const modalDismissBtn = document.getElementById("modalDismissBtn");
  const modalContactBtn = document.getElementById("modalContactBtn");
  const modalDemoBtn = document.getElementById("modalDemoBtn");
  const modalCategory = document.getElementById("modalCategory");
  const modalTitle = document.getElementById("modalTitle");
  const modalMeta = document.getElementById("modalMeta");
  const modalChallenge = document.getElementById("modalChallenge");
  const modalSolution = document.getElementById("modalSolution");
  const modalTags = document.getElementById("modalTags");
  const senderSubject = document.getElementById("senderSubject");

  let activeProjectTitle = "";
  let currentFilter = "all";

  const openModal = (projectId) => {
    const data = projectDetailsMap[String(projectId)];
    if (!data || !modal) return;

    activeProjectTitle = data.title;
    modalCategory.textContent = data.category;
    modalTitle.textContent = data.title;
    modalMeta.textContent = data.meta;
    modalChallenge.textContent = data.challenge;
    modalSolution.textContent = data.solution;

    modalTags.innerHTML = "";
    (data.tags || []).forEach((tag) => {
      const clean = tag.trim();
      if (!clean) return;
      const span = document.createElement("span");
      span.textContent = clean;
      modalTags.appendChild(span);
    });

    if (modalDemoBtn) {
      if (data.demo_url) {
        modalDemoBtn.href = data.demo_url;
        modalDemoBtn.style.display = "inline-flex";
      } else {
        modalDemoBtn.style.display = "none";
      }
    }

    modal.classList.add("open");
    modal.setAttribute("aria-hidden", "false");
    document.body.style.overflow = "hidden";
  };

  const closeModal = () => {
    if (!modal) return;
    modal.classList.remove("open");
    modal.setAttribute("aria-hidden", "true");
    document.body.style.overflow = "";
  };

  const bindProjectCards = () => {
    document.querySelectorAll(".project-card").forEach((card) => {
      const id = card.getAttribute("data-project-id");
      card.addEventListener("click", () => openModal(id));
      card.addEventListener("keydown", (event) => {
        if (event.key === "Enter" || event.key === " ") {
          event.preventDefault();
          openModal(id);
        }
      });
    });
  };

  const applyFilter = (selected) => {
    currentFilter = selected;
    document.querySelectorAll(".project-card").forEach((card) => {
      const category = card.getAttribute("data-category");
      const shouldShow = selected === "all" || category === selected;
      card.classList.toggle("hidden", !shouldShow);
    });
  };

  const filterButtons = document.querySelectorAll(".filter-btn");
  filterButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const selected = btn.getAttribute("data-filter") || "all";
      filterButtons.forEach((b) => {
        b.classList.remove("active");
        b.setAttribute("aria-selected", "false");
      });
      btn.classList.add("active");
      btn.setAttribute("aria-selected", "true");
      applyFilter(selected);
    });
  });

  bindProjectCards();

  if (modalClose) modalClose.addEventListener("click", closeModal);
  if (modalDismissBtn) modalDismissBtn.addEventListener("click", closeModal);

  if (modalContactBtn) {
    modalContactBtn.addEventListener("click", () => {
      closeModal();
      if (senderSubject && activeProjectTitle) {
        senderSubject.value = `Diskusi proyek serupa: ${activeProjectTitle}`;
      }
    });
  }

  if (modal) {
    modal.addEventListener("click", (event) => {
      if (event.target === modal) closeModal();
    });
  }

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && modal && modal.classList.contains("open")) {
      closeModal();
    }
  });

  // --------------------------------------------------------------------------
  // 8. Sinkronisasi Data Dinamis dari Backend PHP + SQLite (api/portfolio.php)
  // --------------------------------------------------------------------------
  const buildMockupHtml = (category) => {
    if (category === "uiux") {
      return `
        <div class="mockup-mobile-wrap">
          <div class="mockup-phone">
            <div class="phone-notch"></div>
            <div class="phone-card"></div>
            <div class="phone-rows"><span></span><span></span></div>
          </div>
        </div>
      `;
    }
    if (category === "sistem") {
      return `
        <div class="mockup-brand">
          <div class="brand-circle">DB</div>
          <div class="brand-palette">
            <span style="background:#b85d43"></span>
            <span style="background:#4a6b5d"></span>
            <span style="background:#2b2623"></span>
          </div>
        </div>
      `;
    }
    return `
      <div class="mockup-window">
        <div class="mockup-bar"><span></span><span></span><span></span></div>
        <div class="mockup-body">
          <div class="mockup-line lg"></div>
          <div class="mockup-line md"></div>
          <div class="mockup-blocks"><div></div><div></div></div>
        </div>
      </div>
    `;
  };

  const setText = (id, value) => {
    const el = document.getElementById(id);
    if (el && value) el.textContent = value;
  };

  const hydrateFromBackend = async () => {
    if (window.location.protocol === "file:") return;

    try {
      const res = await fetch("api/portfolio.php", { cache: "no-store" });
      if (!res.ok) return;
      const json = await res.json();
      if (!json?.ok || !json.data) return;

      const { profile, skills, projects, experiences, educations, testimonials } = json.data;

      // Hydrate Profil
      if (profile && profile.full_name) {
        setText("heroAvailability", profile.availability_text);
        setText("heroName", profile.full_name);
        setText("heroTitleText", profile.hero_title);
        setText("heroSubtitle", profile.hero_subtitle);

        const img = document.getElementById("heroPortraitImg");
        if (img && profile.photo_path) {
          img.src = profile.photo_path;
        }

        setText("aboutLead", profile.about_lead);
        setText("aboutP1", profile.about_p1);
        setText("aboutP2", profile.about_p2);

        setText(
          "profCardName",
          profile.nickname ? `${profile.full_name} (${profile.nickname})` : profile.full_name
        );
        setText("profCardUniv", profile.university);
        setText("profCardFaculty", profile.faculty);
        setText("profCardMajor", profile.major);
        setText("profCardLocation", profile.location);
        setText("profCardStatus", profile.status_text);

        const profEmail = document.getElementById("profCardEmail");
        if (profEmail && profile.email) {
          profEmail.textContent = profile.email;
          profEmail.href = `mailto:${profile.email}`;
        }

        const cEmailLink = document.getElementById("contactEmailLink");
        const cEmailText = document.getElementById("contactEmailText");
        if (cEmailLink && cEmailText && profile.email) {
          cEmailLink.href = `mailto:${profile.email}`;
          cEmailText.textContent = profile.email;
        }

        const cPhoneLink = document.getElementById("contactPhoneLink");
        const cPhoneText = document.getElementById("contactPhoneText");
        if (cPhoneLink && cPhoneText && profile.phone) {
          const digits = profile.phone.replace(/[^+\d]/g, "");
          cPhoneLink.href = `tel:${digits}`;
          cPhoneText.textContent = profile.phone;
        }

        setText("contactLocationText", profile.location);

        const setLink = (id, url) => {
          const el = document.getElementById(id);
          if (el && url) el.href = url;
        };
        setLink("socialLinkedin", profile.linkedin_url);
        setLink("socialInstagram", profile.instagram_url);
        setLink("socialGithub", profile.github_url);

        const toolsCloud = document.getElementById("toolsCloud");
        if (toolsCloud && profile.tools_csv) {
          const tools = profile.tools_csv
            .split(",")
            .map((t) => t.trim())
            .filter(Boolean);
          if (tools.length) {
            toolsCloud.innerHTML = tools
              .map((t) => `<span class="tool-pill">${esc(t)}</span>`)
              .join("");
          }
        }
      }

      // Hydrate Skills
      const skillsList = document.getElementById("skillsBarsList");
      if (skillsList && Array.isArray(skills) && skills.length > 0) {
        skillsList.innerHTML = skills
          .map(
            (s) => `
          <div class="skill-bar-item">
            <div class="skill-bar-head">
              <span>${esc(s.name)}</span>
              <span>${esc(s.percentage)}%</span>
            </div>
            <div class="skill-track">
              <div class="skill-fill" data-width="${esc(s.percentage)}"></div>
            </div>
          </div>
        `
          )
          .join("");
      }

      // Hydrate Projects
      const portfolioGrid = document.getElementById("portfolioGrid");
      if (portfolioGrid && Array.isArray(projects) && projects.length > 0) {
        const nextMap = {};
        portfolioGrid.innerHTML = projects
          .map((p) => {
            nextMap[String(p.id)] = {
              category: p.category_label,
              title: p.title,
              meta: p.role_meta,
              challenge: p.challenge,
              solution: p.solution,
              tags: String(p.tags || "")
                .split(",")
                .map((x) => x.trim())
                .filter(Boolean),
              demo_url: p.demo_url || "",
            };

            const hasImage = Boolean(p.image_path);
            const thumbInner = hasImage
              ? `<img src="${esc(p.image_path)}" alt="${esc(p.title)}" class="project-thumb-img" />`
              : buildMockupHtml(p.category);

            return `
              <article class="project-card reveal is-visible" data-category="${esc(p.category)}" data-project-id="${esc(p.id)}" tabindex="0">
                <div class="project-thumb ${esc(p.theme_color || "thumb-terracotta")} ${hasImage ? "has-image" : ""}">
                  ${thumbInner}
                  <span class="project-year">${esc(p.year)}</span>
                </div>
                <div class="project-info">
                  <span class="project-cat">${esc(p.category_label)}</span>
                  <h3>${esc(p.title)}</h3>
                  <p>${esc(p.short_desc)}</p>
                  <span class="project-link-text">Lihat detail studi kasus →</span>
                </div>
              </article>
            `;
          })
          .join("");

        projectDetailsMap = nextMap;
        bindProjectCards();
        applyFilter(currentFilter);
      }

      // Hydrate Experiences & Educations
      const renderTimeline = (containerId, rows) => {
        const container = document.getElementById(containerId);
        if (!container || !Array.isArray(rows) || rows.length === 0) return;
        container.innerHTML = rows
          .map(
            (r) => `
          <article class="timeline-item">
            <span class="timeline-period">${esc(r.period)}</span>
            <h4>${esc(r.title)}</h4>
            <p class="timeline-org">${esc(r.organization)}</p>
            <p>${esc(r.description)}</p>
          </article>
        `
          )
          .join("");
      };
      renderTimeline("experienceList", experiences);
      renderTimeline("educationList", educations);

      // Hydrate Testimonials
      const testiGrid = document.getElementById("testimonialsGrid");
      if (testiGrid && Array.isArray(testimonials) && testimonials.length > 0) {
        testiGrid.innerHTML = testimonials
          .map(
            (t) => `
          <blockquote class="testimonial-card reveal is-visible">
            <p>“${esc(t.quote)}”</p>
            <footer>
              <strong>${esc(t.author_name)}</strong>
              <span>${esc(t.author_role)}</span>
            </footer>
          </blockquote>
        `
          )
          .join("");
      }

      observeAnimations();
    } catch (err) {
      // Fallback diam-diam ke konten HTML statis jika dibuka tanpa server PHP
    }
  };

  hydrateFromBackend();

  // --------------------------------------------------------------------------
  // 9. Pengiriman Formulir Kontak ke Backend SQLite (api/contact.php)
  // --------------------------------------------------------------------------
  const contactForm = document.getElementById("contactForm");
  const formStatus = document.getElementById("formStatus");

  if (contactForm && formStatus) {
    contactForm.addEventListener("submit", async (event) => {
      event.preventDefault();

      const name = document.getElementById("senderName").value.trim();
      const email = document.getElementById("senderEmail").value.trim();
      const subject = document.getElementById("senderSubject").value.trim();
      const message = document.getElementById("senderMessage").value.trim();

      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      if (!name || !email || !subject || !message) {
        formStatus.textContent = "Mohon lengkapi semua kolom sebelum mengirim pesan.";
        formStatus.className = "form-status error";
        return;
      }

      if (!emailRegex.test(email)) {
        formStatus.textContent = "Mohon masukkan alamat email yang valid.";
        formStatus.className = "form-status error";
        return;
      }

      const submitBtn = contactForm.querySelector('button[type="submit"]');
      if (submitBtn) submitBtn.disabled = true;
      formStatus.textContent = "Mengirim pesan...";
      formStatus.className = "form-status";

      try {
        const res = await fetch("api/contact.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ name, email, subject, message }),
        });

        const json = await res.json();
        if (res.ok && json.ok) {
          formStatus.textContent = json.message;
          formStatus.className = "form-status success";
          contactForm.reset();
        } else {
          formStatus.textContent = json.message || "Gagal mengirim pesan.";
          formStatus.className = "form-status error";
        }
      } catch (err) {
        formStatus.textContent =
          "Backend PHP belum aktif. Jalankan server lokal (php -S localhost:8000 router.php) agar pesan tersimpan ke SQLite.";
        formStatus.className = "form-status error";
      } finally {
        if (submitBtn) submitBtn.disabled = false;
      }
    });
  }
});
