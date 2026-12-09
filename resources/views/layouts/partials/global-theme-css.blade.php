<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style type="text/css">
/* ==========================================================================
   Global Modern POS Theme (Unified across Login, Home, Users & All Pages)
   ========================================================================== */
body {
  font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

/* --------------------------------------------------------------------------
   App Shell: Top Navbar, Left Sidebar & Footer (Vibrant Executive Light Theme)
   -------------------------------------------------------------------------- */
body:not(.lockscreen) .wrapper {
  background: #f4f7fe !important;
}

body:not(.lockscreen) .main-header {
  background: #ffffff !important;
  border-bottom: 2px solid #d4dff3;
  box-shadow: 0 4px 16px -6px rgba(30, 27, 75, 0.1);
}

body:not(.lockscreen) .main-header .logo,
body:not(.lockscreen) .main-sidebar .logo {
  background: linear-gradient(135deg, #3730a3 0%, #4f46e5 58%, #2563eb 100%) !important;
  color: #ffffff !important;
  border-bottom: 1px solid rgba(255, 255, 255, 0.14) !important;
  border-right: none !important;
  font-weight: 800;
  letter-spacing: -0.025em;
}

body:not(.lockscreen) .main-header .logo:hover,
body:not(.lockscreen) .main-sidebar .logo:hover {
  filter: brightness(1.06);
  color: #ffffff !important;
}

body:not(.lockscreen) .main-header .navbar {
  background: transparent !important;
}

body:not(.lockscreen) .main-header .navbar .sidebar-toggle,
body:not(.lockscreen) .main-header .navbar .nav > li > a {
  color: #1e293b !important;
  transition: background-color 0.16s ease, color 0.16s ease;
}

body:not(.lockscreen) .main-header .navbar .sidebar-toggle:hover,
body:not(.lockscreen) .main-header .navbar .nav > li > a:hover,
body:not(.lockscreen) .main-header .navbar .nav .open > a {
  background: #eef2ff !important;
  color: #4338ca !important;
}

body:not(.lockscreen) .main-header .navbar-custom-menu .btn {
  border-radius: 10px !important;
  font-weight: 600;
  background: #eef2ff !important;
  border: 1.5px solid #c7d2fe !important;
  color: #3730a3 !important;
  box-shadow: 0 2px 6px -2px rgba(79, 70, 229, 0.14) !important;
  transition: transform 0.15s ease, background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
}

body:not(.lockscreen) .main-header .navbar-custom-menu .btn:hover {
  transform: translateY(-1px);
  background: #4f46e5 !important;
  border-color: #4338ca !important;
  color: #ffffff !important;
}

body:not(.lockscreen) .main-header .navbar-custom-menu #btnCalculator {
  background: #fef3c7 !important;
  border-color: #fcd34d !important;
  color: #b45309 !important;
}

body:not(.lockscreen) .main-header .navbar-custom-menu #btnCalculator:hover {
  background: #d97706 !important;
  border-color: #b45309 !important;
  color: #ffffff !important;
}

body:not(.lockscreen) .main-header .navbar-custom-menu #view_todays_profit {
  background: #e0f2fe !important;
  border-color: #7dd3fc !important;
  color: #0369a1 !important;
}

body:not(.lockscreen) .main-header .navbar-custom-menu #view_todays_profit:hover {
  background: #0284c7 !important;
  border-color: #0369a1 !important;
  color: #ffffff !important;
}

