<style type="text/css">
/* ==========================================================================
   Home Dashboard Specific Styles (Filters & 5-Column KPI Grid)
   ========================================================================== */
.pos-location-wrap {
  min-width: 210px;
}

.pos-location-wrap .select2-container--default .select2-selection--single {
  height: 38px !important;
  border-radius: 11px !important;
  border: 1.5px solid #cbd5e1 !important;
  background: #ffffff !important;
  box-shadow: 0 2px 8px rgba(15, 23, 42, 0.06);
  display: flex;
  align-items: center;
}

.pos-location-wrap .select2-container--default .select2-selection--single .select2-selection__rendered {
  line-height: 35px !important;
  padding-left: 12px !important;
  color: #0f172a !important;
  font-size: 13px;
  font-weight: 600;
}

.pos-location-wrap .select2-container--default .select2-selection--single .select2-selection__arrow {
  height: 36px !important;
  right: 6px;
}

.pos-date-pills {
  display: inline-flex !important;
  align-items: center;
  padding: 4px;
  border-radius: 12px;
  background: #f1f5f9;
  border: 1.5px solid #cbd5e1;
  box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
  gap: 4px;
}

.pos-date-pills .btn.pos-date-btn {
  border: none !important;
  border-radius: 9px !important;
  background: transparent !important;
  color: #475569 !important;
  font-size: 12.5px !important;
  font-weight: 600 !important;
  padding: 6px 14px !important;
  box-shadow: none !important;
  transition: all 0.18s ease;
}

.pos-date-pills .btn.pos-date-btn:hover {
  color: #1e293b !important;
  background: #ffffff !important;
}

.pos-date-pills .btn.pos-date-btn.active {
  background: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%) !important;
  color: #ffffff !important;
  box-shadow: 0 4px 12px -2px rgba(79, 70, 229, 0.42) !important;
}

/* 5-Column Balanced KPI Grid */
.pos-kpi-grid {
  display: grid;
  grid-template-columns: repeat(5, minmax(0, 1fr));
  gap: 16px;
  margin-bottom: 22px;
}

.pos-kpi-card {
  position: relative;
  background: #ffffff;
  border-radius: 18px;
  padding: 20px 20px 18px;
  border: 1px solid rgba(226, 232, 240, 0.95);
  box-shadow:
    0 14px 32px -14px rgba(15, 23, 42, 0.12),
    0 2px 6px -1px rgba(15, 23, 42, 0.04);
  overflow: hidden;
  transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  min-height: 132px;
}

.pos-kpi-card::before {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3.5px;
  background: var(--kpi-accent, linear-gradient(90deg, #2563eb, #4f46e5));
}

.pos-kpi-card:hover {
  transform: translateY(-3px);
  box-shadow:
    0 20px 40px -16px rgba(15, 23, 42, 0.16),
    0 4px 12px -2px rgba(15, 23, 42, 0.05);
}

.pos-kpi-purchase { --kpi-accent: linear-gradient(90deg, #2563eb, #3b82f6); }
.pos-kpi-sell { --kpi-accent: linear-gradient(90deg, #0d9488, #14b8a6); }
.pos-kpi-purchase-due { --kpi-accent: linear-gradient(90deg, #d97706, #f59e0b); }
.pos-kpi-invoice-due { --kpi-accent: linear-gradient(90deg, #4f46e5, #8b5cf6); }
.pos-kpi-expense { --kpi-accent: linear-gradient(90deg, #dc2626, #f43f5e); }

.pos-kpi-top {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 10px;
}

.pos-kpi-label {
  font-size: 12.5px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.03em;
  color: #64748b;
  line-height: 1.35;
}

.pos-kpi-icon {
  width: 42px;
  height: 42px;
  flex-shrink: 0;
  border-radius: 12px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 17px;
}

.pos-kpi-purchase .pos-kpi-icon { background: linear-gradient(135deg, #4f46e5 0%, #2563eb 100%); color: #ffffff; box-shadow: 0 6px 14px -4px rgba(79, 70, 229, 0.45); }
.pos-kpi-sell .pos-kpi-icon { background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #ffffff; box-shadow: 0 6px 14px -4px rgba(5, 150, 105, 0.45); }
.pos-kpi-purchase-due .pos-kpi-icon { background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%); color: #ffffff; box-shadow: 0 6px 14px -4px rgba(217, 119, 6, 0.45); }
.pos-kpi-invoice-due .pos-kpi-icon { background: linear-gradient(135deg, #6d28d9 0%, #8b5cf6 100%); color: #ffffff; box-shadow: 0 6px 14px -4px rgba(109, 40, 217, 0.45); }
.pos-kpi-expense .pos-kpi-icon { background: linear-gradient(135deg, #e11d48 0%, #f43f5e 100%); color: #ffffff; box-shadow: 0 6px 14px -4px rgba(225, 29, 72, 0.45); }

.pos-kpi-value {
  margin-top: 12px;
  font-size: 24px;
  font-weight: 800;
  letter-spacing: -0.025em;
  color: #0f172a;
  line-height: 1.2;
  word-break: break-word;
}

.pos-kpi-value .fa-spin {
  font-size: 18px;
  color: #94a3b8;
}

@media (max-width: 1279px) {
  .pos-kpi-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }
}

@media (max-width: 767px) {
  .pos-kpi-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
  }
  .pos-kpi-value {
    font-size: 20px;
  }
  .pos-date-pills {
    width: 100%;
    overflow-x: auto;
  }
}

@media (max-width: 480px) {
  .pos-kpi-grid {
    grid-template-columns: 1fr;
  }
}
</style>