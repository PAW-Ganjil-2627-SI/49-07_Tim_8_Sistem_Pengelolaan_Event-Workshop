{{-- Variabel warna, tombol, alert, dan kerangka layout. Dipakai layouts/app dan layouts/guest. --}}
<style>
  /* Transisi halus saat berpindah antarhalaman (browser lama mengabaikannya) */
  @view-transition { navigation: auto; }

  /* ==========================================================================
     CSS VARIABLES & BASE STYLES
     ========================================================================== */
  :root {
    --primary: #4f46e5;
    --primary-hover: #4338ca;
    --primary-light: #e0e7ff;
    --primary-text: #3730a3;

    --slate-50: #f8fafc;
    --slate-100: #f1f5f9;
    --slate-200: #e2e8f0;
    --slate-300: #cbd5e1;
    --slate-400: #94a3b8;
    --slate-500: #64748b;
    --slate-600: #475569;
    --slate-700: #334155;
    --slate-800: #1e293b;
    --slate-900: #0f172a;

    --emerald-50: #ecfdf5;
    --emerald-500: #10b981;
    --emerald-700: #047857;

    --amber-50: #fffbeb;
    --amber-500: #f59e0b;
    --amber-700: #b45309;

    --rose-50: #fff1f2;
    --rose-500: #f43f5e;
    --rose-700: #be123c;

    --sidebar-width: 280px;
    --header-height: 70px;
    --radius-sm: 6px;
    --radius-md: 10px;
    --radius-lg: 14px;
    --radius-xl: 18px;
    --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
    --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.08), 0 2px 4px -2px rgb(0 0 0 / 0.06);
    --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.08), 0 4px 6px -4px rgb(0 0 0 / 0.04);
  }

  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
  }

  body {
    background-color: var(--slate-100);
    color: var(--slate-800);
    min-height: 100vh;
    display: flex;
  }

  a {
    text-decoration: none;
    color: inherit;
  }

  /* ==========================================================================
     LAYOUT APP CONTAINER
     ========================================================================== */
  .app-container {
    display: flex;
    width: 100%;
    min-height: 100vh;
    position: relative;
  }

  /* ==========================================================================
     SIDEBAR NAVIGATION
     ========================================================================== */
  .sidebar {
    width: var(--sidebar-width);
    background: #ffffff;
    border-right: 1px solid var(--slate-200);
    display: flex;
    flex-direction: column;
    position: fixed;
    top: 0;
    bottom: 0;
    left: 0;
    z-index: 50;
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .sidebar-brand {
    padding: 20px 24px;
    display: flex;
    align-items: center;
    gap: 12px;
    border-bottom: 1px solid var(--slate-100);
  }

  .brand-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--primary) 0%, #7c3aed 100%);
    color: #ffffff;
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 1.25rem;
    box-shadow: 0 4px 10px rgba(79, 70, 229, 0.35);
  }

  .brand-text h2 {
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--slate-900);
    line-height: 1.2;
  }

  .brand-text span {
    font-size: 0.72rem;
    color: var(--slate-500);
    font-weight: 500;
  }

  .sidebar-nav {
    flex: 1;
    overflow-y: auto;
    padding: 18px 14px;
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  .nav-section-title {
    font-size: 0.68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--slate-400);
    padding: 14px 12px 6px 12px;
  }

  .nav-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 9px 12px;
    border-radius: var(--radius-md);
    color: var(--slate-600);
    font-size: 0.86rem;
    font-weight: 500;
    transition: all 0.2s ease;
  }

  .nav-item-content {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .nav-item svg {
    width: 18px;
    height: 18px;
    stroke-width: 2;
    stroke: currentColor;
    fill: none;
    flex-shrink: 0;
    transition: stroke 0.2s;
  }

  .nav-item:hover {
    background-color: var(--slate-50);
    color: var(--primary);
  }

  .nav-item.active {
    background-color: var(--primary-light);
    color: var(--primary);
    font-weight: 600;
  }

  .nav-item.active svg {
    stroke: var(--primary);
  }

  .tag-badge {
    font-size: 0.65rem;
    font-weight: 600;
    padding: 2px 7px;
    border-radius: 9999px;
    background: var(--slate-100);
    color: var(--slate-600);
  }

  .sidebar-footer {
    padding: 16px;
    border-top: 1px solid var(--slate-200);
    background-color: #ffffff;
  }

  .user-snippet {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 6px;
  }

  .user-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: var(--primary-light);
    color: var(--primary);
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    flex-shrink: 0;
    border: 1px solid rgba(79, 70, 229, 0.2);
  }

  .user-info {
    flex: 1;
    overflow: hidden;
  }

  .user-name {
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--slate-800);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .user-role {
    font-size: 0.72rem;
    color: var(--slate-500);
  }

  /* ==========================================================================
     MAIN CONTENT WRAPPER & TOP HEADER
     ========================================================================== */
  .main-wrapper {
    flex: 1;
    margin-left: var(--sidebar-width);
    display: flex;
    flex-direction: column;
    min-width: 0;
    min-height: 100vh;
  }

  .top-header {
    height: var(--header-height);
    background-color: #ffffff;
    border-bottom: 1px solid var(--slate-200);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 32px;
    position: sticky;
    top: 0;
    z-index: 30;
  }

  .mobile-toggle {
    display: none;
    background: none;
    border: 1px solid var(--slate-200);
    border-radius: var(--radius-sm);
    padding: 6px 10px;
    font-size: 1.2rem;
    cursor: pointer;
    color: var(--slate-700);
  }

  .badge-role {
    background-color: var(--slate-100);
    color: var(--slate-600);
    padding: 6px 12px;
    border-radius: 9999px;
    font-size: 0.75rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .header-actions {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  /* Buttons */
  .btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    border-radius: var(--radius-md);
    font-size: 0.85rem;
    font-weight: 600;
    cursor: pointer;
    border: 1px solid transparent;
    transition: all 0.2s ease;
  }

  .btn-primary {
    background-color: var(--primary);
    color: #ffffff;
  }

  .btn-primary:hover {
    background-color: var(--primary-hover);
  }

  .btn-secondary {
    background-color: #ffffff;
    color: var(--slate-700);
    border-color: var(--slate-300);
  }

  .btn-secondary:hover {
    background-color: var(--slate-50);
    border-color: var(--slate-400);
  }

  .btn-danger-outline {
    background-color: transparent;
    color: var(--rose-700);
    border-color: var(--rose-500);
  }

  .btn-danger-outline:hover {
    background-color: var(--rose-50);
  }

  .btn svg {
    width: 16px;
    height: 16px;
    stroke-width: 2;
    stroke: currentColor;
    fill: none;
  }

  /* ==========================================================================
     CONTENT BODY & FLASH ALERTS
     ========================================================================== */
  .content-body {
    padding: 32px;
    flex: 1;
  }

  .alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 18px;
    border-radius: var(--radius-md);
    margin-bottom: 24px;
    font-size: 0.88rem;
    border: 1px solid transparent;
    box-shadow: var(--shadow-sm);
  }

  .alert-success {
    background-color: var(--emerald-50);
    border-color: #a7f3d0;
    color: var(--emerald-700);
  }

  .alert-error {
    background-color: var(--rose-50);
    border-color: #fecdd3;
    color: var(--rose-700);
  }

  .alert-warning {
    background-color: var(--amber-50);
    border-color: #fde68a;
    color: var(--amber-700);
  }

  .alert-icon {
    flex-shrink: 0;
    width: 20px;
    height: 20px;
    stroke: currentColor;
    stroke-width: 2;
    fill: none;
    margin-top: 1px;
  }

  .alert ul {
    margin-top: 6px;
    padding-left: 20px;
  }

  .alert li {
    margin-bottom: 3px;
  }

  /* Footer */
  .main-footer {
    padding: 20px 32px;
    border-top: 1px solid var(--slate-200);
    background-color: #ffffff;
    color: var(--slate-500);
    font-size: 0.8rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  /* Mobile backdrop */
  .sidebar-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.4);
    z-index: 40;
  }

  /* ==========================================================================
     RESPONSIVE BREAKPOINTS
     ========================================================================== */
  @media (max-width: 1024px) {
    .sidebar {
      transform: translateX(-100%);
    }

    .sidebar.open {
      transform: translateX(0);
    }

    .sidebar-backdrop.open {
      display: block;
    }

    .main-wrapper {
      margin-left: 0;
    }

    .mobile-toggle {
      display: block;
    }

    .content-body {
      padding: 20px 16px;
    }

    .top-header {
      padding: 0 16px;
    }
  }
</style>