body:not(.lockscreen) .main-header .navbar-custom-menu a.btn-success[href*="pos"] {
  background: linear-gradient(135deg, #059669 0%, #0d9488 100%) !important;
  border-color: #047857 !important;
  color: #ffffff !important;
  box-shadow: 0 6px 16px -4px rgba(5, 150, 105, 0.42) !important;
}

body:not(.lockscreen) .main-header .navbar-custom-menu a.btn-success[href*="pos"]:hover {
  filter: brightness(1.06);
  color: #ffffff !important;
}

body:not(.lockscreen) .main-header .navbar-custom-menu .btn-danger {
  background: #ffe4e6 !important;
  border-color: #fda4af !important;
  color: #be123c !important;
}

body:not(.lockscreen) .main-header .header-date-chip,
body:not(.lockscreen) .main-header .navbar-custom-menu > div.mt-15 {
  background: linear-gradient(135deg, #eef2ff 0%, #e0f2fe 100%);
  border: 1.5px solid #c7d2fe;
  color: #312e81 !important;
  padding: 5px 12px;
  border-radius: 9px;
  margin-top: 9px !important;
  font-size: 12.5px;
  font-weight: 700;
}

body:not(.lockscreen) .main-header .navbar-nav > .user-menu > .dropdown-menu {
  border-radius: 16px !important;
  border: 1.5px solid #c7d2fe !important;
  box-shadow: 0 20px 45px -12px rgba(30, 27, 75, 0.22) !important;
  overflow: hidden;
  padding: 0;
}

body:not(.lockscreen) .main-header li.user-header {
  background: linear-gradient(135deg, #3730a3 0%, #4f46e5 55%, #0ea5e9 100%) !important;
}

body:not(.lockscreen) .main-header .navbar-nav > .user-menu > .dropdown-menu > .user-footer {
  background-color: #f4f7fe !important;
  padding: 12px 14px;
}

body:not(.lockscreen) .main-header .navbar-nav > .user-menu > .dropdown-menu > .user-footer .btn {
  border-radius: 9px !important;
  font-weight: 600;
}

/* Sidebar */
body:not(.lockscreen) .main-sidebar,
body:not(.lockscreen) .left-side {
  background: linear-gradient(180deg, #f5f7fe 0%, #ecf1fc 100%) !important;
  border-right: 1.5px solid #cfd9ec !important;
}

body:not(.lockscreen) .sidebar-menu {
  padding-top: 12px;
  padding-bottom: 24px;
}

body:not(.lockscreen) .sidebar-menu > li > a {
  color: #1e293b !important;
  font-size: 13.5px;
  font-weight: 600;
  border-left: none !important;
  margin: 3px 10px;
  padding: 10px 14px;
  border-radius: 11px;
  transition: background-color 0.16s ease, color 0.16s ease, transform 0.16s ease;
}

body:not(.lockscreen) .sidebar-menu > li > a > i,
body:not(.lockscreen) .sidebar-menu > li > a > svg {
  color: #4f46e5;
  transition: color 0.16s ease;
}

body:not(.lockscreen).sidebar-collapse .sidebar-menu > li > a {
  margin: 2px 0;
  border-radius: 0;
}

body:not(.lockscreen) .sidebar-menu > li:hover > a,
body:not(.lockscreen) .sidebar-menu > li.menu-open > a {
  background: #e0e7ff !important;
  color: #312e81 !important;
}

body:not(.lockscreen) .sidebar-menu > li:hover > a > i,
body:not(.lockscreen) .sidebar-menu > li.menu-open > a > i {
  color: #3730a3;
}

body:not(.lockscreen) .sidebar-menu > li.active > a {
  background: linear-gradient(135deg, #4338ca 0%, #4f46e5 52%, #2563eb 100%) !important;
  color: #ffffff !important;
  box-shadow: 0 8px 18px -6px rgba(67, 56, 202, 0.5);
}

body:not(.lockscreen) .sidebar-menu > li.active > a > i,
body:not(.lockscreen) .sidebar-menu > li.active > a > span {
  color: #ffffff !important;
}

body:not(.lockscreen) .sidebar-menu > li > .treeview-menu {
  background: #ffffff !important;
  border: 1px solid #d5def2;
  margin: 4px 10px 8px;
  padding: 6px 5px;
  border-radius: 12px;
  box-shadow: 0 4px 12px -6px rgba(30, 27, 75, 0.08);
}

body:not(.lockscreen) .sidebar-menu .treeview-menu > li > a {
  color: #334155 !important;
  font-size: 13px !important;
  font-weight: 500;
  border-radius: 8px;
  padding: 8px 12px 8px 18px !important;
  transition: background-color 0.15s ease, color 0.15s ease;
}

body:not(.lockscreen) .sidebar-menu .treeview-menu > li > a:hover {
  color: #3730a3 !important;
  background: #eef2ff !important;
}

body:not(.lockscreen) .sidebar-menu .treeview-menu > li.active > a {
  color: #3730a3 !important;
  font-weight: 700 !important;
  background: linear-gradient(90deg, #e0e7ff 0%, #eff6ff 100%) !important;
  border-left: 3px solid #4f46e5;
}

/* Main Workspace Canvas (z-index: auto so modals inside .content never trap behind body .modal-backdrop) */
body:not(.lockscreen) .content-wrapper {
  z-index: auto !important;
  background:
    radial-gradient(circle at 90% 10%, rgba(79, 70, 229, 0.085), transparent 40%),
    radial-gradient(circle at 12% 88%, rgba(16, 185, 129, 0.075), transparent 42%),
    #e4eaf6 !important;
}

/* Footer */
body:not(.lockscreen) .main-footer {
  background: #f8faff !important;
  border-top: 1.5px solid #cfd9ec !important;
  color: #334155 !important;
  padding: 14px 24px;
}

body:not(.lockscreen) .main-footer .toggle-font-size {
  border-radius: 8px !important;
  border: 1.5px solid #c7d2fe !important;
  background: #eef2ff !important;
  color: #3730a3 !important;
}

body:not(.lockscreen) .main-footer .toggle-font-size:hover {
  background: #4f46e5 !important;
  border-color: #4f46e5 !important;
  color: #ffffff !important;
}

/* --------------------------------------------------------------------------
   Unified Executive Page Header (Jewel-Tinted Light Indigo & Mint-Sky Ribbon)
   -------------------------------------------------------------------------- */
body .content-wrapper section.content-header.pos-home-hero,
body .content-wrapper section.content-header.pos-page-hero,
body:not(.lockscreen) .content-wrapper section.content-header:not(.pos-home-hero):not(.pos-page-hero) {
  position: relative;
  isolation: isolate;
  overflow: hidden;
  background: linear-gradient(125deg, #e0e7ff 0%, #ece9fe 38%, #dff5f2 78%, #dbeafe 100%) !important;
  color: #1e1b4b !important;
  padding: 22px 28px 24px !important;
  margin: 0 !important;
  border-bottom: 1.5px solid #c7d2fe;
  box-shadow: 0 4px 14px -8px rgba(67, 56, 202, 0.16);
}

body .content-wrapper section.content-header.pos-home-hero {
  padding: 26px 28px 66px !important;
}

body .content-wrapper section.content-header.pos-page-hero.pos-page-hero--compact {
  padding: 22px 28px 24px !important;
}

body .content-wrapper section.content-header.pos-home-hero.pos-home-hero--compact,
body .content-wrapper section.content-header.pos-page-hero.pos-page-hero--no-overlap {
  padding: 22px 28px 24px !important;
}

/* Subtle architectural grid + ambient aura on auto-styled standard pages */
body:not(.lockscreen) .content-wrapper section.content-header:not(.pos-home-hero):not(.pos-page-hero)::before {
  content: "";
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(79, 70, 229, 0.04) 1px, transparent 1px),
    linear-gradient(90deg, rgba(79, 70, 229, 0.04) 1px, transparent 1px);
  background-size: 32px 32px;
  mask-image: radial-gradient(circle at 30% 40%, rgba(0, 0, 0, 0.75), transparent 80%);
  pointer-events: none;
}

body:not(.lockscreen) .content-wrapper section.content-header:not(.pos-home-hero):not(.pos-page-hero)::after {
  content: "";
  position: absolute;
  width: 340px;
  height: 340px;
  border-radius: 999px;
  background: radial-gradient(circle, rgba(79, 70, 229, 0.11), rgba(59, 130, 246, 0.06) 55%, transparent 72%);
  top: -160px;
  right: 4%;
  pointer-events: none;
  z-index: 0;
}

/* Custom sleek sidebar scrollbar */
body:not(.lockscreen) .main-sidebar::-webkit-scrollbar {
  width: 5px;
}

body:not(.lockscreen) .main-sidebar::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 999px;
}

body:not(.lockscreen) .content-wrapper section.content-header:not(.pos-home-hero):not(.pos-page-hero) > h1 {
  position: relative;
  z-index: 2;
  margin: 0 !important;
  font-size: 25px !important;
  line-height: 1.25;
  font-weight: 800 !important;
  letter-spacing: -0.025em;
  color: #0f172a !important;
}

body:not(.lockscreen) .content-wrapper section.content-header:not(.pos-home-hero):not(.pos-page-hero) > h1 > small {
  display: block;
  margin-top: 5px;
  padding-left: 0 !important;
  font-size: 13.5px !important;
  font-weight: 500;
  color: #475569 !important;
}

body:not(.lockscreen) .content-wrapper section.content-header:not(.pos-home-hero):not(.pos-page-hero) > .breadcrumb {
  position: relative;
  z-index: 2;
  background: transparent;
  color: #64748b;
  padding: 6px 0 0;
  margin: 0;
  float: none;
  top: 0;
  right: 0;
}

body:not(.lockscreen) .content-wrapper section.content-header:not(.pos-home-hero):not(.pos-page-hero) > .breadcrumb a {
  color: #4f46e5 !important;
  font-weight: 600;
}

body:not(.lockscreen) .content-wrapper section.content-header:not(.pos-home-hero):not(.pos-page-hero) > .breadcrumb > .active {
  color: #334155 !important;
  font-weight: 600;
}

/* Business settings search bar inside content-header */
body:not(.lockscreen) .content-wrapper section.content-header .select2-container,
body:not(.lockscreen) .content-wrapper section.content-header .input-group {
  position: relative;
  z-index: 3;
}

body:not(.lockscreen) .content-wrapper section.content-header:not(.pos-home-hero):not(.pos-page-hero) .select2-selection--single {
  border-radius: 11px !important;
  border: 1.5px solid #cbd5e1 !important;
  background: #ffffff !important;
  min-height: 40px;
}

/* Custom Hero Decor Elements (Home & Users & Module Headers) */
.pos-hero-decor {
  position: absolute;
  inset: 0;
  pointer-events: none;
  z-index: 1;
}

.pos-hero-grid {
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(79, 70, 229, 0.045) 1px, transparent 1px),
    linear-gradient(90deg, rgba(79, 70, 229, 0.045) 1px, transparent 1px);
  background-size: 32px 32px;
  mask-image: radial-gradient(circle at 28% 40%, rgba(0, 0, 0, 0.8), transparent 80%);
}

.pos-hero-orb {
  position: absolute;
  border-radius: 999px;
  filter: blur(55px);
  opacity: 0.25;
}

.pos-hero-orb-1 {
  width: 260px;
  height: 260px;
  background: #6366f1;
  top: -120px;
  left: -40px;
}

.pos-hero-orb-2 {
  width: 300px;
  height: 300px;
  background: #38bdf8;
  bottom: -140px;
  right: 8%;
}

.pos-hero-inner {
  position: relative;
  z-index: 2;
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 20px;
  flex-wrap: wrap;
}

.pos-hero-left {
  max-width: 660px;
}

.pos-home-badge,
.pos-page-badge {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 5px 13px;
  border-radius: 999px;
  background: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%);
  border: none;
  color: #ffffff;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.05em;
  text-transform: uppercase;
  box-shadow: 0 4px 12px -2px rgba(79, 70, 229, 0.35);
  margin-bottom: 10px;
}

body .content-wrapper section.content-header.pos-home-hero h1.pos-hero-title,
body .content-wrapper section.content-header.pos-page-hero h1.pos-hero-title {
  margin: 0 0 6px !important;
  font-size: 26px !important;
  line-height: 1.25;
  font-weight: 800 !important;
  letter-spacing: -0.025em;
  color: #1e1b4b !important;
}

.pos-hero-subtitle {
  margin: 0;
  font-size: 13.5px;
  font-weight: 500;
  color: #334155;
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
}

.pos-hero-controls {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
}

.pos-hero-select-wrap {
  min-width: 210px;
}

.pos-hero-select-wrap .select2-container--default .select2-selection--single {
  height: 38px !important;
  border-radius: 11px !important;
  border: 1.5px solid #cbd5e1 !important;
  background: #ffffff !important;
  box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
  display: flex;
  align-items: center;
}

.pos-hero-select-wrap .select2-container--default .select2-selection--single .select2-selection__rendered {
  line-height: 35px !important;
  padding-left: 12px !important;
  color: #0f172a !important;
  font-size: 13px;
  font-weight: 600;
}

.pos-hero-select-wrap .select2-container--default .select2-selection--single .select2-selection__arrow {
  height: 36px !important;
  right: 6px;
}

.pos-hero-btn {
  display: inline-flex !important;
  align-items: center;
  gap: 8px;
  padding: 10px 18px !important;
  border-radius: 12px !important;
  font-size: 13.5px !important;
  font-weight: 700 !important;
  text-decoration: none !important;
  transition: transform 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease, border-color 0.18s ease !important;
}

.pos-hero-btn-primary {
  background: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%) !important;
  border: 1px solid #4338ca !important;
  color: #ffffff !important;
  box-shadow: 0 8px 20px -6px rgba(79, 70, 229, 0.45) !important;
}

.pos-hero-btn-primary:hover,
.pos-hero-btn-primary:focus {
  transform: translateY(-1px);
  box-shadow: 0 12px 24px -6px rgba(79, 70, 229, 0.55) !important;
  color: #ffffff !important;
}

.pos-hero-btn-glass {
  background: linear-gradient(135deg, #059669 0%, #0d9488 100%) !important;
  border: 1px solid #047857 !important;
  color: #ffffff !important;
  box-shadow: 0 8px 18px -6px rgba(5, 150, 105, 0.4) !important;
}

.pos-hero-btn-glass:hover,
.pos-hero-btn-glass:focus {
  filter: brightness(1.06);
  color: #ffffff !important;
  transform: translateY(-1px);
}

/* --------------------------------------------------------------------------
   Main Content Spacing & Overlap
   NOTE: Keep section.content without z-index so modals inside .content are
   never trapped behind .modal-backdrop (z-index: 1040).
   -------------------------------------------------------------------------- */
body .content-wrapper section.content.pos-home-content {
  position: relative;
  margin-top: -42px !important;
  padding: 0 24px 32px !important;
}

body .content-wrapper section.content.pos-page-content {
  position: relative;
  margin-top: 0 !important;
  padding: 22px 24px 32px !important;
}

body .content-wrapper section.content.pos-home-content.pos-home-content--no-overlap,
body .content-wrapper section.content.pos-page-content.pos-page-content--no-overlap {
  margin-top: 0 !important;
  padding-top: 22px !important;
}

body:not(.lockscreen) .content-wrapper section.content:not(.pos-home-content):not(.pos-page-content),
body:not(.lockscreen) .content-wrapper section.content-header:not(.pos-home-hero):not(.pos-page-hero) + section.content:not(.pos-home-content):not(.pos-page-content),
body:not(.lockscreen) .content-wrapper:has(> section.content-header:not(.pos-home-hero):not(.pos-page-hero)) > section.content:not(.pos-home-content):not(.pos-page-content) {
  position: relative;
  padding: 22px 24px 32px !important;
  margin-top: 0 !important;
}

/* --------------------------------------------------------------------------
   Elevated Cards (.box), Tabs (.nav-tabs-custom) & Info Boxes
   -------------------------------------------------------------------------- */
body:not(.lockscreen) .content .box {
  background: #ffffff;
  border-radius: 16px !important;
  border: 1.5px solid #cfd9ec !important;
  border-top: 3.5px solid #4f46e5 !important;
  box-shadow:
    0 12px 30px -12px rgba(30, 27, 75, 0.12),
    0 3px 8px -2px rgba(30, 27, 75, 0.05) !important;
  margin-bottom: 22px;
  max-width: 100%;
  overflow: visible;
}

body:not(.lockscreen) .content .box.box-success { border-top-color: #059669 !important; }
body:not(.lockscreen) .content .box.box-warning { border-top-color: #d97706 !important; }
body:not(.lockscreen) .content .box.box-danger  { border-top-color: #e11d48 !important; }
body:not(.lockscreen) .content .box.box-info    { border-top-color: #0284c7 !important; }

body:not(.lockscreen) .content .box-header {
  padding: 15px 22px 14px !important;
  border-bottom: 1.5px solid #dbe4f4 !important;
  background: linear-gradient(90deg, #f3f6fe 0%, #f5f3ff 55%, #f0fdfa 100%);
  border-radius: 13px 13px 0 0;
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}

body:not(.lockscreen) .content .box-header::before,
body:not(.lockscreen) .content .box-header::after {
  display: none;
}

body:not(.lockscreen) .content .box-header > i,
body:not(.lockscreen) .content .box-header > .fas,
body:not(.lockscreen) .content .box-header > .fa {
  width: 34px;
  height: 34px;
  border-radius: 10px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 14px !important;
  flex-shrink: 0;
  background: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%);
  color: #ffffff;
  box-shadow: 0 4px 10px -2px rgba(79, 70, 229, 0.35);
}

body:not(.lockscreen) .content .box.box-warning .box-header > i {
  background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);
  color: #ffffff !important;
  box-shadow: 0 4px 10px -2px rgba(217, 119, 6, 0.35);
}

body:not(.lockscreen) .content .box.box-success .box-header > i {
  background: linear-gradient(135deg, #059669 0%, #10b981 100%);
  color: #ffffff !important;
  box-shadow: 0 4px 10px -2px rgba(5, 150, 105, 0.35);
}

body:not(.lockscreen) .content .box.box-danger .box-header > i {
  background: linear-gradient(135deg, #e11d48 0%, #f43f5e 100%);
  color: #ffffff !important;
  box-shadow: 0 4px 10px -2px rgba(225, 29, 72, 0.35);
}

body:not(.lockscreen) .content .box-header .box-title {
  font-size: 16px !important;
  font-weight: 800 !important;
  color: #1e1b4b;
  letter-spacing: -0.015em;
  margin: 0;
}

body:not(.lockscreen) .content .box-header .box-tools {
  position: static !important;
  margin-left: auto;
}

body:not(.lockscreen) .content .box-body {
  padding: 18px 22px 22px !important;
}

body:not(.lockscreen) .content .box-footer {
  background: #f8fafc;
  border-top: 1px solid #e2e8f0;
  padding: 14px 22px;
}

body:not(.lockscreen) .content .nav-tabs-custom {
  background: #ffffff;
  border-radius: 16px !important;
  border: 1px solid #d5dfec;
  box-shadow: 0 10px 28px -12px rgba(15, 23, 42, 0.1);
  overflow: hidden;
}

body:not(.lockscreen) .content .nav-tabs-custom > .nav-tabs {
  background: #f8faff;
  border-bottom: 1px solid #dbe4f0;
  padding: 8px 14px 0;
}

body:not(.lockscreen) .content .nav-tabs-custom > .nav-tabs > li > a {
  border-radius: 10px 10px 0 0;
  font-weight: 600;
  color: #475569;
  font-size: 13.5px;
}

body:not(.lockscreen) .content .nav-tabs-custom > .nav-tabs > li.active {
  border-top-color: #4f46e5;
}

body:not(.lockscreen) .content .nav-tabs-custom > .nav-tabs > li.active > a {
  color: #0f172a;
  font-weight: 700;
}

body:not(.lockscreen) .content .nav-tabs-custom > .tab-content {
  padding: 20px 22px;
}

/* Vertical Settings Tabs */
body:not(.lockscreen) .content .pos-tab-container,
body:not(.lockscreen) .content div.bhoechie-tab-container {
  border-radius: 18px !important;
  border: 1px solid #e2e8f0 !important;
  box-shadow: 0 12px 32px -14px rgba(15, 23, 42, 0.08) !important;
  overflow: hidden;
  background: #ffffff;
}

body:not(.lockscreen) .content div.pos-tab-menu,
body:not(.lockscreen) .content div.bhoechie-tab-menu {
  background: #f8fafc;
  border-right: 1px solid #e2e8f0;
  padding: 12px 10px !important;
}

body:not(.lockscreen) .content div.pos-tab-menu div.list-group > a,
body:not(.lockscreen) .content div.bhoechie-tab-menu div.list-group > a {
  border: none !important;
  border-radius: 10px !important;
  margin-bottom: 4px;
  padding: 11px 12px !important;
  font-size: 13px;
  font-weight: 600;
  color: #475569;
  background: transparent;
  transition: background-color 0.16s ease, color 0.16s ease;
}

body:not(.lockscreen) .content div.pos-tab-menu div.list-group > a:hover,
body:not(.lockscreen) .content div.bhoechie-tab-menu div.list-group > a:hover {
  background: #eff6ff;
  color: #1d4ed8;
}

body:not(.lockscreen) .content div.pos-tab-menu div.list-group > a.active,
body:not(.lockscreen) .content div.bhoechie-tab-menu div.list-group > a.active {
  background: linear-gradient(135deg, #2563eb 0%, #0d9488 100%) !important;
  color: #ffffff !important;
  box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.45);
}

body:not(.lockscreen) .content div.pos-tab-menu div.list-group > a.active::after,
body:not(.lockscreen) .content div.bhoechie-tab-menu div.list-group > a.active::after {
  display: none !important;
}

body:not(.lockscreen) .content div.pos-tab-content,
body:not(.lockscreen) .content div.bhoechie-tab-content {
  padding: 22px 24px !important;
}

body:not(.lockscreen) .content .info-box,
body:not(.lockscreen) .content .small-box {
  border-radius: 16px !important;
  border: 1px solid #e2e8f0;
  box-shadow: 0 10px 26px -12px rgba(15, 23, 42, 0.1);
  overflow: hidden;
}

body:not(.lockscreen) .content .alert,
body:not(.lockscreen) .content .callout {
  border-radius: 14px !important;
  box-shadow: 0 6px 20px -10px rgba(15, 23, 42, 0.12);
}

body:not(.lockscreen) .content .label,
body:not(.lockscreen) .content .badge {
  border-radius: 999px !important;
  padding: 4px 10px !important;
  font-size: 11.5px !important;
  font-weight: 700 !important;
  letter-spacing: 0.01em;
}

/* --------------------------------------------------------------------------
   Filter Accordions (#collapseFilter) - Even Multi-Row Grid Alignment
   -------------------------------------------------------------------------- */
body:not(.lockscreen) .content #collapseFilter > .box-body {
  display: flex;
  flex-wrap: wrap;
  align-items: flex-end;
  row-gap: 4px;
}

body:not(.lockscreen) .content #collapseFilter > .box-body::before,
body:not(.lockscreen) .content #collapseFilter > .box-body::after {
  display: none !important;
}

body:not(.lockscreen) .content #collapseFilter > .box-body > [class*="col-"] {
  margin-bottom: 12px;
}

body:not(.lockscreen) .content #collapseFilter > .box-body > [class*="col-"] > .form-group {
  margin-bottom: 0;
}

/* Prevent staggered / uneven Bootstrap 3 multi-column form rows across all pages */
body:not(.lockscreen) .content .box-body > .row:has(> [class*="col-"]),
body:not(.lockscreen) .modal-body > .row:has(> [class*="col-"]) {
  display: flex;
  flex-wrap: wrap;
  align-items: flex-start;
}

body:not(.lockscreen) .content .box-body > .row:has(> [class*="col-"])::before,
body:not(.lockscreen) .content .box-body > .row:has(> [class*="col-"])::after,
body:not(.lockscreen) .modal-body > .row:has(> [class*="col-"])::before,
body:not(.lockscreen) .modal-body > .row:has(> [class*="col-"])::after {
  display: none !important;
}

body:not(.lockscreen) .content .box-body > .row > .clearfix,
body:not(.lockscreen) .modal-body > .row > .clearfix {
  flex-basis: 100%;
  width: 100%;
  height: 0;
}

body:not(.lockscreen) .content .box-body > .row > [class*="col-"].pull-right,
body:not(.lockscreen) .modal-body > .row > [class*="col-"].pull-right {
  margin-left: auto;
}

body:not(.lockscreen) .content #collapseFilter > .box-body .checkbox {
  margin: 0;
  min-height: 40px;
  display: inline-flex;
  align-items: center;
  min-width: 100%;
  width: max-content;
  max-width: 100%;
  padding: 6px 16px 6px 14px;
  border-radius: 10px;
  background: #f8fafc;
  border: 1.5px solid #e2e8f0;
  overflow: visible;
}

body:not(.lockscreen) .content #collapseFilter > .box-body .checkbox label {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding-left: 2px !important;
  margin: 0;
  cursor: pointer;
}

body:not(.lockscreen) .content #collapseFilter > .box-body .checkbox .icheckbox_square-blue {
  flex-shrink: 0;
}

body:not(.lockscreen) .content #collapseFilter > .box-body .checkbox label br {
  display: none;
}

