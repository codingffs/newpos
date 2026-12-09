<style type="text/css">
.left-col {
  background: linear-gradient(145deg, rgba(15, 23, 42, 0.92) 0%, rgba(30, 41, 59, 0.88) 52%, rgba(15, 118, 110, 0.82) 100%), url("{{ asset('img/home-bg.jpg') }}");
  text-align: left;
  background-size: cover;
  background-position: center;
  position: relative;
  overflow: hidden;
}
.left-col-content {
  color: #fff;
  width: 100%;
  position: relative;
  z-index: 2;
}
.login-header {
  font-size: 27px;
  font-weight: 600;
}
.login-header a {
  color: #fff;
}
.form-header {
  font-size: 18px;
  margin: 16px 0;
}
.right-col {
  background: linear-gradient(160deg, #0f172a 0%, #162238 60%, #1e293b 100%);
  height: 100%;
  min-height: 100vh;
}
.right-col label {
  color: #fff;
}
.right-col a, .text-white a {
  color: #fff;
  font-weight: 600;
  font-size: 15px;
}
.right-col a:hover, .text-white a:hover {
  color: #cbd5e1;
}
.right-col-content {
  padding: 6% 14%;
  padding-bottom: 3%;
}
.right-col-content-register {
  padding: 2% 6%;
}

/* ==========================================================================
   Modern Auth2 & Login Page Redesign
   ========================================================================== */
body.auth2-body {
  font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
  margin: 0;
}

.auth2-container {
  padding-left: 0 !important;
  padding-right: 0 !important;
  overflow-x: hidden;
}

.auth2-row {
  margin-left: 0 !important;
  margin-right: 0 !important;
  min-height: 100vh;
}

.auth2-body .left-col {
  padding: 40px 44px;
  display: flex;
  flex-direction: column;
}

.left-col-bg-decor {
  position: absolute;
  inset: 0;
  pointer-events: none;
  z-index: 1;
}

.auth-grid-overlay {
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(255, 255, 255, 0.04) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
  background-size: 36px 36px;
  mask-image: radial-gradient(circle at 35% 45%, rgba(0, 0, 0, 0.9), transparent 78%);
}

.auth-orb {
  position: absolute;
  border-radius: 999px;
  filter: blur(60px);
  opacity: 0.45;
}

.auth-orb-1 {
  width: 280px;
  height: 280px;
  background: #3b82f6;
  top: -80px;
  left: -60px;
}

.auth-orb-2 {
  width: 320px;
  height: 320px;
  background: #14b8a6;
  bottom: -90px;
  right: -70px;
}

.auth2-body .left-col-content {
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  min-height: calc(100vh - 80px);
}

.auth-brand-top {
  text-align: left;
}

.auth-brand-link {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  text-decoration: none !important;
}

.auth-brand-logo {
  max-width: 170px;
  max-height: 54px;
  object-fit: contain;
  background: rgba(255, 255, 255, 0.95);
  padding: 6px 12px;
  border-radius: 12px;
}

.auth-brand-emblem {
  width: 44px;
  height: 44px;
  border-radius: 12px;
  background: linear-gradient(135deg, #3b82f6 0%, #14b8a6 100%);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 19px;
  color: #fff;
  box-shadow: 0 10px 24px rgba(20, 184, 166, 0.35);
}

.auth-brand-name {
  font-size: 22px;
  font-weight: 800;
  letter-spacing: -0.02em;
  color: #ffffff;
}

.auth-brand-subtitle {
  margin: 10px 0 0;
  font-size: 13px;
  font-weight: 500;
  color: rgba(226, 232, 240, 0.78);
}

.auth-hero-copy {
  margin: 28px 0;
}

.auth-hero-pill {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 6px 14px;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.11);
  border: 1px solid rgba(255, 255, 255, 0.18);
  color: #a5f3fc;
  font-size: 12px;
  font-weight: 600;
  letter-spacing: 0.03em;
  text-transform: uppercase;
  backdrop-filter: blur(8px);
}

.auth-hero-title {
  margin: 16px 0 12px;
  font-size: 32px;
  line-height: 1.2;
  font-weight: 800;
  letter-spacing: -0.03em;
  color: #ffffff;
}

.auth-hero-desc {
  margin: 0 0 26px;
  font-size: 15px;
  line-height: 1.6;
  font-weight: 400;
  color: rgba(226, 232, 240, 0.85);
  max-width: 420px;
}

.auth-feature-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
  max-width: 410px;
}

.auth-feature-item {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 12px 14px;
  border-radius: 14px;
  background: rgba(15, 23, 42, 0.45);
  border: 1px solid rgba(255, 255, 255, 0.12);
  backdrop-filter: blur(10px);
  transition: transform 0.2s ease, border-color 0.2s ease;
}

