/* ==========================================================================
   LOGIKA HALAMAN ADMIN DASHBOARD (CRUD SQLITE VIA FETCH API)
   ========================================================================== */

document.addEventListener("DOMContentLoaded", () => {
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";
  const apiUrl = "../api/admin_api.php";

  const state = {
    profile: {},
    skills: [],
    projects: [],
    experiences: [],
    testimonials: [],
    messages: [],
    stats: {},
  };

  let activeModalAction = "";

  // --------------------------------------------------------------------------
  // Tema Terang / Gelap
  // --------------------------------------------------------------------------
  const savedTheme = localStorage.getItem("yn-portfolio-theme");
  if (savedTheme === "dark" || savedTheme === "light") {
    document.documentElement.setAttribute("data-theme", savedTheme);
  }

  document.getElementById("adminThemeToggle")?.addEventListener("click", () => {
    const cur = document.documentElement.getAttribute("data-theme") === "dark" ? "dark" : "light";
    const next = cur === "dark" ? "light" : "dark";
    document.documentElement.setAttribute("data-theme", next);
    localStorage.setItem("yn-portfolio-theme", next);
  });

  // --------------------------------------------------------------------------
  // Navigasi Sidebar & Mobile Menu
  // --------------------------------------------------------------------------
  const sidebar = document.getElementById("sidebar");
  const topbarTitle = document.getElementById("topbarTitle");
  const panelTitles = {
    overview: "Ringkasan Dashboard",
    messages: "Kotak Masuk Pesan",
    profile: "Profil & Biodata",
    projects: "Kelola Proyek Portofolio",
    skills: "Kelola Keahlian (Skills)",
    experiences: "Pengalaman & Pendidikan",
    testimonials: "Kelola Testimoni",
    account: "Pengaturan Akun Admin",
  };

  const switchPanel = (panelName) => {
    document.querySelectorAll(".nav-item").forEach((btn) => {
      btn.classList.toggle("active", btn.getAttribute("data-panel") === panelName);
    });
    document.querySelectorAll(".panel").forEach((sec) => {
      sec.classList.toggle("active", sec.id === `panel-${panelName}`);
    });
    if (topbarTitle) {
      topbarTitle.textContent = panelTitles[panelName] || "Dashboard";
    }
    sidebar?.classList.remove("open");
  };

  document.querySelectorAll(".nav-item").forEach((btn) => {
    btn.addEventListener("click", () => switchPanel(btn.getAttribute("data-panel")));
  });

  document.querySelectorAll("[data-goto]").forEach((btn) => {
    btn.addEventListener("click", () => switchPanel(btn.getAttribute("data-goto")));
  });

  document.getElementById("mobileMenuBtn")?.addEventListener("click", () => {
    sidebar?.classList.toggle("open");
  });

  // --------------------------------------------------------------------------
  // Toast & Helper Escape
  // --------------------------------------------------------------------------
  const toastEl = document.getElementById("toast");
  let toastTimer = null;

  const showToast = (msg, isError = false) => {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.className = isError ? "toast show error" : "toast show";
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
      toastEl.classList.remove("show");
    }, 3400);
  };

  const esc = (str) =>
    String(str ?? "")
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#39;");

  // --------------------------------------------------------------------------
  // Helper Request API
  // --------------------------------------------------------------------------
  const apiGet = async (action) => {
    const res = await fetch(`${apiUrl}?action=${encodeURIComponent(action)}`, {
      credentials: "same-origin",
    });
    if (res.status === 401) {
      window.location.href = "login.php";
      return null;
    }
    return res.json();
  };

  const apiPostJson = async (action, payload) => {
    const res = await fetch(`${apiUrl}?action=${encodeURIComponent(action)}`, {
      method: "POST",
      credentials: "same-origin",
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-Token": csrfToken,
      },
      body: JSON.stringify(payload),
    });
    if (res.status === 401) {
      window.location.href = "login.php";
      return null;
    }
    return res.json();
  };

  const apiPostForm = async (action, formData) => {
    formData.append("csrf_token", csrfToken);
    const res = await fetch(`${apiUrl}?action=${encodeURIComponent(action)}`, {
      method: "POST",
      credentials: "same-origin",
      headers: { "X-CSRF-Token": csrfToken },
      body: formData,
    });
    if (res.status === 401) {
      window.location.href = "login.php";
      return null;
    }
    return res.json();
  };

  // --------------------------------------------------------------------------
  // Muat & Render Seluruh Dashboard
  // --------------------------------------------------------------------------
  const loadDashboard = async () => {
    try {
      const json = await apiGet("dashboard");
      if (!json || !json.ok) {
        showToast(json?.message || "Gagal memuat data.", true);
        return;
      }

      Object.assign(state, json.data);
      renderStats();
      renderProfileForm();
      renderMessages();
      renderProjects();
      renderSkills();
      renderExperiences();
      renderTestimonials();
    } catch (err) {
      showToast("Tidak dapat terhubung ke server backend.", true);
    }
  };

  const renderStats = () => {
    const s = state.stats || {};
    document.getElementById("statUnread").textContent = String(s.messages_unread ?? 0);
    document.getElementById("statProjects").textContent = String(s.projects ?? 0);
    document.getElementById("statSkills").textContent = String(s.skills ?? 0);
    document.getElementById("statExperiences").textContent = String(s.experiences ?? 0);

    const badge = document.getElementById("unreadBadge");
    if (badge) {
      const count = Number(s.messages_unread ?? 0);
      badge.textContent = String(count);
      badge.classList.toggle("empty", count === 0);
    }

    const totalTag = document.getElementById("totalMessagesTag");
    if (totalTag) {
      totalTag.textContent = `${s.messages_total ?? 0} pesan`;
    }
  };

  const renderProfileForm = () => {
    const p = state.profile || {};
    const fields = [
      "full_name", "nickname", "availability_text", "hero_title", "hero_subtitle",
      "university", "faculty", "major", "location", "email", "phone", "status_text",
      "about_lead", "about_p1", "about_p2", "tools_csv",
      "linkedin_url", "instagram_url", "github_url",
    ];
    fields.forEach((f) => {
      const el = document.getElementById(`prof_${f}`);
      if (el) el.value = p[f] || "";
    });
    const preview = document.getElementById("profilePhotoPreview");
    if (preview && p.photo_path) {
      preview.src = `../${p.photo_path}`;
    }
  };

  const buildMessageCardHtml = (m) => {
    const isRead = Number(m.is_read) === 1;
    return `
      <article class="message-card ${isRead ? "" : "unread"}">
        <div class="message-top">
          <div>
            <strong>${esc(m.subject)}</strong>
            <div class="message-meta">Dari: ${esc(m.name)} (${esc(m.email)}) • ${esc(m.created_at)}</div>
          </div>
          <span class="tag ${isRead ? "tag-read" : "tag-unread"}">${isRead ? "Sudah dibaca" : "Baru"}</span>
        </div>
        <p class="message-body">${esc(m.message)}</p>
        <div class="row-actions">
          <button type="button" class="btn btn-outline btn-sm" data-toggle-msg="${m.id}" data-next-read="${isRead ? 0 : 1}">
            ${isRead ? "Tandai Belum Dibaca" : "Tandai Dibaca"}
          </button>
          <a href="mailto:${esc(m.email)}?subject=${encodeURIComponent("Re: " + m.subject)}" class="btn btn-outline btn-sm">Balas Email</a>
          <button type="button" class="btn btn-danger btn-sm" data-delete-msg="${m.id}">Hapus</button>
        </div>
      </article>
    `;
  };

  const bindMessageActions = (container) => {
    container.querySelectorAll("[data-toggle-msg]").forEach((btn) => {
      btn.addEventListener("click", async () => {
        const id = Number(btn.getAttribute("data-toggle-msg"));
        const is_read = Number(btn.getAttribute("data-next-read"));
        const res = await apiPostJson("toggle_message_read", { id, is_read });
        if (res?.ok) {
          showToast(res.message);
          loadDashboard();
        } else {
          showToast(res?.message || "Gagal memperbarui status pesan.", true);
        }
      });
    });

    container.querySelectorAll("[data-delete-msg]").forEach((btn) => {
      btn.addEventListener("click", async () => {
        if (!confirm("Yakin ingin menghapus pesan ini?")) return;
        const id = Number(btn.getAttribute("data-delete-msg"));
        const res = await apiPostJson("delete_message", { id });
        if (res?.ok) {
          showToast(res.message);
          loadDashboard();
        } else {
          showToast(res?.message || "Gagal menghapus pesan.", true);
        }
      });
    });
  };

  const renderMessages = () => {
    const overviewEl = document.getElementById("overviewMessages");
    const listEl = document.getElementById("messagesContainer");
    const msgs = state.messages || [];

    if (msgs.length === 0) {
      const empty = '<p class="empty-state">Belum ada pesan masuk dari formulir kontak.</p>';
      if (overviewEl) overviewEl.innerHTML = empty;
      if (listEl) listEl.innerHTML = empty;
      return;
    }

    if (overviewEl) {
      overviewEl.innerHTML = msgs.slice(0, 3).map(buildMessageCardHtml).join("");
      bindMessageActions(overviewEl);
    }
    if (listEl) {
      listEl.innerHTML = msgs.map(buildMessageCardHtml).join("");
      bindMessageActions(listEl);
    }
  };

  const renderProjects = () => {
    const tbody = document.getElementById("projectsTableBody");
    if (!tbody) return;
    if (!state.projects.length) {
      tbody.innerHTML = '<tr><td colspan="4" class="empty-state">Belum ada proyek.</td></tr>';
      return;
    }
    tbody.innerHTML = state.projects
      .map(
        (p) => `
      <tr>
        <td>
          <strong>${esc(p.title)}</strong>
          <div style="font-size:0.82rem;color:var(--text-soft);margin-top:3px;">${esc(p.short_desc)}</div>
        </td>
        <td><span class="tag">${esc(p.category_label)}</span></td>
        <td>${esc(p.year)}</td>
        <td>
          <div class="row-actions">
            <button type="button" class="btn btn-outline btn-sm" data-edit-project="${p.id}">Edit</button>
            <button type="button" class="btn btn-danger btn-sm" data-del-project="${p.id}">Hapus</button>
          </div>
        </td>
      </tr>
    `
      )
      .join("");

    tbody.querySelectorAll("[data-edit-project]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const item = state.projects.find((x) => Number(x.id) === Number(btn.getAttribute("data-edit-project")));
        if (item) openProjectModal(item);
      });
    });

    tbody.querySelectorAll("[data-del-project]").forEach((btn) => {
      btn.addEventListener("click", async () => {
        if (!confirm("Hapus proyek ini dari portofolio?")) return;
        const res = await apiPostJson("delete_project", { id: Number(btn.getAttribute("data-del-project")) });
        if (res?.ok) {
          showToast(res.message);
          loadDashboard();
        } else {
          showToast(res?.message || "Gagal menghapus proyek.", true);
        }
      });
    });
  };

  const renderSkills = () => {
    const tbody = document.getElementById("skillsTableBody");
    if (!tbody) return;
    if (!state.skills.length) {
      tbody.innerHTML = '<tr><td colspan="3" class="empty-state">Belum ada keahlian.</td></tr>';
      return;
    }
    tbody.innerHTML = state.skills
      .map(
        (s) => `
      <tr>
        <td><strong>${esc(s.name)}</strong></td>
        <td><span class="tag">${esc(s.percentage)}%</span></td>
        <td>
          <div class="row-actions">
            <button type="button" class="btn btn-outline btn-sm" data-edit-skill="${s.id}">Edit</button>
            <button type="button" class="btn btn-danger btn-sm" data-del-skill="${s.id}">Hapus</button>
          </div>
        </td>
      </tr>
    `
      )
      .join("");

    tbody.querySelectorAll("[data-edit-skill]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const item = state.skills.find((x) => Number(x.id) === Number(btn.getAttribute("data-edit-skill")));
        if (item) openSkillModal(item);
      });
    });

    tbody.querySelectorAll("[data-del-skill]").forEach((btn) => {
      btn.addEventListener("click", async () => {
        if (!confirm("Hapus keahlian ini?")) return;
        const res = await apiPostJson("delete_skill", { id: Number(btn.getAttribute("data-del-skill")) });
        if (res?.ok) {
          showToast(res.message);
          loadDashboard();
        } else {
          showToast(res?.message || "Gagal menghapus keahlian.", true);
        }
      });
    });
  };

  const renderExperiences = () => {
    const tbody = document.getElementById("experiencesTableBody");
    if (!tbody) return;
    if (!state.experiences.length) {
      tbody.innerHTML = '<tr><td colspan="4" class="empty-state">Belum ada data pengalaman atau pendidikan.</td></tr>';
      return;
    }
    tbody.innerHTML = state.experiences
      .map(
        (ex) => `
      <tr>
        <td><span class="tag">${ex.type === "education" ? "Pendidikan" : "Pengalaman"}</span></td>
        <td>${esc(ex.period)}</td>
        <td>
          <strong>${esc(ex.title)}</strong>
          <div style="font-size:0.82rem;color:var(--text-soft);">${esc(ex.organization)}</div>
        </td>
        <td>
          <div class="row-actions">
            <button type="button" class="btn btn-outline btn-sm" data-edit-exp="${ex.id}">Edit</button>
            <button type="button" class="btn btn-danger btn-sm" data-del-exp="${ex.id}">Hapus</button>
          </div>
        </td>
      </tr>
    `
      )
      .join("");

    tbody.querySelectorAll("[data-edit-exp]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const item = state.experiences.find((x) => Number(x.id) === Number(btn.getAttribute("data-edit-exp")));
        if (item) openExpModal(item);
      });
    });

    tbody.querySelectorAll("[data-del-exp]").forEach((btn) => {
      btn.addEventListener("click", async () => {
        if (!confirm("Hapus riwayat ini?")) return;
        const res = await apiPostJson("delete_experience", { id: Number(btn.getAttribute("data-del-exp")) });
        if (res?.ok) {
          showToast(res.message);
          loadDashboard();
        } else {
          showToast(res?.message || "Gagal menghapus riwayat.", true);
        }
      });
    });
  };

  const renderTestimonials = () => {
    const tbody = document.getElementById("testimonialsTableBody");
    if (!tbody) return;
    if (!state.testimonials.length) {
      tbody.innerHTML = '<tr><td colspan="3" class="empty-state">Belum ada testimoni.</td></tr>';
      return;
    }
    tbody.innerHTML = state.testimonials
      .map(
        (t) => `
      <tr>
        <td>
          <strong>${esc(t.author_name)}</strong>
          <div style="font-size:0.82rem;color:var(--text-soft);">${esc(t.author_role)}</div>
        </td>
        <td style="max-width:420px;">“${esc(t.quote)}”</td>
        <td>
          <div class="row-actions">
            <button type="button" class="btn btn-outline btn-sm" data-edit-testi="${t.id}">Edit</button>
            <button type="button" class="btn btn-danger btn-sm" data-del-testi="${t.id}">Hapus</button>
          </div>
        </td>
      </tr>
    `
      )
      .join("");

    tbody.querySelectorAll("[data-edit-testi]").forEach((btn) => {
      btn.addEventListener("click", () => {
        const item = state.testimonials.find((x) => Number(x.id) === Number(btn.getAttribute("data-edit-testi")));
        if (item) openTestiModal(item);
      });
    });

    tbody.querySelectorAll("[data-del-testi]").forEach((btn) => {
      btn.addEventListener("click", async () => {
        if (!confirm("Hapus testimoni ini?")) return;
        const res = await apiPostJson("delete_testimonial", { id: Number(btn.getAttribute("data-del-testi")) });
        if (res?.ok) {
          showToast(res.message);
          loadDashboard();
        } else {
          showToast(res?.message || "Gagal menghapus testimoni.", true);
        }
      });
    });
  };

  // --------------------------------------------------------------------------
  // Submit Profil & Foto
  // --------------------------------------------------------------------------
  document.getElementById("profileForm")?.addEventListener("submit", async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    const res = await apiPostForm("update_profile", formData);
    if (res?.ok) {
      showToast(res.message);
      document.getElementById("profilePhotoInput").value = "";
      loadDashboard();
    } else {
      showToast(res?.message || "Gagal menyimpan profil.", true);
    }
  });

  // --------------------------------------------------------------------------
  // Submit Pengaturan Akun / Ubah Password
  // --------------------------------------------------------------------------
  document.getElementById("accountForm")?.addEventListener("submit", async (e) => {
    e.preventDefault();
    const fd = new FormData(e.target);
    const payload = Object.fromEntries(fd.entries());
    const res = await apiPostJson("change_password", payload);
    if (res?.ok) {
      showToast(res.message);
      document.getElementById("acc_current_password").value = "";
      document.getElementById("acc_new_password").value = "";
      document.getElementById("acc_confirm_password").value = "";
    } else {
      showToast(res?.message || "Gagal mengubah pengaturan akun.", true);
    }
  });

  // --------------------------------------------------------------------------
  // Modal CRUD Umum
  // --------------------------------------------------------------------------
  const crudModal = document.getElementById("crudModal");
  const crudModalTitle = document.getElementById("crudModalTitle");
  const crudModalBody = document.getElementById("crudModalBody");
  const crudModalForm = document.getElementById("crudModalForm");

  const openModal = (title, action, bodyHtml) => {
    activeModalAction = action;
    crudModalTitle.textContent = title;
    crudModalBody.innerHTML = bodyHtml;
    crudModal.classList.add("open");
    crudModal.setAttribute("aria-hidden", "false");
  };

  const closeModal = () => {
    crudModal.classList.remove("open");
    crudModal.setAttribute("aria-hidden", "true");
    crudModalBody.innerHTML = "";
  };

  document.getElementById("crudModalClose")?.addEventListener("click", closeModal);
  document.getElementById("crudModalCancel")?.addEventListener("click", closeModal);
  crudModal?.addEventListener("click", (e) => {
    if (e.target === crudModal) closeModal();
  });

  const openProjectModal = (item = {}) => {
    const isEdit = Boolean(item.id);
    openModal(
      isEdit ? "Edit Proyek" : "Tambah Proyek Baru",
      "save_project",
      `
        <input type="hidden" name="id" value="${esc(item.id || 0)}" />
        <input type="hidden" name="existing_image" value="${esc(item.image_path || "")}" />
        <div class="field">
          <label>Judul Proyek</label>
          <input type="text" name="title" value="${esc(item.title || "")}" required />
        </div>
        <div class="form-grid-2">
          <div class="field">
            <label>Kategori Filter</label>
            <select name="category">
              <option value="web" ${item.category === "web" ? "selected" : ""}>Web</option>
              <option value="sistem" ${item.category === "sistem" ? "selected" : ""}>Sistem & Basis Data</option>
              <option value="uiux" ${item.category === "uiux" ? "selected" : ""}>UI/UX</option>
            </select>
          </div>
          <div class="field">
            <label>Tahun</label>
            <input type="text" name="year" value="${esc(item.year || new Date().getFullYear())}" required />
          </div>
        </div>
        <div class="form-grid-2">
          <div class="field">
            <label>Label Kategori</label>
            <input type="text" name="category_label" value="${esc(item.category_label || "")}" placeholder="Misal: Web Development" />
          </div>
          <div class="field">
            <label>Peran / Meta</label>
            <input type="text" name="role_meta" value="${esc(item.role_meta || "")}" placeholder="2026 • Proyek Praktikum" />
          </div>
        </div>
        <div class="field">
          <label>Deskripsi Singkat (tampil di kartu)</label>
          <textarea name="short_desc" rows="2" required>${esc(item.short_desc || "")}</textarea>
        </div>
        <div class="field">
          <label>Ringkasan & Tantangan (tampil di modal)</label>
          <textarea name="challenge" rows="2">${esc(item.challenge || "")}</textarea>
        </div>
        <div class="field">
          <label>Solusi & Hasil</label>
          <textarea name="solution" rows="2">${esc(item.solution || "")}</textarea>
        </div>
        <div class="form-grid-2">
          <div class="field">
            <label>Teknologi (pisahkan koma)</label>
            <input type="text" name="tags" value="${esc(item.tags || "HTML5, CSS3, JavaScript")}" />
          </div>
          <div class="field">
            <label>Warna Kartu (jika tanpa gambar)</label>
            <select name="theme_color">
              <option value="thumb-terracotta" ${item.theme_color === "thumb-terracotta" ? "selected" : ""}>Terracotta</option>
              <option value="thumb-sage" ${item.theme_color === "thumb-sage" ? "selected" : ""}>Sage</option>
              <option value="thumb-sand" ${item.theme_color === "thumb-sand" ? "selected" : ""}>Sand</option>
              <option value="thumb-slate" ${item.theme_color === "thumb-slate" ? "selected" : ""}>Slate</option>
              <option value="thumb-rose" ${item.theme_color === "thumb-rose" ? "selected" : ""}>Rose</option>
              <option value="thumb-olive" ${item.theme_color === "thumb-olive" ? "selected" : ""}>Olive</option>
            </select>
          </div>
        </div>
        <div class="form-grid-2">
          <div class="field">
            <label>Upload Gambar Proyek (Opsional)</label>
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" />
          </div>
          <div class="field">
            <label>Link Demo / GitHub (Opsional)</label>
            <input type="url" name="demo_url" value="${esc(item.demo_url || "")}" placeholder="https://github.com/..." />
          </div>
        </div>
      `
    );
  };

  const openSkillModal = (item = {}) => {
    openModal(
      item.id ? "Edit Keahlian" : "Tambah Keahlian Baru",
      "save_skill",
      `
        <input type="hidden" name="id" value="${esc(item.id || 0)}" />
        <div class="field">
          <label>Nama Keahlian</label>
          <input type="text" name="name" value="${esc(item.name || "")}" placeholder="Misal: Python & Analisis Data" required />
        </div>
        <div class="field">
          <label>Tingkat Penguasaan (1 - 100%)</label>
          <input type="number" name="percentage" min="1" max="100" value="${esc(item.percentage || 80)}" required />
        </div>
      `
    );
  };

  const openExpModal = (item = {}) => {
    openModal(
      item.id ? "Edit Riwayat" : "Tambah Pengalaman / Pendidikan",
      "save_experience",
      `
        <input type="hidden" name="id" value="${esc(item.id || 0)}" />
        <div class="form-grid-2">
          <div class="field">
            <label>Kategori</label>
            <select name="type">
              <option value="experience" ${item.type !== "education" ? "selected" : ""}>Pengalaman & Aktivitas</option>
              <option value="education" ${item.type === "education" ? "selected" : ""}>Pendidikan & Pelatihan</option>
            </select>
          </div>
          <div class="field">
            <label>Periode</label>
            <input type="text" name="period" value="${esc(item.period || "")}" placeholder="2024 — Sekarang" required />
          </div>
        </div>
        <div class="field">
          <label>Judul / Peran / Jenjang</label>
          <input type="text" name="title" value="${esc(item.title || "")}" required />
        </div>
        <div class="field">
          <label>Instansi / Organisasi / Kampus</label>
          <input type="text" name="organization" value="${esc(item.organization || "")}" required />
        </div>
        <div class="field">
          <label>Deskripsi</label>
          <textarea name="description" rows="3">${esc(item.description || "")}</textarea>
        </div>
      `
    );
  };

  const openTestiModal = (item = {}) => {
    openModal(
      item.id ? "Edit Testimoni" : "Tambah Testimoni Baru",
      "save_testimonial",
      `
        <input type="hidden" name="id" value="${esc(item.id || 0)}" />
        <div class="form-grid-2">
          <div class="field">
            <label>Nama Pemberi</label>
            <input type="text" name="author_name" value="${esc(item.author_name || "")}" required />
          </div>
          <div class="field">
            <label>Peran / Hubungan</label>
            <input type="text" name="author_role" value="${esc(item.author_role || "")}" placeholder="Rekan Tim Proyek Kuliah" />
          </div>
        </div>
        <div class="field">
          <label>Kutipan Testimoni</label>
          <textarea name="quote" rows="3" required>${esc(item.quote || "")}</textarea>
        </div>
      `
    );
  };

  document.getElementById("addProjectBtn")?.addEventListener("click", () => openProjectModal());
  document.getElementById("addSkillBtn")?.addEventListener("click", () => openSkillModal());
  document.getElementById("addExpBtn")?.addEventListener("click", () => openExpModal());
  document.getElementById("addTestiBtn")?.addEventListener("click", () => openTestiModal());

  crudModalForm?.addEventListener("submit", async (e) => {
    e.preventDefault();
    const fd = new FormData(crudModalForm);
    const res = await apiPostForm(activeModalAction, fd);
    if (res?.ok) {
      showToast(res.message);
      closeModal();
      loadDashboard();
    } else {
      showToast(res?.message || "Gagal menyimpan data.", true);
    }
  });

  // Muat data awal
  loadDashboard();
});