/* --------------------------------------------------------------------------
   Modern DataTables, Toolbars, ScrollX Tables & Action Pill Buttons
   -------------------------------------------------------------------------- */
body:not(.lockscreen) .content .dataTables_wrapper > .row:first-child {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 12px;
  margin: 0 0 16px !important;
}

body:not(.lockscreen) .content .dataTables_wrapper > .row:first-child::before,
body:not(.lockscreen) .content .dataTables_wrapper > .row:first-child::after,
body:not(.lockscreen) .content .dataTables_wrapper > .row:last-child::before,
body:not(.lockscreen) .content .dataTables_wrapper > .row:last-child::after {
  display: none !important;
}

body:not(.lockscreen) .content .dataTables_wrapper > .row:first-child > div {
  width: auto !important;
  float: none !important;
  padding: 0 !important;
  text-align: left !important;
}

body:not(.lockscreen) .content .dataTables_wrapper > .row:last-child {
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 12px;
  margin: 14px 0 0 !important;
}

body:not(.lockscreen) .content .dataTables_wrapper > .row:last-child > div {
  width: auto !important;
  float: none !important;
  padding: 0 !important;
}

body:not(.lockscreen) .content .dataTables_wrapper .dataTables_length label,
body:not(.lockscreen) .content .dataTables_wrapper .dataTables_filter label {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  margin: 0 !important;
  font-weight: 600;
  color: #475569;
  font-size: 13px;
}