.auth-feature-item:hover {
  transform: translateX(4px);
  border-color: rgba(94, 234, 212, 0.4);
}

.auth-feature-icon {
  width: 38px;
  height: 38px;
  flex-shrink: 0;
  border-radius: 10px;
  background: rgba(59, 130, 246, 0.2);
  border: 1px solid rgba(96, 165, 250, 0.35);
  color: #93c5fd;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 15px;
}

.auth-feature-text {
  display: flex;
  flex-direction: column;
  line-height: 1.3;
}

.auth-feature-text strong {
  font-size: 14px;
  font-weight: 700;
  color: #f8fafc;
}

.auth-feature-text span {
  font-size: 12.5px;
  font-weight: 400;
  color: rgba(203, 213, 225, 0.82);
  margin-top: 2px;
}

.auth-brand-footer {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 12.5px;
  font-weight: 500;
  color: rgba(203, 213, 225, 0.72);
}

.auth-footer-dot {
  opacity: 0.5;
}

/* Right Workspace Shell */
.auth2-body .right-col {
  padding: 0;
}

.auth-right-shell {
  display: flex;
  flex-direction: column;
  width: 100%;
  min-height: 100vh;
  padding: 24px 36px 32px;
}

.auth-topbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  flex-wrap: wrap;
}

.auth-lang-wrap {
  position: relative;
  display: inline-flex;
  align-items: center;
}

.auth-lang-icon {
  position: absolute;
  left: 12px;
  font-size: 13px;
  color: #94a3b8;
  pointer-events: none;
  z-index: 2;
}

.auth-lang-select {
  height: 36px !important;
  line-height: 1.4 !important;
  padding: 6px 30px 6px 34px !important;
  min-width: 145px;
  border-radius: 10px !important;
  border: 1px solid rgba(255, 255, 255, 0.16) !important;
  background-color: rgba(255, 255, 255, 0.08) !important;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") !important;
  background-repeat: no-repeat !important;
  background-position: right 10px center !important;
  background-size: 13px 13px !important;
  -webkit-appearance: none !important;
  -moz-appearance: none !important;
  appearance: none !important;
  color: #f8fafc !important;
  font-size: 13px !important;
  font-weight: 500;
  box-shadow: none !important;
  cursor: pointer;
}

.auth-lang-select option {
  color: #0f172a;
  background: #ffffff;
}

.auth-topbar-actions {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
}

.auth-topbar-hint {
  font-size: 13.5px;
  font-weight: 500;
  color: rgba(226, 232, 240, 0.8);
}

.auth-register-btn {
  padding: 8px 16px !important;
  border-radius: 10px !important;
  background: rgba(255, 255, 255, 0.12) !important;
  border: 1px solid rgba(255, 255, 255, 0.22) !important;
  color: #ffffff !important;
  font-size: 13px !important;
  font-weight: 600 !important;
  transition: all 0.2s ease;
}

.auth-register-btn:hover {
  background: rgba(255, 255, 255, 0.2) !important;
  color: #ffffff !important;
}

.auth-pricing-link,
.auth-signin-link {
  font-size: 13.5px !important;
  font-weight: 600 !important;
  text-decoration: none !important;
}

.auth-main-content {
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

/* Light Elevated Workspace Specifically for Login Page */
body.auth-page-login .right-col {
  background:
    radial-gradient(circle at 85% 15%, rgba(59, 130, 246, 0.10), transparent 42%),
    radial-gradient(circle at 15% 88%, rgba(20, 184, 166, 0.09), transparent 40%),
    #f1f5f9;
}

body.auth-page-login .auth-lang-select {
  background-color: #ffffff !important;
  border: 1px solid #cbd5e1 !important;
  color: #1e293b !important;
  box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05) !important;
}

body.auth-page-login .auth-lang-icon {
  color: #64748b;
}

body.auth-page-login .auth-topbar-hint {
  color: #64748b;
}

body.auth-page-login .auth-register-btn {
  background: #ffffff !important;
  border: 1px solid #cbd5e1 !important;
  color: #0f172a !important;
  box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
}

body.auth-page-login .auth-register-btn:hover {
  background: #eff6ff !important;
  border-color: #3b82f6 !important;
  color: #1d4ed8 !important;
}

body.auth-page-login .auth-pricing-link {
  color: #2563eb !important;
}

.pos-login-wrapper {
  width: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 24px 0;
}

.pos-login-card {
  width: 100%;
  max-width: 440px;
  background: #ffffff;
  border-radius: 22px;
  padding: 38px 36px 34px;
  border: 1.5px solid #c7d2fe;
  border-top: 4px solid #4f46e5;
  box-shadow:
    0 24px 54px -16px rgba(30, 27, 75, 0.16),
    0 4px 14px -2px rgba(30, 27, 75, 0.05);
  animation: posCardFadeIn 0.35s ease-out;
}

