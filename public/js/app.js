(() => {
  "use strict";

  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

  const fmtZar = (n) =>
    new Intl.NumberFormat("en-ZA", {
      style: "currency",
      currency: "ZAR",
      maximumFractionDigits: 0,
    }).format(Number(n || 0));

  const page = document.body?.dataset?.page || "unknown";

  /* =========================================================
     Storage Keys + Shared Helpers
  ========================================================= */
  const STORE = {
    listings: "pozifynda:listings:v2",
    saved: "pozifynda:saved:listings:v1",
    role: "pozifynda:role:v1",
    profile: "pozifynda:profile:v1",
    notifications: "pozifynda:notifs:v1",
  };

  function readJSON(key, fallback = null) {
    try {
      const raw = localStorage.getItem(key);
      if (!raw) return fallback;
      return JSON.parse(raw);
    } catch (err) {
      console.warn("readJSON failed:", key, err);
      return fallback;
    }
  }

  function writeJSON(key, value) {
    try {
      localStorage.setItem(key, JSON.stringify(value));
    } catch (err) {
      console.warn("writeJSON failed:", key, err);
    }
  }

  function uid(prefix = "id") {
    return (
      prefix +
      "_" +
      Date.now().toString(36) +
      "_" +
      Math.random().toString(36).slice(2, 8)
    );
  }

  function esc(str) {
    return String(str ?? "")
      .replaceAll("&", "&amp;")
      .replaceAll("<", "&lt;")
      .replaceAll(">", "&gt;")
      .replaceAll('"', "&quot;")
      .replaceAll("'", "&#039;");
  }

  /* -------------------------
     Toast notification system
  ------------------------- */
  function toast(msg, type = "info", duration = 3000) {
    let container = $("#toast-container");
    if (!container) {
      container = document.createElement("div");
      container.id = "toast-container";
      container.style.cssText = [
        "position:fixed",
        "bottom:24px",
        "right:24px",
        "z-index:9999",
        "display:flex",
        "flex-direction:column",
        "gap:10px",
        "pointer-events:none",
      ].join(";");
      document.body.appendChild(container);
    }

    const el = document.createElement("div");
    const icon = type === "success" ? "fa-circle-check"
               : type === "error"   ? "fa-circle-xmark"
               : type === "warn"    ? "fa-triangle-exclamation"
               :                      "fa-circle-info";
    const color = type === "success" ? "var(--good)"
                : type === "error"   ? "var(--danger)"
                : type === "warn"    ? "var(--warn)"
                :                      "var(--accent)";

    el.style.cssText = [
      "background:#fff",
      "border:1px solid var(--border)",
      "border-radius:14px",
      "box-shadow:var(--shadow)",
      "padding:12px 16px",
      "display:flex",
      "align-items:center",
      "gap:10px",
      "font-size:14px",
      "pointer-events:all",
      "opacity:0",
      "transform:translateY(8px)",
      "transition:opacity .2s ease, transform .2s ease",
      "max-width:320px",
    ].join(";");

    el.innerHTML = `<i class="fa-solid ${icon}" style="color:${color};flex-shrink:0"></i><span>${esc(msg)}</span>`;
    container.appendChild(el);

    requestAnimationFrame(() => {
      el.style.opacity = "1";
      el.style.transform = "translateY(0)";
    });

    setTimeout(() => {
      el.style.opacity = "0";
      el.style.transform = "translateY(8px)";
      setTimeout(() => el.remove(), 250);
    }, duration);
  }

  /* -------------------------
     Global: profile menu + notifications
  ------------------------- */
  const profileChip = $("#profileChip");
  const profileMenu = $("#profileMenu");
  const notifBtn = $("#openNotifications");
  const notifBackdrop = $("#notifBackdrop");
  const closeNotif = $("#closeNotif");

  function closeMenus() {
    if (profileMenu) profileMenu.style.display = "none";
  }

  profileChip?.addEventListener("click", (e) => {
    e.stopPropagation();
    const isOpen = profileMenu?.style.display === "block";
    closeMenus();
    if (profileMenu) profileMenu.style.display = isOpen ? "none" : "block";
  });

  document.addEventListener("click", () => closeMenus());

  function openBackdrop(el, show) {
    if (!el) return;
    el.classList.toggle("show", !!show);
    el.setAttribute("aria-hidden", show ? "false" : "true");
  }

  notifBtn?.addEventListener("click", () => openBackdrop(notifBackdrop, true));
  closeNotif?.addEventListener("click", () => openBackdrop(notifBackdrop, false));
  notifBackdrop?.addEventListener("click", (e) => {
    if (e.target === notifBackdrop) openBackdrop(notifBackdrop, false);
  });

  /* =========================================================
     Notifications
  ========================================================= */
  const notifDot = $("#notifDot");
  const markNotifReadBtn = $("#markNotifRead");

  let notifs = readJSON(STORE.notifications, null);
  if (!Array.isArray(notifs) || notifs.length === 0) {
    notifs = [
      {
        id: uid("notif"),
        title: "Welcome to PoziFynda",
        body: "Add a listing in the Owner portal and it will appear in Find and Admin.",
        read: false,
        ts: new Date().toISOString(),
      },
    ];
    writeJSON(STORE.notifications, notifs);
  }

  function refreshNotifDot() {
    if (!notifDot) return;
    const hasUnread = notifs.some((n) => !n.read);
    notifDot.style.display = hasUnread ? "inline-block" : "none";
  }
  refreshNotifDot();

  markNotifReadBtn?.addEventListener("click", () => {
    notifs = notifs.map((n) => ({ ...n, read: true }));
    writeJSON(STORE.notifications, notifs);
    refreshNotifDot();
    openBackdrop(notifBackdrop, false);
  });

  /* -------------------------
     Shared data
  ------------------------- */
  const campuses = [
    { id: "tut_sosh", name: "TUT — Soshanguve Campus" },
    { id: "tut_arc",  name: "TUT — Arcadia Campus" },
    { id: "tut_pret", name: "TUT — Pretoria Campus" },
    { id: "up_hat",   name: "UP — Hatfield Campus" },
  ];

  let listings = [
    // TUT - Soshanguve Campus (5 accommodations)
    {
      id: "L001",
      name: "Sosha Student Lodge",
      campus: "tut_sosh",
      address: "Soshanguve South, Pretoria",
      price: 3200,
      available: 8,
      rating: 4.5,
      nsfas: true,
      backup: true,
      verified: true,
      status: "active",
      distanceKm: 0.8,
      views: 850,
      createdAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 9).toISOString(),
      updatedAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 2).toISOString(),
      ownerId: "owner_001",
      ownerName: "Owner",
    },
    {
      id: "L002",
      name: "Block X Rooms",
      campus: "tut_sosh",
      address: "Soshanguve Block X, Pretoria",
      price: 2200,
      available: 2,
      rating: 4.0,
      nsfas: false,
      backup: false,
      verified: true,
      status: "active",
      distanceKm: 1.5,
      views: 420,
      createdAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 5).toISOString(),
      updatedAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 1).toISOString(),
      ownerId: "owner_001",
      ownerName: "Owner",
    },
    {
      id: "L003",
      name: "Heritage Residences",
      campus: "tut_sosh",
      address: "Soshanguve West, Pretoria",
      price: 3500,
      available: 5,
      rating: 4.3,
      nsfas: true,
      backup: true,
      verified: true,
      status: "active",
      distanceKm: 2.2,
      views: 610,
      createdAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 7).toISOString(),
      updatedAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 1).toISOString(),
      ownerId: "owner_002",
      ownerName: "Owner2",
    },
    {
      id: "L004",
      name: "Campus View Flats",
      campus: "tut_sosh",
      address: "Soshanguve Central, Pretoria",
      price: 2800,
      available: 3,
      rating: 4.1,
      nsfas: false,
      backup: false,
      verified: true,
      status: "active",
      distanceKm: 0.5,
      views: 780,
      createdAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 4).toISOString(),
      updatedAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 2).toISOString(),
      ownerId: "owner_003",
      ownerName: "Owner3",
    },
    {
      id: "L005",
      name: "Prime Student Housing",
      campus: "tut_sosh",
      address: "Soshanguve North, Pretoria",
      price: 3800,
      available: 6,
      rating: 4.4,
      nsfas: true,
      backup: true,
      verified: true,
      status: "active",
      distanceKm: 1.8,
      views: 540,
      createdAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 6).toISOString(),
      updatedAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 1).toISOString(),
      ownerId: "owner_004",
      ownerName: "Owner4",
    },

    // TUT - Arcadia Campus (5 accommodations)
    {
      id: "L006",
      name: "Arcadia Flats (Shared)",
      campus: "tut_arc",
      address: "Arcadia, Pretoria",
      price: 4200,
      available: 0,
      rating: 4.2,
      nsfas: true,
      backup: false,
      verified: true,
      status: "active",
      distanceKm: 1.2,
      views: 310,
      createdAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 3).toISOString(),
      updatedAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 3).toISOString(),
      ownerId: "owner_001",
      ownerName: "Owner",
    },
    {
      id: "L007",
      name: "Arcadia Heights",
      campus: "tut_arc",
      address: "Arcadia Heights, Pretoria",
      price: 4500,
      available: 4,
      rating: 4.6,
      nsfas: true,
      backup: true,
      verified: true,
      status: "active",
      distanceKm: 2.5,
      views: 720,
      createdAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 8).toISOString(),
      updatedAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 2).toISOString(),
      ownerId: "owner_005",
      ownerName: "Owner5",
    },
    {
      id: "L008",
      name: "Arcadia Premium Suites",
      campus: "tut_arc",
      address: "Arcadia Central, Pretoria",
      price: 5000,
      available: 2,
      rating: 4.7,
      nsfas: false,
      backup: true,
      verified: true,
      status: "active",
      distanceKm: 0.9,
      views: 920,
      createdAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 10).toISOString(),
      updatedAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 1).toISOString(),
      ownerId: "owner_006",
      ownerName: "Owner6",
    },
    {
      id: "L009",
      name: "Arcadia Comfort Inn",
      campus: "tut_arc",
      address: "Arcadia West, Pretoria",
      price: 3900,
      available: 7,
      rating: 4.3,
      nsfas: true,
      backup: false,
      verified: true,
      status: "active",
      distanceKm: 1.7,
      views: 480,
      createdAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 5).toISOString(),
      updatedAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 1).toISOString(),
      ownerId: "owner_007",
      ownerName: "Owner7",
    },
    {
      id: "L010",
      name: "Arcadia Plaza Residences",
      campus: "tut_arc",
      address: "Arcadia East, Pretoria",
      price: 4100,
      available: 3,
      rating: 4.4,
      nsfas: false,
      backup: false,
      verified: true,
      status: "active",
      distanceKm: 2.1,
      views: 350,
      createdAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 4).toISOString(),
      updatedAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 2).toISOString(),
      ownerId: "owner_008",
      ownerName: "Owner8",
    },

    // TUT - Pretoria Campus (5 accommodations)
    {
      id: "L011",
      name: "Pretoria Student Hub",
      campus: "tut_pret",
      address: "Pretoria Central, Pretoria",
      price: 3300,
      available: 5,
      rating: 4.2,
      nsfas: true,
      backup: true,
      verified: true,
      status: "active",
      distanceKm: 0.6,
      views: 680,
      createdAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 7).toISOString(),
      updatedAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 1).toISOString(),
      ownerId: "owner_009",
      ownerName: "Owner9",
    },
    {
      id: "L012",
      name: "Pretoria Pine Manor",
      campus: "tut_pret",
      address: "Pretoria East, Pretoria",
      price: 3600,
      available: 4,
      rating: 4.4,
      nsfas: true,
      backup: false,
      verified: true,
      status: "active",
      distanceKm: 2.3,
      views: 560,
      createdAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 6).toISOString(),
      updatedAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 1).toISOString(),
      ownerId: "owner_010",
      ownerName: "Owner10",
    },
    {
      id: "L013",
      name: "Downtown Pretoria Rooms",
      campus: "tut_pret",
      address: "Pretoria West, Pretoria",
      price: 2900,
      available: 6,
      rating: 4.0,
      nsfas: false,
      backup: false,
      verified: true,
      status: "active",
      distanceKm: 1.4,
      views: 440,
      createdAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 5).toISOString(),
      updatedAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 2).toISOString(),
      ownerId: "owner_011",
      ownerName: "Owner11",
    },
    {
      id: "L014",
      name: "Pretoria North Flats",
      campus: "tut_pret",
      address: "Pretoria North, Pretoria",
      price: 4000,
      available: 2,
      rating: 4.5,
      nsfas: true,
      backup: true,
      verified: true,
      status: "active",
      distanceKm: 2.8,
      views: 810,
      createdAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 8).toISOString(),
      updatedAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 1).toISOString(),
      ownerId: "owner_012",
      ownerName: "Owner12",
    },
    {
      id: "L015",
      name: "Pretoria Gateway Residences",
      campus: "tut_pret",
      address: "Pretoria South, Pretoria",
      price: 3400,
      available: 5,
      rating: 4.1,
      nsfas: false,
      backup: false,
      verified: true,
      status: "active",
      distanceKm: 1.9,
      views: 290,
      createdAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 4).toISOString(),
      updatedAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 2).toISOString(),
      ownerId: "owner_013",
      ownerName: "Owner13",
    },

    // UP - Hatfield Campus (5 accommodations)
    {
      id: "L016",
      name: "Hatfield Heights",
      campus: "up_hat",
      address: "Hatfield, Pretoria",
      price: 4700,
      available: 3,
      rating: 4.6,
      nsfas: true,
      backup: true,
      verified: true,
      status: "active",
      distanceKm: 1.1,
      views: 890,
      createdAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 9).toISOString(),
      updatedAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 1).toISOString(),
      ownerId: "owner_014",
      ownerName: "Owner14",
    },
    {
      id: "L017",
      name: "Hatfield Premium Living",
      campus: "up_hat",
      address: "Hatfield Central, Pretoria",
      price: 5200,
      available: 2,
      rating: 4.7,
      nsfas: false,
      backup: true,
      verified: true,
      status: "active",
      distanceKm: 0.7,
      views: 950,
      createdAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 10).toISOString(),
      updatedAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 1).toISOString(),
      ownerId: "owner_015",
      ownerName: "Owner15",
    },
    {
      id: "L018",
      name: "Hatfield Campus Flats",
      campus: "up_hat",
      address: "Hatfield East, Pretoria",
      price: 3800,
      available: 7,
      rating: 4.2,
      nsfas: true,
      backup: false,
      verified: true,
      status: "active",
      distanceKm: 1.6,
      views: 510,
      createdAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 6).toISOString(),
      updatedAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 1).toISOString(),
      ownerId: "owner_016",
      ownerName: "Owner16",
    },
    {
      id: "L019",
      name: "Hatfield Sunrise Residences",
      campus: "up_hat",
      address: "Hatfield West, Pretoria",
      price: 4300,
      available: 4,
      rating: 4.4,
      nsfas: false,
      backup: false,
      verified: true,
      status: "active",
      distanceKm: 2.4,
      views: 630,
      createdAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 5).toISOString(),
      updatedAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 2).toISOString(),
      ownerId: "owner_017",
      ownerName: "Owner17",
    },
    {
      id: "L020",
      name: "Hatfield Elite Suites",
      campus: "up_hat",
      address: "Hatfield North, Pretoria",
      price: 4900,
      available: 1,
      rating: 4.5,
      nsfas: true,
      backup: true,
      verified: true,
      status: "active",
      distanceKm: 1.3,
      views: 470,
      createdAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 7).toISOString(),
      updatedAt: new Date(Date.now() - 1000 * 60 * 60 * 24 * 2).toISOString(),
      ownerId: "owner_018",
      ownerName: "Owner18",
    },
  ];

  /* =========================================================
     localStorage wiring
  ========================================================= */
  // First load from localStorage if it exists and is valid
  const storedListings = readJSON(STORE.listings, null);
  
  // If stored data is valid and NOT empty, use it; otherwise use/restore defaults
  if (storedListings && Array.isArray(storedListings) && storedListings.length > 0) {
    listings = storedListings;
  } else {
    // No valid listings in localStorage, clear any bad data and restore defaults
    if (storedListings !== null) {
      localStorage.removeItem(STORE.listings);
    }
    // Keep the default listings array (20 listings defined above)
    // Persist them so they're available on next load
    persistListings();
  }

  function persistListings() {
    writeJSON(STORE.listings, listings);
  }

  /* =========================================================
     Rendering helpers
  ========================================================= */
  function safeText(v, fallback = "") {
    const s = String(v ?? "").trim();
    return s ? esc(s) : esc(fallback);
  }

  function safeNum(v, fallback = 0) {
    const n = Number(v);
    return Number.isFinite(n) ? n : fallback;
  }

  function badgeHtml(text, cls = "") {
    return `<span class="badge ${cls}">${esc(text)}</span>`;
  }

  function listingBadgesHtml(l) {
    const out = [];
    out.push(l.verified ? badgeHtml("Verified", "good") : badgeHtml("Unverified", "warn"));
    if (l.nsfas) out.push(badgeHtml("NSFAS"));
    if (l.backup) out.push(badgeHtml("Backup power"));
    if (safeNum(l.available, 0) > 0) out.push(badgeHtml("Available", "good"));
    else out.push(badgeHtml("Full", "warn"));
    if (getStatus(l) === "removed") out.push(badgeHtml("Removed", "warn"));
    return out.join(" ");
  }

  /* =========================================================
     Shared listing helpers
  ========================================================= */
  function campusNameById(campusId) {
    const c = campuses.find((x) => x.id === campusId);
    return c ? c.name : String(campusId || "");
  }

  function getStatus(l) {
    return l?.status ? String(l.status) : "active";
  }

  function isRemoved(l) {
    return getStatus(l) === "removed";
  }

  function getCreatedAt(l) {
    if (l?.createdAt) return String(l.createdAt);
    return "";
  }

  function sortNewestFirst(a, b) {
    return getCreatedAt(b).localeCompare(getCreatedAt(a));
  }

  function findListing(id) {
    return listings.find((x) => x.id === id) || null;
  }

  function addListing(item) {
    listings.push(item);
    persistListings();
  }

  function updateListing(id, patch) {
    const idx = listings.findIndex((x) => x.id === id);
    if (idx === -1) return false;
    listings[idx] = { ...listings[idx], ...patch, updatedAt: new Date().toISOString() };
    persistListings();
    return true;
  }

  function removeListingHard(id) {
    listings = listings.filter((x) => x.id !== id);
    persistListings();
  }

  function toggleRemoved(id) {
    const l = findListing(id);
    if (!l) return false;
    const nextStatus = isRemoved(l) ? "active" : "removed";
    return updateListing(id, { status: nextStatus });
  }

  function toggleVerified(id, forcedValue = null) {
    const l = findListing(id);
    if (!l) return false;
    const next = forcedValue === null ? !l.verified : !!forcedValue;
    return updateListing(id, { verified: next });
  }

  function createListing({
    campus, name, address, price, available,
    nsfas, backup, verified, rating,
    ownerId, ownerName, distanceKm, views,
  }) {
    const now = new Date().toISOString();
    return {
      id: uid("L"),
      campus: campus || "",
      name: (name || "").trim(),
      address: (address || "").trim(),
      price: Number(price || 0),
      available: Number(available || 0),
      rating: Number(rating || 4.2),
      nsfas: !!nsfas,
      backup: !!backup,
      verified: !!verified,
      distanceKm: Number(distanceKm || 1.0),
      views: Number(views || 0),
      ownerId: ownerId || "owner_001",
      ownerName: ownerName || "Owner",
      status: "active",
      createdAt: now,
      updatedAt: now,
    };
  }

  /* =========================================================
     Home page
  ========================================================= */
  if (page === "home") {
    const clearBtn = $("#clearAllListings");
    const statsBox = $("#homeStats");
    const alertBox = $("#homeAlert");

    function showHomeAlert(msg) {
      if (!alertBox) return;
      alertBox.textContent = msg;
      alertBox.style.display = "block";
      setTimeout(() => (alertBox.style.display = "none"), 3000);
    }

    function renderStats() {
      if (!statsBox) return;
      const active   = listings.filter((l) => !isRemoved(l)).length;
      const verified = listings.filter((l) => l.verified && !isRemoved(l)).length;
      const pending  = listings.filter((l) => !l.verified && !isRemoved(l)).length;
      statsBox.innerHTML = `
        <div class="card"><b>Total Active</b><div class="muted">${active}</div></div>
        <div class="card"><b>Verified</b><div class="muted">${verified}</div></div>
        <div class="card"><b>Pending Review</b><div class="muted">${pending}</div></div>
      `;
    }


    clearBtn?.addEventListener("click", () => {
      if (!confirm("Clear all listings? This cannot be undone.")) return;
      listings = [];
      persistListings();
      toast("All listings cleared.", "warn");
      renderStats();
    });

    renderStats();
  }

  /* =========================================================
     Find page
  ========================================================= */
  // Allow Find scripts to run on Livewire find grid too
  if (page === "find" || document.querySelector('[data-page="find"]')) {
    // Ensure listings exist
    if (!listings || listings.length === 0) {
      console.warn("No listings found! This should not happen.");
      listings = []; // Will be populated from defaults
    }

    const campusSel    = $("#campus");
    const radius       = $("#radiusKm");
    const radiusLabel  = $("#radiusLabel");
    const maxPrice     = $("#maxPrice");
    const searchTextEl = $("#searchText");

    const onlyVerified  = $("#onlyVerified");
    const onlyAvailable = $("#onlyAvailable");
    const onlyNSFAS    = $("#onlyNSFAS");
    const onlyBackup   = $("#onlyBackup");
    const sortBy       = $("#sortBy");
    const runBtn       = $("#runSearch");
    const resetBtn     = $("#resetSearch");
    const countPill    = $("#resultsPillTop");
    const listEl       = $("#resultsList");
    const seedBtn      = $("#seedDemoListings");

    const detailsBackdrop = $("#detailsBackdrop");
    const closeDetails    = $("#closeDetails");
    const detailsTitle    = $("#detailsTitle");
    const detailsBody     = $("#detailsBody");

    if (campusSel && campusSel.options.length <= 1) {
      campuses.forEach((c) => {
        const opt = document.createElement("option");
        opt.value = c.id;
        opt.textContent = c.name;
        campusSel.appendChild(opt);
      });
    }

    function updateRadiusLabel() {
      if (radiusLabel && radius) radiusLabel.textContent = `${radius.value} km`;
    }
    radius?.addEventListener("input", updateRadiusLabel);
    updateRadiusLabel();

    function renderResults(rows) {
      // counters
      if (countPill) countPill.textContent = String(rows.length);
      const resultsCountEl = document.getElementById("resultsCount");
      if (resultsCountEl) resultsCountEl.textContent = `${rows.length} results found`;

      if (!listEl) return;

      listEl.innerHTML = "";


      if (!rows.length) {
        const empty = document.createElement("div");
        empty.className = "card";
        empty.innerHTML = `<b>No listings found</b><div class="muted small">Try adjusting your campus, price range, or filters.</div>`;
        listEl.appendChild(empty);
        return;
      }

      rows.forEach((l) => {
        const el = document.createElement("div");
        el.className = "res-card";
        el.innerHTML = `
          <div class="left">
            <div class="res-title">${safeText(l.name, "Untitled listing")}</div>
            <div class="res-meta">
              <span><i class="fa-solid fa-location-dot"></i> ${safeText(l.address, "—")}</span>
              <span><i class="fa-solid fa-coins"></i> ${fmtZar(l.price)}/mo</span>
              <span><i class="fa-solid fa-star"></i> ${safeNum(l.rating, 4.2)}</span>
              <span><i class="fa-solid fa-bed"></i> ${safeNum(l.available, 0)} available</span>
              <span><i class="fa-solid fa-route"></i> ${safeNum(l.distanceKm, 0)} km</span>
            </div>
            <div style="margin-top:8px; display:flex; flex-wrap:wrap; gap:8px;">
              ${listingBadgesHtml(l)}
            </div>
          </div>
          <div class="res-actions">
            <button class="btn small ghost" data-view="${esc(l.id)}">
              <i class="fa-solid fa-eye"></i> Details
            </button>
            <button class="btn small" data-fav="${esc(l.id)}">
              <i class="fa-solid fa-heart"></i> Save
            </button>
          </div>
        `;
        listEl.appendChild(el);
      });

      listEl.querySelectorAll("button[data-view]").forEach((btn) => {
        btn.addEventListener("click", () => openDetails(btn.getAttribute("data-view")));
      });

      listEl.querySelectorAll("button[data-fav]").forEach((btn) => {
        btn.addEventListener("click", () => {
          const favId = String(btn.getAttribute("data-fav") || "");
          if (!favId) return;

          const saved = readJSON(STORE.saved, []);
          const set = new Set(Array.isArray(saved) ? saved : []);

          if (set.has(favId)) {
            set.delete(favId);
            btn.setAttribute("data-fav-state", "unsaved");
            toast("Removed from saved listings.", "warn");
          } else {
            set.add(favId);
            btn.setAttribute("data-fav-state", "saved");
            toast("Listing saved.", "success");
          }

          writeJSON(STORE.saved, Array.from(set));
        });
      });
    }

    function openDetails(id) {
      const l = findListing(id);
      if (!l || !detailsBackdrop) return;

      if (detailsTitle) detailsTitle.textContent = l.name;
      if (detailsBody) {
        detailsBody.innerHTML = `
          <div class="map-lite">
            <div>
              <b>Map preview</b>
              <div class="muted small">Location</div>

            </div>
              <div style="margin-top:0; padding:0; border-radius:12px; overflow:hidden; border:1px solid var(--border); width:100%;">


              <iframe
                title="Location map"
                width="100%"
                height="220"
                style="border:0; display:block;"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                src="https://www.openstreetmap.org/export/embed.html?bbox=28.1%2C-25.9%2C28.2%2C-25.8&layer=mapnik&marker=${encodeURIComponent(l.address || "")}"
              ></iframe>
            </div>
          </div>
          <div class="kv">
            <div class="k">Campus</div><div class="v">${esc(campusNameById(l.campus))}</div>
            <div class="k">Address</div><div class="v">${esc(l.address)}</div>
            <div class="k">Monthly rent</div><div class="v">${fmtZar(l.price)}</div>
            <div class="k">Available rooms</div><div class="v">${safeNum(l.available, 0)}</div>
            <div class="k">Rating</div><div class="v">${safeNum(l.rating, 4.2)}</div>
            <div class="k">Verified</div><div class="v">${l.verified ? "Yes" : "No"}</div>
            <div class="k">NSFAS accredited</div><div class="v">${l.nsfas ? "Yes" : "No"}</div>
            <div class="k">Backup power</div><div class="v">${l.backup ? "Yes" : "No"}</div>
          </div>
        `;
      }

      openBackdrop(detailsBackdrop, true);
    }

    closeDetails?.addEventListener("click", () => openBackdrop(detailsBackdrop, false));
    detailsBackdrop?.addEventListener("click", (e) => {
      if (e.target === detailsBackdrop) openBackdrop(detailsBackdrop, false);
    });

    function applyFilters() {
      const selectedCampus = campusSel?.value || "";
      const max = Number(maxPrice?.value || 0);
      const radiusVal = Number(radius?.value || 25);
      const sort = sortBy?.value || "";
      let filtered = listings.filter((l) => !isRemoved(l));
      if (selectedCampus) filtered = filtered.filter((l) => l.campus === selectedCampus);
      filtered = filtered.filter((l) => Number(l.distanceKm || 999) <= radiusVal);
      filtered = filtered.filter((l) => Number(l.price || 0) <= max);

      // Text search: by name or address (search residence by name or location)
      if (searchTextEl) {
        const q = String(searchTextEl.value || "").toLowerCase().trim();
        if (q) {
          filtered = filtered.filter((l) => {
            const name = String(l.name || "").toLowerCase();
            const addr = String(l.address || "").toLowerCase();
            return name.includes(q) || addr.includes(q);
          });
        }
      }

      if (onlyVerified?.checked)  filtered = filtered.filter((l) => !!l.verified);

      if (onlyAvailable?.checked) filtered = filtered.filter((l) => Number(l.available || 0) > 0);
      if (onlyNSFAS?.checked)     filtered = filtered.filter((l) => !!l.nsfas);
      if (onlyBackup?.checked)    filtered = filtered.filter((l) => !!l.backup);

      // Sort results
      switch (sort) {
        case "price_asc":
          filtered.sort((a, b) => Number(a.price || 0) - Number(b.price || 0));
          break;
        case "price_desc":
          filtered.sort((a, b) => Number(b.price || 0) - Number(a.price || 0));
          break;
        case "distance":
          filtered.sort((a, b) => Number(a.distanceKm || 999) - Number(b.distanceKm || 999));
          break;
        case "rating":
          filtered.sort((a, b) => Number(b.rating || 0) - Number(a.rating || 0));
          break;
        case "popular":
          filtered.sort((a, b) => Number(b.views || 0) - Number(a.views || 0));
          break;
        default:
          // Recommended: sort by verified first, then rating, then views
          filtered.sort((a, b) => {
            const aViews = Number(a.views || 0);
            const bViews = Number(b.views || 0);
            const aScore = (a.verified ? 1000 : 0) + (Number(a.rating || 0) * 100) + (aViews / 10);
            const bScore = (b.verified ? 1000 : 0) + (Number(b.rating || 0) * 100) + (bViews / 10);
            return bScore - aScore;
          });
      }

      renderResults(filtered);
    }

    runBtn?.addEventListener("click", applyFilters);

    // Real-time filtering: apply filters when any input changes

    searchTextEl?.addEventListener("input", applyFilters);

    campusSel?.addEventListener("change", applyFilters);
    maxPrice?.addEventListener("change", applyFilters);
    maxPrice?.addEventListener("input", applyFilters);
    radius?.addEventListener("input", applyFilters);
    onlyVerified?.addEventListener("change", applyFilters);
    onlyAvailable?.addEventListener("change", applyFilters);
    onlyNSFAS?.addEventListener("change", applyFilters);
    onlyBackup?.addEventListener("change", applyFilters);
    sortBy?.addEventListener("change", applyFilters);

    resetBtn?.addEventListener("click", () => {
      if (campusSel)    campusSel.value = "";
      if (sortBy)       sortBy.value = "";
      if (radius)       radius.value = "5";
      if (maxPrice)     maxPrice.value = "6000";
      if (onlyVerified)  onlyVerified.checked = true;
      if (onlyAvailable) onlyAvailable.checked = false;
      if (onlyNSFAS)    onlyNSFAS.checked = false;
      if (onlyBackup)   onlyBackup.checked = false;
      updateRadiusLabel();
      applyFilters();
    });

    applyFilters();
  }

  /* =========================================================
     Owner page
  ========================================================= */
  if (page === "owner") {
    const campusSel   = $("#own_campus");
    const nameEl      = $("#own_name");
    const addressEl   = $("#own_address");
    const priceEl     = $("#own_price");
    const availableEl = $("#own_available");
    const nsfasEl     = $("#own_nsfas");
    const backupEl    = $("#own_backup");
    const verifiedEl  = $("#own_verified");
    const saveBtn     = $("#ownerSave");
    const listEl      = $("#ownerListings");
    const resetBtn    = $("#ownerReset");
    const clearBtn    = $("#clearMyListings");

    if (campusSel && campusSel.options.length <= 1) {
      campuses.forEach((c) => {
        const opt = document.createElement("option");
        opt.value = c.id;
        opt.textContent = c.name;
        campusSel.appendChild(opt);
      });
    }

    let editingId = null;

    function setEditMode(id) {
      editingId = id || null;
      if (!saveBtn) return;
      saveBtn.innerHTML = editingId
        ? `<i class="fa-solid fa-pen-to-square"></i> Update listing`
        : `<i class="fa-solid fa-floppy-disk"></i> Save listing`;
    }

    function fillFormFromListing(l) {
      if (!l) return;
      if (campusSel)   campusSel.value   = l.campus || "";
      if (nameEl)      nameEl.value      = l.name || "";
      if (addressEl)   addressEl.value   = l.address || "";
      if (priceEl)     priceEl.value     = String(l.price ?? "");
      if (availableEl) availableEl.value = String(l.available ?? "");
      if (nsfasEl)     nsfasEl.checked   = !!l.nsfas;
      if (backupEl)    backupEl.checked  = !!l.backup;
      if (verifiedEl)  verifiedEl.checked = !!l.verified;
    }

    function resetOwnerForm() {
      if (campusSel)   campusSel.value    = "";
      if (nameEl)      nameEl.value       = "";
      if (addressEl)   addressEl.value    = "";
      if (priceEl)     priceEl.value      = "";
      if (availableEl) availableEl.value  = "";
      if (nsfasEl)     nsfasEl.checked    = false;
      if (backupEl)    backupEl.checked   = false;
      if (verifiedEl)  verifiedEl.checked = false;
      setEditMode(null);
    }

    function renderMine() {
      if (!listEl) return;
      listEl.innerHTML = "";
      const mine = listings.filter((l) => !isRemoved(l)).slice().reverse();

      if (!mine.length) {
        const empty = document.createElement("div");
        empty.className = "card";
        empty.innerHTML = `<b>No listings yet</b><div class="muted small">Create a listing using the form.</div>`;
        listEl.appendChild(empty);
        return;
      }

      mine.forEach((l) => {
        const el = document.createElement("div");
        el.className = "res-card";
        el.innerHTML = `
          <div class="left">
            <div class="res-title">${safeText(l.name, "Untitled listing")}</div>
            <div class="res-meta">
              <span><i class="fa-solid fa-location-dot"></i> ${safeText(l.address, "—")}</span>
              <span><i class="fa-solid fa-coins"></i> ${fmtZar(l.price)}/mo</span>
              <span><i class="fa-solid fa-bed"></i> ${safeNum(l.available, 0)} available</span>
              <span class="badge ${l.verified ? "good" : "warn"}">${l.verified ? "Verified" : "Unverified"}</span>
            </div>
            <div style="margin-top:8px; display:flex; flex-wrap:wrap; gap:8px;">
              ${l.nsfas   ? `<span class="badge">NSFAS</span>` : ""}
              ${l.backup  ? `<span class="badge">Backup power</span>` : ""}
            </div>
          </div>
          <div class="res-actions">
            <button class="btn small ghost" data-edit="${esc(l.id)}">
              <i class="fa-solid fa-pen-to-square"></i> Edit
            </button>
            <button class="btn small danger" data-remove="${esc(l.id)}">
              <i class="fa-solid fa-trash"></i> Remove
            </button>
          </div>
        `;
        listEl.appendChild(el);
      });

      listEl.querySelectorAll("button[data-edit]").forEach((btn) => {
        btn.addEventListener("click", () => {
          const id = btn.getAttribute("data-edit");
          const l = findListing(id);
          if (!l) return;
          setEditMode(id);
          fillFormFromListing(l);
          nameEl?.scrollIntoView?.({ behavior: "smooth", block: "center" });
        });
      });

      listEl.querySelectorAll("button[data-remove]").forEach((btn) => {
        btn.addEventListener("click", () => {
          const id = btn.getAttribute("data-remove");
          if (!id) return;
          if (!confirm("Remove this listing? This cannot be undone.")) return;
          removeListingHard(id);
          if (editingId === id) resetOwnerForm();
          toast("Listing removed.", "warn");
          renderMine();
        });
      });
    }

    saveBtn?.addEventListener("click", () => {
      const payload = {
        campus:    campusSel?.value || "",
        name:      (nameEl?.value || "").trim(),
        address:   (addressEl?.value || "").trim(),
        price:     Number(priceEl?.value || 0),
        available: Number(availableEl?.value || 0),
        nsfas:     !!nsfasEl?.checked,
        backup:    !!backupEl?.checked,
        verified:  !!verifiedEl?.checked,
      };

      if (!payload.name || !payload.address || !payload.campus || !payload.price) {
        toast("Please complete all required fields: Campus, Name, Address, Price.", "error");
        return;
      }

      if (editingId) {
        const ok = updateListing(editingId, payload);
        if (!ok) { toast("Could not update listing.", "error"); return; }
        toast("Listing updated.", "success");
      } else {
        addListing(createListing({ ...payload, ownerId: "owner_001", ownerName: "Owner", rating: 4.2 }));
        toast("Listing saved.", "success");
      }

      resetOwnerForm();
      renderMine();
    });

    resetBtn?.addEventListener("click", resetOwnerForm);


    clearBtn?.addEventListener("click", () => {
      if (!confirm("Clear all your listings? This cannot be undone.")) return;
      listings = [];
      persistListings();
      toast("All listings cleared.", "warn");
      renderMine();
    });

    setEditMode(null);
    renderMine();
  }

  /* =========================================================
     Admin page
  ========================================================= */
  if (page === "admin") {
    const listEl          = $("#adminListings");
    if (listEl?.dataset?.db === "1") return;
    const admSearch       = $("#adm_q");
    const admCampus       = $("#adm_campus");
    const admShowRemoved  = $("#adm_showRemoved");
    const admOnlyUnverified = $("#adm_onlyUnverified");
    const admCount        = $("#adm_count");
    const admSubtitle     = $("#adm_subtitle");

    const admDetailsBackdrop = $("#admDetailsBackdrop");
    const admCloseDetails    = $("#admCloseDetails");
    const admDetailsTitle    = $("#admDetailsTitle");
    const admDetailsBody     = $("#admDetailsBody");

    const admReset    = $("#adm_reset");
    const admRefresh  = $("#adm_refresh");
    const admClearAll = $("#adm_clearAll");

    if (admCampus && admCampus.options.length <= 1) {
      campuses.forEach((c) => {
        const opt = document.createElement("option");
        opt.value = c.id;
        opt.textContent = c.name;
        admCampus.appendChild(opt);
      });
    }

    function getFiltered() {
      let rows = [...listings];
      const q              = (admSearch?.value || "").toLowerCase().trim();
      const campus         = admCampus?.value || "";
      const showRemoved    = !!admShowRemoved?.checked;
      const onlyUnverified = !!admOnlyUnverified?.checked;

      if (!showRemoved)    rows = rows.filter((l) => !isRemoved(l));
      if (campus)          rows = rows.filter((l) => l.campus === campus);
      if (onlyUnverified)  rows = rows.filter((l) => !l.verified);
      if (q) rows = rows.filter((l) => (l.name || "").toLowerCase().includes(q) || (l.address || "").toLowerCase().includes(q));

      rows.sort(sortNewestFirst);
      return rows;
    }

    function updateMeta(rows) {
      if (admCount)    admCount.textContent    = String(rows.length);
      if (admSubtitle) admSubtitle.textContent = `${rows.length} listing(s) shown`;
    }

    function openAdminDetails(id) {
      const l = findListing(id);
      if (!l || !admDetailsBackdrop) return;

      if (admDetailsTitle) admDetailsTitle.textContent = l.name;
      if (admDetailsBody) {
        admDetailsBody.innerHTML = `
          <div class="kv">
            <div class="k">Campus</div><div class="v">${esc(campusNameById(l.campus))}</div>
            <div class="k">Address</div><div class="v">${esc(l.address)}</div>
            <div class="k">Monthly rent</div><div class="v">${fmtZar(l.price)}</div>
            <div class="k">Available rooms</div><div class="v">${safeNum(l.available, 0)}</div>
            <div class="k">Verified</div><div class="v">${l.verified ? "Yes" : "No"}</div>
            <div class="k">NSFAS accredited</div><div class="v">${l.nsfas ? "Yes" : "No"}</div>
            <div class="k">Backup power</div><div class="v">${l.backup ? "Yes" : "No"}</div>
            <div class="k">Status</div><div class="v">${esc(getStatus(l))}</div>
            <div class="k">Created</div><div class="v">${esc(l.createdAt ? new Date(l.createdAt).toLocaleDateString("en-ZA") : "—")}</div>
            <div class="k">Last updated</div><div class="v">${esc(l.updatedAt ? new Date(l.updatedAt).toLocaleDateString("en-ZA") : "—")}</div>
          </div>
        `;
      }
      openBackdrop(admDetailsBackdrop, true);
    }

    admCloseDetails?.addEventListener("click", () => openBackdrop(admDetailsBackdrop, false));
    admDetailsBackdrop?.addEventListener("click", (e) => {
      if (e.target === admDetailsBackdrop) openBackdrop(admDetailsBackdrop, false);
    });

    [admSearch, admCampus, admShowRemoved, admOnlyUnverified].forEach((el) => {
      el?.addEventListener("input",  () => render());
      el?.addEventListener("change", () => render());
    });

    function render() {
      if (!listEl) return;
      const rows = getFiltered();
      updateMeta(rows);
      listEl.innerHTML = "";

      if (!rows.length) {
        const empty = document.createElement("div");
        empty.className = "card";
        empty.innerHTML = `<b>No listings found</b><div class="muted small">Try adjusting your filters.</div>`;
        listEl.appendChild(empty);
        return;
      }

      rows.forEach((l) => {
        const el = document.createElement("div");
        el.className = "res-card";
        el.innerHTML = `
          <div class="left">
            <div class="res-title">${safeText(l.name, "Untitled listing")}</div>
            <div class="res-meta">
              <span><i class="fa-solid fa-location-dot"></i> ${safeText(l.address, "—")}</span>
              <span><i class="fa-solid fa-coins"></i> ${fmtZar(l.price)}/mo</span>
              <span class="badge ${l.verified ? "good" : "warn"}">${l.verified ? "Verified" : "Pending verification"}</span>
              ${isRemoved(l) ? `<span class="badge warn">Removed</span>` : ""}
            </div>
            <div style="margin-top:8px; display:flex; flex-wrap:wrap; gap:8px;">
              ${l.nsfas  ? `<span class="badge">NSFAS</span>` : ""}
              ${l.backup ? `<span class="badge">Backup power</span>` : ""}
            </div>
          </div>
          <div class="res-actions">
            <button class="btn small ghost" data-details="${esc(l.id)}">
              <i class="fa-solid fa-eye"></i> Details
            </button>
            <button class="btn small" data-toggle-verify="${esc(l.id)}">
              <i class="fa-solid fa-shield-halved"></i> ${l.verified ? "Unverify" : "Verify"}
            </button>
            <button class="btn small ${isRemoved(l) ? "" : "danger"}" data-toggle-removed="${esc(l.id)}">
              <i class="fa-solid fa-trash"></i> ${isRemoved(l) ? "Restore" : "Remove"}
            </button>
          </div>
        `;
        listEl.appendChild(el);
      });

      listEl.querySelectorAll("button[data-details]").forEach((btn) => {
        btn.addEventListener("click", () => openAdminDetails(btn.getAttribute("data-details")));
      });

      listEl.querySelectorAll("button[data-toggle-verify]").forEach((btn) => {
        btn.addEventListener("click", () => {
          const id = btn.getAttribute("data-toggle-verify");
          const l = findListing(id);
          toggleVerified(id);
          toast(l?.verified ? "Listing marked unverified." : "Listing verified.", "success");
          render();
        });
      });

      listEl.querySelectorAll("button[data-toggle-removed]").forEach((btn) => {
        btn.addEventListener("click", () => {
          const id = btn.getAttribute("data-toggle-removed");
          const l = findListing(id);
          toggleRemoved(id);
          toast(isRemoved(l) ? "Listing restored." : "Listing removed.", isRemoved(l) ? "success" : "warn");
          render();
        });
      });
    }

    admReset?.addEventListener("click", () => {
      if (admSearch)        admSearch.value        = "";
      if (admCampus)        admCampus.value        = "";
      if (admShowRemoved)   admShowRemoved.checked  = false;
      if (admOnlyUnverified) admOnlyUnverified.checked = false;
      render();
    });

    admRefresh?.addEventListener("click", render);

    admClearAll?.addEventListener("click", () => {
      if (!confirm("Clear all listings? This cannot be undone.")) return;
      listings = [];
      persistListings();
      toast("All listings cleared.", "warn");
      render();
    });

    render();
  }

  /* =========================================================
     Auth page
  ========================================================= */
  if (page === "auth") {
    const roleSel      = $("#authRole");
    const nameEl       = $("#authName");
    const emailEl      = $("#authEmail");
    const passEl       = $("#authPass");
    const loginBtn     = $("#loginBtn");

    const signupName   = $("#signupName");
    const signupEmail  = $("#signupEmail");
    const signupPass   = $("#signupPass");
    const signupBtn    = $("#signupBtn");

    loginBtn?.addEventListener("click", () => {
      const role        = roleSel?.value || "student";
      const displayName = (nameEl?.value || "User").trim() || "User";
      writeJSON(STORE.role,    role);
      writeJSON(STORE.profile, { name: displayName, role });
      toast(`Logged in as ${displayName}.`, "success");
      
      // Redirect to home page after successful login
      setTimeout(() => {
        window.location.href = "/home";
      }, 1500);
    });

    signupBtn?.addEventListener("click", () => {
      const name  = signupName?.value?.trim();
      const email = signupEmail?.value?.trim();
      const pass  = signupPass?.value?.trim();
      
      if (name && email && pass) {
        // Create account and auto-login
        writeJSON(STORE.role, "student");
        writeJSON(STORE.profile, { name, role: "student" });
        toast("Account created successfully!", "success");
        
        // Redirect to home page after successful signup
        setTimeout(() => {
          window.location.href = "/home";
        }, 1500);
      } else {
        toast("Please fill in all fields.", "error");
      }
    });
  }

  /* =========================================================
     Global Functions
  ========================================================= */
  
  // Logout function
  window.logout = function() {
    localStorage.removeItem(STORE.profile);
    localStorage.removeItem(STORE.role);
    localStorage.removeItem(STORE.notifications);
    localStorage.removeItem(STORE.listings);
    toast("Logged out successfully.", "success");
    setTimeout(() => {
      window.location.href = "/";
    }, 1000);
  };

  /* =========================================================
     Global profile name
  ========================================================= */
  const whoName = $("#whoName");
  const profile = readJSON(STORE.profile, null);
  
  // Clear any old profile data that contains "Demo" or "demo"
  if (profile && (profile.name?.toLowerCase().includes('demo') || profile.name?.toLowerCase().includes('test'))) {
    localStorage.removeItem(STORE.profile);
    localStorage.removeItem(STORE.role);
    if (whoName) whoName.textContent = "User";
  } else if (whoName && profile?.name) {
    whoName.textContent = profile.name;
  } else if (whoName) {
    // Set a clean default if no profile exists
    whoName.textContent = "User";
  }
})();