body:not(.lockscreen) .content .dt-buttons.btn-group {
  display: inline-flex !important;
  flex-wrap: wrap;
  align-items: center;
  justify-content: center;
  gap: 6px;
}

body:not(.lockscreen) .content .dt-buttons.btn-group > .btn {
  float: none !important;
  margin: 0 !important;
  border-radius: 9px !important;
  background: #f4f7fe !important;
  border: 1.5px solid #c7d2fe !important;
  color: #3730a3 !important;
  font-size: 12.5px !important;
  font-weight: 600 !important;
  padding: 6px 12px !important;
  box-shadow: 0 2px 6px -2px rgba(79, 70, 229, 0.12) !important;
  transition: all 0.16s ease;
}

body:not(.lockscreen) .content .dt-buttons.btn-group > .btn:hover {
  background: #4f46e5 !important;
  border-color: #4338ca !important;
  color: #ffffff !important;
}

body:not(.lockscreen) .content .table-responsive.pos-dt-has-scroll,
body:not(.lockscreen) .content .table-responsive:has(.dataTables_scroll) {
  overflow-x: visible !important;
  width: 100%;
  max-width: 100%;
}

body:not(.lockscreen) .content .pos-dt-scroll-wrap {
  width: 100%;
  max-width: 100%;
  overflow-x: auto !important;
  border: 1px solid #d5dfec;
  border-radius: 14px;
  background: #ffffff;
}