@keyframes posCardFadeIn {
  from {
    opacity: 0;
    transform: translateY(10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.pos-mobile-brand {
  text-align: center;
  margin-bottom: 20px;
}

.pos-mobile-brand-link {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  font-size: 20px;
  font-weight: 800;
  color: #0f172a !important;
  text-decoration: none !important;
}

.pos-mobile-emblem {
  width: 38px;
  height: 38px;
  border-radius: 10px;
  background: linear-gradient(135deg, #2563eb 0%, #0d9488 100%);
  color: #fff;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 16px;
}

.pos-mobile-logo {
  max-height: 44px;
}

.pos-card-header {
  margin-bottom: 26px;
}

.pos-card-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 5px 11px;
  border-radius: 999px;
  background: #eff6ff;
  color: #2563eb;
  font-size: 11.5px;
  font-weight: 700;
  letter-spacing: 0.02em;
  text-transform: uppercase;
  margin-bottom: 12px;
}

.pos-card-title {
  margin: 0 0 6px;
  font-size: 26px;
  font-weight: 800;
  letter-spacing: -0.025em;
  color: #0f172a;
}

.pos-card-subtitle {
  margin: 0;
  font-size: 14px;
  font-weight: 400;
  color: #64748b;
  line-height: 1.5;
}

.pos-form-group {
  margin-bottom: 18px !important;
}

.pos-label-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 7px;
}

.pos-label-row .pos-field-label {
  margin-bottom: 0;
}

.auth-page-login .pos-login-card label.pos-field-label {
  display: block;
  font-size: 13px;
  font-weight: 600;
  color: #334155 !important;
  margin-bottom: 7px;
}

.auth-page-login .pos-login-card a.pos-forgot-link {
  font-size: 12.5px !important;
  font-weight: 600 !important;
  color: #2563eb !important;
  text-decoration: none;
  transition: color 0.15s ease;
}

.auth-page-login .pos-login-card a.pos-forgot-link:hover {
  color: #1d4ed8 !important;
  text-decoration: underline;
}

.pos-input-wrap {
  position: relative;
  display: flex;
  align-items: center;
}

.pos-input-icon {
  position: absolute;
  left: 15px;
  color: #94a3b8;
  font-size: 14px;
  pointer-events: none;
  transition: color 0.2s ease;
  z-index: 3;
}

.pos-input {
  width: 100%;
  height: 48px !important;
  padding: 10px 16px 10px 42px !important;
  border-radius: 12px !important;
  border: 1.5px solid #e2e8f0 !important;
  background-color: #f8fafc !important;
  color: #0f172a !important;
  font-size: 14.5px !important;
  font-weight: 500;
  box-shadow: none !important;
  transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease !important;
}

.pos-input-password {
  padding-right: 44px !important;
}

.pos-input::placeholder {
  color: #94a3b8;
  font-weight: 400;
}

.pos-input:focus {
  border-color: #2563eb !important;
  background-color: #ffffff !important;
  box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12) !important;
  outline: none;
}

.pos-input-wrap:focus-within .pos-input-icon {
  color: #2563eb;
}

.pos-form-group.has-error .pos-input {
  border-color: #ef4444 !important;
  background-color: #fef2f2 !important;
}

.pos-form-group.has-error .pos-input:focus {
  box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.12) !important;
}

.pos-form-group.has-error .pos-input-icon {
  color: #ef4444;
}

.pos-error-msg {
  display: flex;
  align-items: center;
  gap: 6px;
  margin-top: 6px !important;
  font-size: 12.5px;
  color: #dc2626 !important;
}

.pos-toggle-password {
  position: absolute;
  right: 8px;
  width: 34px;
  height: 34px;
  border: none;
  background: transparent;
  color: #64748b;
  border-radius: 8px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: color 0.15s ease, background-color 0.15s ease;
  z-index: 3;
}

.pos-toggle-password:hover {
  color: #0f172a;
  background-color: #e2e8f0;
}

.pos-toggle-password:focus {
  outline: none;
}

.pos-remember-group {
  margin: 6px 0 22px !important;
}

.pos-icheck {
  margin: 0 !important;
}

.auth-page-login .pos-login-card label.pos-remember-label {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding-left: 0 !important;
  font-size: 13.5px;
  font-weight: 500;
  color: #475569 !important;
  cursor: pointer;
  user-select: none;
}

.pos-submit-group {
  margin-bottom: 0 !important;
}

