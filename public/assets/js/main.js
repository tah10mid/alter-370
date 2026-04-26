/* =========================================================
   main.js — minimal vanilla helpers.
   - mobile nav toggle
   - tag input component
   - modal open/close
   - simple form validation hooks
   ========================================================= */

(function () {
  "use strict";

  // -------- Mobile nav toggle ----------
  const navToggle = document.querySelector(".nav-toggle");
  const navLinks = document.querySelector(".nav-links");
  if (navToggle && navLinks) {
    navToggle.addEventListener("click", () => {
      navLinks.classList.toggle("open");
      const expanded = navLinks.classList.contains("open");
      navToggle.setAttribute("aria-expanded", expanded);
    });
  }

  // -------- Tag input component ----------
  // Markup contract:
  //   <div class="tag-input" data-tag-input data-name="skills">
  //     <span class="tag tag-removable">JS<button class="tag-x">×</button></span>
  //     ...existing tags...
  //     <input type="text" placeholder="Add a skill...">
  //     <input type="hidden" name="skills" value="JS,Python">
  //   </div>
  document.querySelectorAll("[data-tag-input]").forEach(initTagInput);

  function initTagInput(root) {
    const input  = root.querySelector('input[type="text"]');
    const hidden = root.querySelector('input[type="hidden"]');
    if (!input || !hidden) return;

    const sync = () => {
      const tags = [...root.querySelectorAll(".tag")].map((t) =>
        t.firstChild.textContent.trim()
      );
      hidden.value = tags.join(",");
    };

    const addTag = (raw) => {
      const value = raw.trim().replace(/,+$/, "");
      if (!value) return;
      const existing = [...root.querySelectorAll(".tag")].map((t) =>
        t.firstChild.textContent.trim().toLowerCase()
      );
      if (existing.includes(value.toLowerCase())) return;

      const span = document.createElement("span");
      span.className = "tag tag-removable";
      span.appendChild(document.createTextNode(value));
      const x = document.createElement("button");
      x.type = "button";
      x.className = "tag-x";
      x.setAttribute("aria-label", "Remove " + value);
      x.textContent = "×";
      x.addEventListener("click", () => {
        span.remove();
        sync();
      });
      span.appendChild(x);
      root.insertBefore(span, input);
      sync();
    };

    // Wire existing tags' close buttons
    root.querySelectorAll(".tag-x").forEach((x) => {
      x.addEventListener("click", () => {
        x.parentElement.remove();
        sync();
      });
    });

    input.addEventListener("keydown", (e) => {
      if (e.key === "Enter" || e.key === ",") {
        e.preventDefault();
        addTag(input.value);
        input.value = "";
      } else if (e.key === "Backspace" && input.value === "") {
        const last = root.querySelectorAll(".tag");
        if (last.length) {
          last[last.length - 1].remove();
          sync();
        }
      }
    });

    input.addEventListener("blur", () => {
      if (input.value.trim()) {
        addTag(input.value);
        input.value = "";
      }
    });

    root.addEventListener("click", (e) => {
      if (e.target === root) input.focus();
    });

    sync();
  }

  // -------- Modal open / close ----------
  document.querySelectorAll("[data-modal-open]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const id = btn.getAttribute("data-modal-open");
      const m = document.getElementById(id);
      if (m) m.classList.add("open");
    });
  });

  document.querySelectorAll("[data-modal-close]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const m = btn.closest(".modal-backdrop");
      if (m) m.classList.remove("open");
    });
  });

  document.querySelectorAll(".modal-backdrop").forEach((bd) => {
    bd.addEventListener("click", (e) => {
      if (e.target === bd) bd.classList.remove("open");
    });
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      document
        .querySelectorAll(".modal-backdrop.open")
        .forEach((m) => m.classList.remove("open"));
    }
  });

  // -------- Tabs ----------
  document.querySelectorAll("[data-tabs]").forEach((root) => {
    const tabs = [...root.querySelectorAll(".tab")];
    const panels = [...root.querySelectorAll("[data-tab-panel]")];
    tabs.forEach((tab) => {
      tab.addEventListener("click", () => {
        const target = tab.getAttribute("data-tab");
        tabs.forEach((t) => t.classList.toggle("active", t === tab));
        panels.forEach((p) => {
          p.style.display =
            p.getAttribute("data-tab-panel") === target ? "" : "none";
        });
      });
    });
  });

  // -------- Role toggle on register page ----------
  // When a role radio toggles, show / hide role-specific fieldsets.
  document.querySelectorAll('input[name="role"]').forEach((radio) => {
    radio.addEventListener("change", () => {
      const role = radio.value;
      document.querySelectorAll("[data-role-fields]").forEach((el) => {
        el.style.display =
          el.getAttribute("data-role-fields") === role ? "" : "none";
      });
    });
  });

  // -------- Profile edit / view toggle ----------
  const profileEditBtn = document.querySelector("[data-profile-edit]");
  const profileView = document.querySelector("[data-profile-view]");
  const profileForm = document.querySelector("[data-profile-form]");
  const profileCancel = document.querySelector("[data-profile-cancel]");
  if (profileEditBtn && profileView && profileForm) {
    profileEditBtn.addEventListener("click", () => {
      profileView.style.display = "none";
      profileForm.style.display = "";
    });
  }
  if (profileCancel && profileView && profileForm) {
    profileCancel.addEventListener("click", () => {
      profileForm.style.display = "none";
      profileView.style.display = "";
    });
  }

  // -------- Simple required-field validation ----------
  document.querySelectorAll("form[data-validate]").forEach((form) => {
    form.addEventListener("submit", (e) => {
      let firstInvalid = null;
      form.querySelectorAll("[required]").forEach((field) => {
        const ok =
          field.type === "checkbox"
            ? field.checked
            : String(field.value || "").trim().length > 0;
        field.classList.toggle("error", !ok);
        if (!ok && !firstInvalid) firstInvalid = field;
      });
      // Email pattern check
      form.querySelectorAll('input[type="email"]').forEach((field) => {
        const v = String(field.value || "").trim();
        if (v && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) {
          field.classList.add("error");
          if (!firstInvalid) firstInvalid = field;
        }
      });
      // Password match (data-match-password)
      const matchField = form.querySelector("[data-match-password]");
      if (matchField) {
        const target = form.querySelector(
          matchField.getAttribute("data-match-password")
        );
        if (target && matchField.value !== target.value) {
          matchField.classList.add("error");
          if (!firstInvalid) firstInvalid = matchField;
        }
      }
      if (firstInvalid) {
        e.preventDefault();
        firstInvalid.focus();
      }
    });
    // Clear error on input
    form.addEventListener("input", (e) => {
      if (e.target.classList && e.target.classList.contains("error")) {
        e.target.classList.remove("error");
      }
    });
  });

  // -------- Auto-grow textarea ----------
  document.querySelectorAll("textarea[data-autogrow]").forEach((ta) => {
    const grow = () => {
      ta.style.height = "auto";
      ta.style.height = ta.scrollHeight + "px";
    };
    ta.addEventListener("input", grow);
    grow();
  });
})();