body:not(.lockscreen) .content .pos-dt-scroll-wrap > table.dataTable {
  border: none !important;
  border-radius: 0 !important;
  margin-top: 0 !important;
  margin-bottom: 0 !important;
}

body:not(.lockscreen) .content .pos-dt-scroll-wrap::-webkit-scrollbar {
  height: 8px;
  width: 8px;
}

body:not(.lockscreen) .content .pos-dt-scroll-wrap::-webkit-scrollbar-track {
  background: #f1f5f9;
  border-radius: 999px;
}

body:not(.lockscreen) .content .pos-dt-scroll-wrap::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 999px;
}

body:not(.lockscreen) .content .dataTables_scroll {
  border: 1px solid #d5dfec;
  border-radius: 14px;
  overflow: hidden;
  background: #ffffff;
}

body:not(.lockscreen) .content .dataTables_scrollBody {
  min-height: 200px;
}

body:not(.lockscreen) .content .dataTables_scrollBody::-webkit-scrollbar,
body:not(.lockscreen) .content .table-responsive::-webkit-scrollbar {
  height: 8px;
  width: 8px;
}

body:not(.lockscreen) .content .dataTables_scrollBody::-webkit-scrollbar-track,
body:not(.lockscreen) .content .table-responsive::-webkit-scrollbar-track {
  background: #f1f5f9;
  border-radius: 999px;
}

body:not(.lockscreen) .content .dataTables_scrollBody::-webkit-scrollbar-thumb,
body:not(.lockscreen) .content .table-responsive::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 999px;
}

body:not(.lockscreen) .content .dataTables_scrollBody::-webkit-scrollbar-thumb:hover,
body:not(.lockscreen) .content .table-responsive::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}

body:not(.lockscreen) .content .dataTables_scroll table.dataTable {
  border: none !important;
  border-radius: 0 !important;
  margin-top: 0 !important;
  margin-bottom: 0 !important;
}

body:not(.lockscreen) .content .dataTables_scrollHead th,
body:not(.lockscreen) .content .dataTables_scrollBody th,
body:not(.lockscreen) .content .dataTables_scrollBody td,
body:not(.lockscreen) .content .dataTables_scrollFoot td,
body:not(.lockscreen) .content .table-responsive > table.dataTable th,
body:not(.lockscreen) .content .table-responsive > table.dataTable td,
body:not(.lockscreen) .content .pos-dt-scroll-wrap table.dataTable th,
body:not(.lockscreen) .content .pos-dt-scroll-wrap table.dataTable td {
  white-space: nowrap;
}

body:not(.lockscreen) .content .display_currency,
body:not(.lockscreen) .content .contact_due,
body:not(.lockscreen) .content .return_due {
  white-space: nowrap;
}

body:not(.lockscreen) .content .dataTables_scrollFoot {
  border-top: 1px solid #e2e8f0;
  background: #f8fafc;
}

body:not(.lockscreen) .content .table tfoot tr.footer-total,
body:not(.lockscreen) .content .table tfoot tr.bg-gray {
  background-color: #f8fafc !important;
  color: #0f172a !important;
  font-size: 13.5px !important;
  font-weight: 700;
}

body:not(.lockscreen) .content .table tfoot td {
  border-top: 1px solid #e2e8f0 !important;
  padding: 12px 14px !important;
}

body:not(.lockscreen) .content table.dataTable,
body:not(.lockscreen) .content .table {
  border-collapse: separate !important;
  border-spacing: 0;
  border: 1px solid #f1f5f9 !important;
  border-radius: 12px;
}

body:not(.lockscreen) .content .dropdown-menu {
  border-radius: 12px !important;
  border: 1px solid #cbd5e1 !important;
  box-shadow: 0 18px 40px -10px rgba(30, 27, 75, 0.24) !important;
  padding: 6px !important;
  z-index: 9999 !important;
}

body:not(.lockscreen) .content .dropdown-menu > li > a {
  border-radius: 8px;
  padding: 7px 12px;
  font-size: 13px;
  font-weight: 500;
  color: #334155;
  transition: background-color 0.14s ease, color 0.14s ease;
}

body:not(.lockscreen) .content .dropdown-menu > li > a:hover {
  background-color: #eff6ff;
  color: #1d4ed8;
}

body:not(.lockscreen) .content .table > thead > tr > th {
  background: linear-gradient(180deg, #e7eefb 0%, #dce6f8 100%) !important;
  color: #1e1b4b !important;
  font-size: 11.5px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.045em;
  border-bottom: 2px solid #b9c9ea !important;
  border-top: none !important;
  border-left: none !important;
  border-right: none !important;
  padding: 13px 14px;
  vertical-align: middle !important;
}

body:not(.lockscreen) .content table.dataTable > thead > tr > th.sorting,
body:not(.lockscreen) .content table.dataTable > thead > tr > th.sorting_asc,
body:not(.lockscreen) .content table.dataTable > thead > tr > th.sorting_desc {
  padding-right: 30px !important;
}

body:not(.lockscreen) .content table.dataTable > thead .sorting::after,
body:not(.lockscreen) .content table.dataTable > thead .sorting_asc::after,
body:not(.lockscreen) .content table.dataTable > thead .sorting_desc::after {
  top: 50% !important;
  bottom: auto !important;
  transform: translateY(-50%);
  right: 9px !important;
}

body:not(.lockscreen) .content .table > tbody > tr > td {
  color: #0f172a;
  font-size: 13.5px;
  font-weight: 500;
  border-top: 1px solid #e2e8f0 !important;
  border-left: none !important;
  border-right: none !important;
  padding: 12px 14px !important;
  vertical-align: middle !important;
}

body:not(.lockscreen) .content .table-striped > tbody > tr:nth-of-type(odd) {
  background-color: #ffffff;
}

body:not(.lockscreen) .content .table-striped > tbody > tr:nth-of-type(even) {
  background-color: #f8fafc;
}

body:not(.lockscreen) .content .table > tbody > tr:hover {
  background-color: #eef2ff !important;
}

body:not(.lockscreen) .content .dataTables_wrapper .dataTables_filter input,
body:not(.lockscreen) .content .dataTables_wrapper .dataTables_length select {
  height: 36px;
  border-radius: 10px !important;
  border: 1.5px solid #cbd5e1 !important;
  background-color: #ffffff !important;
  color: #0f172a;
  padding: 4px 12px;
  font-size: 13px;
  box-shadow: none !important;
  transition: border-color 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
}

body:not(.lockscreen) .content .dataTables_wrapper .dataTables_filter input:focus,
body:not(.lockscreen) .content .dataTables_wrapper .dataTables_length select:focus {
  border-color: #4f46e5 !important;
  background-color: #ffffff !important;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14) !important;
  outline: none;
}

body:not(.lockscreen) .content .dataTables_wrapper .dataTables_info {
  font-size: 13px;
  color: #475569;
  font-weight: 500;
  padding-top: 10px;
}

body:not(.lockscreen) .content .dataTables_wrapper .dataTables_paginate .paginate_button {
  border-radius: 8px !important;
  border: none !important;
  font-size: 12.5px;
  font-weight: 600;
}

body:not(.lockscreen) .content .dataTables_wrapper .dataTables_paginate .paginate_button.current {
  background: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%) !important;
  color: #ffffff !important;
  border: none !important;
}

body:not(.lockscreen) .content table.dataTable td .btn.btn-xs {
  padding: 5px 11px !important;
  margin: 2px 4px 2px 0 !important;
  border-radius: 8px !important;
  font-size: 12px !important;
  font-weight: 600 !important;
  border-width: 1.5px !important;
  box-shadow: none !important;
  display: inline-flex;
  align-items: center;
  gap: 5px;
  transition: all 0.16s ease;
}

body:not(.lockscreen) .content table.dataTable td .btn-xs.btn-primary {
  background: #e0e7ff !important;
  border-color: #a5b4fc !important;
  color: #3730a3 !important;
}

body:not(.lockscreen) .content table.dataTable td .btn-xs.btn-primary:hover {
  background: #4f46e5 !important;
  border-color: #4f46e5 !important;
  color: #ffffff !important;
}