.pos-submit-btn {
  width: 100%;
  height: 48px;
  border-radius: 12px !important;
  border: none !important;
  background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%) !important;
  color: #ffffff !important;
  font-size: 15px !important;
  font-weight: 700 !important;
  letter-spacing: 0.01em;
  display: inline-flex !important;
  align-items: center;
  justify-content: center;
  gap: 10px;
  box-shadow: 0 10px 22px -6px rgba(37, 99, 235, 0.5) !important;
  transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease !important;
}

.pos-submit-btn:hover,
.pos-submit-btn:focus {
  filter: brightness(1.06);
  transform: translateY(-1px);
  box-shadow: 0 14px 28px -6px rgba(37, 99, 235, 0.58) !important;
  color: #ffffff !important;
}

.pos-submit-btn:active {
  transform: translateY(0);
}

.pos-submit-btn .pos-btn-icon {
  font-size: 13px;
  transition: transform 0.2s ease;
}

.pos-submit-btn:hover .pos-btn-icon {
  transform: translateX(3px);
}

.pos-card-footer {
  margin-top: 24px;
  padding-top: 18px;
  border-top: 1px solid #f1f5f9;
  text-align: center;
  font-size: 13.5px;
  color: #64748b;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  flex-wrap: wrap;
}

.auth-page-login .pos-login-card a.pos-card-register-link {
  font-size: 13.5px !important;
  font-weight: 700 !important;
  color: #2563eb !important;
  text-decoration: none;
}

.auth-page-login .pos-login-card a.pos-card-register-link:hover {
  color: #1d4ed8 !important;
  text-decoration: underline;
}

.pos-demo-section {
  max-width: 780px;
  margin: 8px auto 24px;
  width: 100%;
}

.pos-demo-box {
  border-radius: 16px !important;
  overflow: hidden;
  box-shadow: 0 12px 30px -10px rgba(15, 23, 42, 0.12) !important;
}

/* Non-login Auth2 Pages (Register Wizard & Password Reset) */
body.auth2-body:not(.auth-page-login) .right-col-content,
body.auth2-body:not(.auth-page-login) .right-col-content-register {
  float: none;
  margin: 24px auto;
  background: rgba(255, 255, 255, 0.06);
  border: 1px solid rgba(255, 255, 255, 0.14);
  border-radius: 20px;
  padding: 32px 30px;
  backdrop-filter: blur(12px);
  box-shadow: 0 24px 50px -16px rgba(15, 23, 42, 0.45);
}

body.auth2-body:not(.auth-page-login) .right-col-content {
  max-width: 480px;
}

body.auth2-body:not(.auth-page-login) .right-col-content-register {
  max-width: 820px;
}

body.auth2-body:not(.auth-page-login) .form-header {
  margin-top: 0;
  font-size: 20px;
  font-weight: 700;
  color: #ffffff;
}

body.auth2-body:not(.auth-page-login) .form-control {
  height: 42px;
  border-radius: 10px !important;
  border: 1px solid rgba(255, 255, 255, 0.16) !important;
  background-color: rgba(255, 255, 255, 0.96) !important;
  color: #0f172a !important;
}

body.auth2-body:not(.auth-page-login) .input-group-addon {
  border-radius: 10px 0 0 10px !important;
  border: none !important;
  background: rgba(255, 255, 255, 0.9) !important;
  color: #475569;
}

body.auth2-body:not(.auth-page-login) .input-group .form-control {
  border-top-left-radius: 0 !important;
  border-bottom-left-radius: 0 !important;
}

body.auth2-body:not(.auth-page-login) .btn-primary,
body.auth2-body:not(.auth-page-login) .wizard > .actions a {
  border-radius: 10px !important;
  border: none !important;
  background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%) !important;
  color: #ffffff !important;
  font-weight: 700 !important;
  box-shadow: 0 8px 20px -6px rgba(37, 99, 235, 0.55);
}

body.auth2-body:not(.auth-page-login) .wizard > .steps a {
  border-radius: 10px !important;
}

body.auth2-body:not(.auth-page-login) .wizard > .steps .current a {
  background: linear-gradient(135deg, #2563eb 0%, #0d9488 100%) !important;
}

body.auth2-body:not(.auth-page-login) .wizard > .content {
  background: rgba(15, 23, 42, 0.45) !important;
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 14px !important;
}

@media (max-width: 991px) {
  .auth2-body .left-col {
    padding: 30px 26px;
  }
  .auth-hero-title {
    font-size: 26px;
  }
  .auth-right-shell {
    padding: 20px 22px 28px;
  }
}

@media (max-width: 767px) {
  .auth-right-shell {
    padding: 18px 16px 24px;
  }
  .pos-login-card {
    padding: 28px 22px 24px;
    border-radius: 18px;
  }
  .pos-card-title {
    font-size: 23px;
  }
}
</style>