body:not(.lockscreen) .content table.dataTable td .btn-xs.btn-info {
  background: #e0f2fe !important;
  border-color: #7dd3fc !important;
  color: #0369a1 !important;
}

body:not(.lockscreen) .content table.dataTable td .btn-xs.btn-info:hover {
  background: #0284c7 !important;
  border-color: #0284c7 !important;
  color: #ffffff !important;
}

body:not(.lockscreen) .content table.dataTable td .btn-xs.btn-danger {
  background: #fee2e2 !important;
  border-color: #fca5a5 !important;
  color: #b91c1c !important;
}

body:not(.lockscreen) .content table.dataTable td .btn-xs.btn-danger:hover {
  background: #dc2626 !important;
  border-color: #dc2626 !important;
  color: #ffffff !important;
}

body:not(.lockscreen) .content table.dataTable td .btn-xs.btn-success {
  background: #d1fae5 !important;
  border-color: #6ee7b7 !important;
  color: #047857 !important;
}

body:not(.lockscreen) .content table.dataTable td .btn-xs.btn-success:hover {
  background: #059669 !important;
  border-color: #059669 !important;
  color: #ffffff !important;
}

body:not(.lockscreen) .content table.dataTable td .btn-xs.btn-warning {
  background: #fef3c7 !important;
  border-color: #fcd34d !important;
  color: #92400e !important;
}

body:not(.lockscreen) .content table.dataTable td .btn-xs.btn-warning:hover {
  background: #d97706 !important;
  border-color: #d97706 !important;
  color: #ffffff !important;
}

body:not(.lockscreen) .content table.dataTable td .btn-xs.btn-default {
  background: #f1f5f9 !important;
  border-color: #cbd5e1 !important;
  color: #1e293b !important;
}

body:not(.lockscreen) .content table.dataTable td .btn-xs.btn-default:hover {
  background: #e2e8f0 !important;
  color: #0f172a !important;
}

/* --------------------------------------------------------------------------
   Forms, Inputs, Select2, Buttons & Modals
   -------------------------------------------------------------------------- */
body:not(.lockscreen) .content .dataTables_wrapper .dataTables_length select,
body:not(.lockscreen) .content select.form-control:not([multiple]):not([size]),
body:not(.lockscreen) .modal-content select.form-control:not([multiple]):not([size]) {
  -webkit-appearance: none !important;
  -moz-appearance: none !important;
  appearance: none !important;
  padding: 0 30px 0 11px !important;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23475569' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") !important;
  background-repeat: no-repeat !important;
  background-position: right 10px center !important;
  background-size: 13px 13px !important;
  height: 40px !important;
  line-height: 38px !important;
  white-space: nowrap !important;
  overflow: hidden !important;
  text-overflow: ellipsis !important;
  width: 100%;
}

body:not(.lockscreen) .content .input-group > select.form-control:not([multiple]):not([size]),
body:not(.lockscreen) .modal-content .input-group > select.form-control:not([multiple]):not([size]) {
  display: table-cell !important;
}

body:not(.lockscreen) .content input[id*="date_range"],
body:not(.lockscreen) .content input[name*="date_range"] {
  font-size: 12.5px !important;
  padding: 6px 10px !important;
}

body:not(.lockscreen) .content .dataTables_wrapper .dataTables_length select,
body:not(.lockscreen) .content select.form-control.input-sm:not([multiple]):not([size]) {
  min-width: 74px;
  width: auto !important;
  display: inline-block !important;
  height: 34px !important;
  line-height: 32px !important;
  padding-left: 11px !important;
}

body:not(.lockscreen) .content .form-control,
body:not(.lockscreen) .modal-content .form-control {
  height: 40px;
  border-radius: 10px !important;
  border: 1.5px solid #b8c6de !important;
  background-color: #ffffff;
  color: #0f172a;
  font-size: 13.5px;
  box-shadow: none !important;
  transition: border-color 0.18s ease, background-color 0.18s ease, box-shadow 0.18s ease;
}

body:not(.lockscreen) .content .form-control.input-sm,
body:not(.lockscreen) .modal-content .form-control.input-sm {
  height: 34px;
}

body:not(.lockscreen) .content textarea.form-control,
body:not(.lockscreen) .modal-content textarea.form-control {
  height: auto;
}

body:not(.lockscreen) .content .form-control:focus,
body:not(.lockscreen) .modal-content .form-control:focus {
  border-color: #2563eb !important;
  background-color: #ffffff;
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12) !important;
}

body:not(.lockscreen) .content label,
body:not(.lockscreen) .modal-content label {
  font-size: 13px;
  font-weight: 600;
  color: #334155;
}

body:not(.lockscreen) .content .input-group-addon,
body:not(.lockscreen) .modal-content .input-group-addon {
  border: 1.5px solid #e2e8f0 !important;
  background: #f8fafc !important;
  color: #64748b;
  border-radius: 0 !important;
}

body:not(.lockscreen) .content .input-group-addon:first-child,
body:not(.lockscreen) .modal-content .input-group-addon:first-child {
  border-radius: 10px 0 0 10px !important;
  border-right: 0 !important;
}

body:not(.lockscreen) .content .input-group-addon:last-child,
body:not(.lockscreen) .modal-content .input-group-addon:last-child {
  border-radius: 0 10px 10px 0 !important;
  border-left: 0 !important;
}

body:not(.lockscreen) .content .input-group > .form-control:not(:first-child),
body:not(.lockscreen) .modal-content .input-group > .form-control:not(:first-child) {
  border-top-left-radius: 0 !important;
  border-bottom-left-radius: 0 !important;
}

body:not(.lockscreen) .content .input-group > .form-control:not(:last-child),
body:not(.lockscreen) .modal-content .input-group > .form-control:not(:last-child) {
  border-top-right-radius: 0 !important;
  border-bottom-right-radius: 0 !important;
}

body:not(.lockscreen) .content .input-group > .select2-container--default .select2-selection--single,
body:not(.lockscreen) .modal-content .input-group > .select2-container--default .select2-selection--single {
  border-radius: 0 !important;
}

body:not(.lockscreen) .content .input-group > .select2-container--default:first-child .select2-selection--single,
body:not(.lockscreen) .modal-content .input-group > .select2-container--default:first-child .select2-selection--single {
  border-top-left-radius: 10px !important;
  border-bottom-left-radius: 10px !important;
}

body:not(.lockscreen) .content .input-group > .select2-container--default:last-child .select2-selection--single,
body:not(.lockscreen) .modal-content .input-group > .select2-container--default:last-child .select2-selection--single {
  border-top-right-radius: 10px !important;
  border-bottom-right-radius: 10px !important;
}

body:not(.lockscreen) .content .input-group-btn > .btn,
body:not(.lockscreen) .modal-content .input-group-btn > .btn {
  height: 40px;
  border: 1.5px solid #e2e8f0 !important;
  border-left: 0 !important;
  border-radius: 0 10px 10px 0 !important;
  box-shadow: none !important;
}

body:not(.lockscreen) .content .input-group-btn:first-child > .btn,
body:not(.lockscreen) .modal-content .input-group-btn:first-child > .btn {
  border-left: 1.5px solid #e2e8f0 !important;
  border-right: 0 !important;
  border-radius: 10px 0 0 10px !important;
}

body:not(.lockscreen) .content .select2-container--default .select2-selection--single,
body:not(.lockscreen) .modal-content .select2-container--default .select2-selection--single {
  height: 40px !important;
  border-radius: 10px !important;
  border: 1.5px solid #e2e8f0 !important;
  background-color: #f8fafc !important;
}

body:not(.lockscreen) .content .select2-container--default .select2-selection--single .select2-selection__rendered,
body:not(.lockscreen) .modal-content .select2-container--default .select2-selection--single .select2-selection__rendered {
  line-height: 37px !important;
  color: #0f172a;
}

body:not(.lockscreen) .content .select2-container--default .select2-selection--single .select2-selection__arrow,
body:not(.lockscreen) .modal-content .select2-container--default .select2-selection--single .select2-selection__arrow {
  height: 38px !important;
}

body:not(.lockscreen) .content .select2-container--default .select2-selection--multiple,
body:not(.lockscreen) .modal-content .select2-container--default .select2-selection--multiple {
  border-radius: 10px !important;
  border: 1.5px solid #e2e8f0 !important;
  background-color: #f8fafc !important;
  min-height: 40px;
}

body:not(.lockscreen) .content .btn:not(.btn-xs):not(.pos-date-btn),
body:not(.lockscreen) .modal-content .btn:not(.btn-xs) {
  border-radius: 10px !important;
  font-weight: 600;
  transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
}

body:not(.lockscreen) .content .btn-primary:not(.btn-xs),
body:not(.lockscreen) .modal-content .btn-primary:not(.btn-xs),
.pos-submit-primary {
  background: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%) !important;
  border: none !important;
  color: #ffffff !important;
  box-shadow: 0 8px 18px -6px rgba(79, 70, 229, 0.45) !important;
}

body:not(.lockscreen) .content .btn-primary:not(.btn-xs):hover,
body:not(.lockscreen) .modal-content .btn-primary:not(.btn-xs):hover,
.pos-submit-primary:hover {
  transform: translateY(-1px);
  filter: brightness(1.06);
  box-shadow: 0 12px 24px -6px rgba(79, 70, 229, 0.55) !important;
  color: #ffffff !important;
}

body:not(.lockscreen) .content .btn-success:not(.btn-xs),
body:not(.lockscreen) .modal-content .btn-success:not(.btn-xs) {
  background: linear-gradient(135deg, #059669 0%, #10b981 100%) !important;
  border: none !important;
  color: #ffffff !important;
}

/* --------------------------------------------------------------------------
   Popups: Bootstrap Modals, SweetAlert, Popovers, Select2 & Toastr
   -------------------------------------------------------------------------- */
.modal-backdrop.in {
  background-color: rgba(15, 23, 42, 0.46) !important;
  opacity: 1 !important;
  backdrop-filter: blur(4px);
}

.modal {
  z-index: 1055 !important;
}

.modal-dialog {
  margin: 36px auto;
}

.modal.in .modal-dialog {
  animation: posModalPop 0.22s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes posModalPop {
  from {
    opacity: 0;
    transform: translateY(10px) scale(0.985);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

.modal-content {
  border-radius: 18px !important;
  border: 1.5px solid #c7d2fe !important;
  border-top: 4px solid #4f46e5 !important;
  box-shadow:
    0 24px 60px -14px rgba(30, 27, 75, 0.28),
    0 8px 20px -6px rgba(30, 27, 75, 0.12) !important;
  overflow: hidden;
  background: #ffffff !important;
}

.modal-header {
  background: linear-gradient(125deg, #e0e7ff 0%, #ede9fe 52%, #dff5f2 100%) !important;
  border-bottom: 1.5px solid #c7d2fe !important;
  padding: 18px 24px !important;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}

.modal-header::before,
.modal-header::after {
  display: none !important;
}

.modal-title {
  order: 1;
  margin: 0 !important;
  font-size: 17px !important;
  font-weight: 800 !important;
  letter-spacing: -0.015em;
  color: #1e1b4b !important;
  line-height: 1.35;
}

.modal-header .close {
  order: 2;
  margin: 0 !important;
  width: 32px;
  height: 32px;
  border-radius: 9px;
  background: #ffffff !important;
  border: 1.5px solid #c7d2fe !important;
  color: #3730a3 !important;
  opacity: 1 !important;
  text-shadow: none !important;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 19px;
  font-weight: 600;
  line-height: 1;
  transition: background-color 0.16s ease, border-color 0.16s ease, color 0.16s ease, transform 0.16s ease;
}

.modal-header .close:hover,
.modal-header .close:focus {
  background: #fee2e2 !important;
  border-color: #fca5a5 !important;
  color: #dc2626 !important;
  transform: scale(1.05);
  outline: none;
}

.modal-body {
  padding: 22px 24px !important;
  background: #ffffff !important;
}

.modal-footer {
  background: #f8fafc !important;
  border-top: 1px solid #e2e8f0 !important;
  padding: 15px 24px !important;
  display: flex;
  align-items: center;
  justify-content: flex-end;
  gap: 10px;
  flex-wrap: wrap;
}

.modal-footer::before,
.modal-footer::after {
  display: none !important;
}

.modal-footer .btn {
  margin: 0 !important;
  padding: 9px 20px !important;
  border-radius: 10px !important;
  font-size: 13.5px !important;
  font-weight: 600 !important;
}

.modal-footer .btn-default {
  background: #ffffff !important;
  border: 1.5px solid #cbd5e1 !important;
  color: #334155 !important;
}

.modal-footer .btn-default:hover {
  background: #f1f5f9 !important;
  border-color: #94a3b8 !important;
  color: #0f172a !important;
}

/* Select2 dropdowns inside modals */
.select2-container--open .select2-dropdown {
  z-index: 1065 !important;
  border-radius: 12px !important;
  border: 1px solid #cbd5e1 !important;
  box-shadow: 0 18px 40px -12px rgba(15, 23, 42, 0.22) !important;
  overflow: hidden;
}

/* SweetAlert Popups */
.swal-overlay {
  background-color: rgba(15, 23, 42, 0.62) !important;
  backdrop-filter: blur(4px);
}

.swal-modal {
  border-radius: 20px !important;
  border: 1px solid #e2e8f0;
  box-shadow: 0 28px 65px -15px rgba(15, 23, 42, 0.35) !important;
  padding: 12px 10px 20px !important;
  font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}

.swal-title {
  color: #0f172a !important;
  font-weight: 800 !important;
  font-size: 21px !important;
}

.swal-text {
  color: #475569 !important;
  font-size: 14.5px !important;
}

.swal-button {
  border-radius: 10px !important;
  font-weight: 700 !important;
  padding: 10px 22px !important;
  box-shadow: none !important;
}

.swal-button--confirm {
  background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%) !important;
}

.swal-button--danger {
  background: linear-gradient(135deg, #dc2626 0%, #e11d48 100%) !important;
}

.swal-button--cancel {
  background: #f1f5f9 !important;
  color: #334155 !important;
}

/* Popovers (Calculator, Tour, Tooltips) & Toastr */
.popover {
  border-radius: 16px !important;
  border: 1px solid #e2e8f0 !important;
  box-shadow: 0 20px 45px -12px rgba(15, 23, 42, 0.24) !important;
  padding: 0 !important;
  overflow: hidden;
}

.popover-title {
  background: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%) !important;
  color: #ffffff !important;
  border-bottom: none !important;
  font-weight: 700 !important;
  padding: 10px 14px !important;
}

#toast-container > div {
  border-radius: 12px !important;
  box-shadow: 0 14px 32px -8px rgba(15, 23, 42, 0.28) !important;
  opacity: 0.97 !important;
}

/* DatePickers, DateRangePickers & Autocomplete Menus */
.daterangepicker,
.datepicker.datepicker-dropdown {
  border-radius: 16px !important;
  border: 1px solid #e2e8f0 !important;
  box-shadow: 0 22px 50px -12px rgba(15, 23, 42, 0.24) !important;
  padding: 10px !important;
}

.daterangepicker .ranges li {
  border-radius: 8px;
  font-weight: 500;
}

.daterangepicker .ranges li.active,
.daterangepicker td.active,
.daterangepicker td.active:hover,
.datepicker table tr td.active.active {
  background: #2563eb !important;
  border-color: #2563eb !important;
  border-radius: 8px;
}

.ui-autocomplete {
  border-radius: 14px !important;
  border: 1px solid #e2e8f0 !important;
  box-shadow: 0 18px 42px -12px rgba(15, 23, 42, 0.22) !important;
  padding: 6px !important;
  background: #ffffff !important;
}

.ui-autocomplete .ui-menu-item > div,
.ui-autocomplete .ui-menu-item > a {
  border-radius: 9px;
  padding: 8px 12px !important;
  font-size: 13px;
  font-weight: 500;
  border: none !important;
}

.ui-autocomplete .ui-state-active,
.ui-autocomplete .ui-menu-item > div:hover {
  background: #eff6ff !important;
  color: #1d4ed8 !important;
}

/* --------------------------------------------------------------------------
   POS Terminal Screen (body.lockscreen) & Restaurant/Kitchen Polish
   -------------------------------------------------------------------------- */
body.lockscreen {
  background: #eef2f7 !important;
}

body.lockscreen .pos-header {
  background: #ffffff !important;
  color: #0f172a !important;
  padding: 9px 16px !important;
  border-bottom: 1.5px solid #dbe4f0;
  box-shadow: 0 4px 16px -6px rgba(15, 23, 42, 0.08);
  margin-bottom: 10px;
}

body.lockscreen .pos-header p,
body.lockscreen .pos-header strong {
  color: #0f172a !important;
}

body.lockscreen .pos-header .btn {
  border-radius: 9px !important;
  border: 1px solid #cbd5e1 !important;
}

body.lockscreen .pos-header .btn-primary,
body.lockscreen .pos-header .btn-info {
  border: none !important;
}

body.lockscreen .content .box {
  border-radius: 16px !important;
  border: 1px solid #d5dfec !important;
  box-shadow: 0 10px 28px -12px rgba(15, 23, 42, 0.09) !important;
}

body.lockscreen .product_box {
  border-radius: 14px !important;
  border: 1px solid #e2e8f0 !important;
  background: #ffffff !important;
  padding: 8px 6px !important;
  box-shadow: 0 4px 12px -4px rgba(15, 23, 42, 0.06);
  transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
}

body.lockscreen .product_box:hover {
  transform: translateY(-2px);
  border-color: #3b82f6 !important;
  box-shadow: 0 10px 22px -8px rgba(37, 99, 235, 0.25);
}

body.lockscreen .pos-form-actions {
  background: rgba(255, 255, 255, 0.96) !important;
  backdrop-filter: blur(10px);
  border-top: 1px solid #e2e8f0 !important;
  box-shadow: 0 -8px 26px rgba(15, 23, 42, 0.08);
}

body.lockscreen .pos-form-actions .btn {
  border-radius: 10px !important;
  font-weight: 700 !important;
}

body.lockscreen .content .form-control {
  border-radius: 9px !important;
  border: 1.5px solid #e2e8f0 !important;
}

/* --------------------------------------------------------------------------
   Sell / Purchase Form Controls: multi-input, fileinput & product line table
   -------------------------------------------------------------------------- */
body:not(.lockscreen) .content .multi-input::after {
  content: '';
  display: table;
  clear: both;
}

body:not(.lockscreen) .content .multi-input input.width-40.form-control {
  width: 39% !important;
  padding: 6px 6px !important;
  font-size: 12px !important;
  border-top-right-radius: 0 !important;
  border-bottom-right-radius: 0 !important;
}

body:not(.lockscreen) .content .multi-input select.width-60.form-control {
  width: 61% !important;
  padding: 0 20px 0 6px !important;
  font-size: 12px !important;
  background-position: right 5px center !important;
  background-size: 11px 11px !important;
  border-left: 0 !important;
  border-top-left-radius: 0 !important;
  border-bottom-left-radius: 0 !important;
}

body:not(.lockscreen) .content .file-input .file-caption-main,
body:not(.lockscreen) .modal-content .file-input .file-caption-main {
  display: flex !important;
  align-items: stretch;
  width: 100% !important;
  max-width: 100% !important;
}

body:not(.lockscreen) .content .file-input .file-caption,
body:not(.lockscreen) .modal-content .file-input .file-caption {
  flex: 1 1 auto !important;
  min-width: 0 !important;
  width: auto !important;
  height: 40px !important;
  line-height: 26px !important;
  padding: 6px 10px !important;
  border-radius: 10px 0 0 10px !important;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

body:not(.lockscreen) .content .file-input .input-group-btn,
body:not(.lockscreen) .modal-content .file-input .input-group-btn {
  display: flex !important;
  width: auto !important;
  flex: 0 0 auto;
}

body:not(.lockscreen) .content .file-input .input-group-btn > .btn,
body:not(.lockscreen) .modal-content .file-input .input-group-btn > .btn {
  display: inline-flex !important;
  align-items: center;
  justify-content: center;
  gap: 5px;
  height: 40px !important;
  padding: 0 10px !important;
  font-size: 12px !important;
  white-space: nowrap !important;
  border-radius: 0 !important;
}

body:not(.lockscreen) .content .file-input .input-group-btn > .btn:last-child,
body:not(.lockscreen) .modal-content .file-input .input-group-btn > .btn:last-child,
body:not(.lockscreen) .content .file-input .btn-file,
body:not(.lockscreen) .modal-content .file-input .btn-file {
  border-radius: 0 10px 10px 0 !important;
}

body:not(.lockscreen) .content .file-input .btn-file .hidden-xs {
  display: inline !important;
}

body:not(.lockscreen) .content .pos_product_div > .table-responsive {
  overflow-x: auto !important;
  -webkit-overflow-scrolling: touch;
  width: 100%;
}

body:not(.lockscreen) .content #pos_table {
  min-width: 820px;
}

body:not(.lockscreen) .content #pos_table th,
body:not(.lockscreen) .content #pos_table td {
  vertical-align: middle !important;
  padding: 8px 6px !important;
}

body:not(.lockscreen) .content #pos_table th:first-child,
body:not(.lockscreen) .content #pos_table td:first-child {
  min-width: 185px;
}

body:not(.lockscreen) .content #pos_table td:nth-child(2) {
  min-width: 124px;
}

body:not(.lockscreen) .content #pos_table td .input-number .form-control {
  min-width: 48px;
  padding: 4px 5px !important;
  text-align: center;
  height: 36px !important;
}

body:not(.lockscreen) .content #pos_table td .input-number .input-group-btn > .btn {
  height: 36px !important;
  padding: 4px 7px !important;
}

body:not(.lockscreen) .content #pos_table td input.pos_unit_price,
body:not(.lockscreen) .content #pos_table td input.pos_unit_price_inc_tax,
body:not(.lockscreen) .content #pos_table td input.row_discount_amount {
  min-width: 88px;
  padding: 6px 7px !important;
  height: 36px !important;
}

body:not(.lockscreen) .content #pos_table td select.tax_id {
  min-width: 96px;
  height: 36px !important;
  line-height: 34px !important;
  padding: 0 22px 0 7px !important;
  background-position: right 6px center !important;
}

@media (max-width: 767px) {
  .modal-dialog {
    margin: 14px;
  }
  .modal-header {
    padding: 15px 18px !important;
  }
  .modal-body {
    padding: 18px !important;
  }
  .modal-footer {
    padding: 12px 18px !important;
  }
}

@media (max-width: 767px) {
  body .content-wrapper section.content-header.pos-home-hero,
  body .content-wrapper section.content-header.pos-page-hero,
  body:not(.lockscreen) .content-wrapper section.content-header:not(.pos-home-hero):not(.pos-page-hero) {
    padding: 20px 16px 64px !important;
  }
  body .content-wrapper section.content-header.pos-home-hero h1.pos-hero-title,
  body .content-wrapper section.content-header.pos-page-hero h1.pos-hero-title,
  body:not(.lockscreen) .content-wrapper section.content-header:not(.pos-home-hero):not(.pos-page-hero) > h1 {
    font-size: 21px !important;
  }
  body .content-wrapper section.content.pos-home-content,
  body .content-wrapper section.content.pos-page-content,
  body:not(.lockscreen) .content-wrapper section.content:not(.pos-home-content):not(.pos-page-content),
  body:not(.lockscreen) .content-wrapper section.content-header:not(.pos-home-hero):not(.pos-page-hero) + section.content:not(.pos-home-content):not(.pos-page-content) {
    padding: 0 14px 24px !important;
  }
}
</style>