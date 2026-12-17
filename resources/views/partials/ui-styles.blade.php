{{-- Style bersama untuk halaman daftar dan form. Di-include oleh layouts/app. --}}
<style>
  :root {
    --primary-glow: rgba(79, 70, 229, 0.15);
    --danger: #dc2626;
    --danger-bg: #fef2f2;
    --danger-border: #fecaca;
  }

  .page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 28px;
    flex-wrap: wrap;
    gap: 16px;
  }

  .page-title {
    font-size: 1.6rem;
    font-weight: 700;
    color: var(--slate-900);
    letter-spacing: -0.5px;
  }

  .page-subtitle {
    font-size: 0.9rem;
    color: var(--slate-500);
    margin-top: 4px;
    max-width: 720px;
  }

  .btn-sm {
    padding: 6px 12px;
    font-size: 0.8rem;
    border-radius: var(--radius-sm);
  }

  /* Form */
  .form-card {
    background: #ffffff;
    border-radius: var(--radius-lg);
    border: 1px solid var(--slate-200);
    box-shadow: var(--shadow-sm);
    padding: 28px;
    margin-bottom: 24px;
  }

  .form-narrow {
    max-width: 820px;
  }

  .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0 20px;
  }

  .form-group {
    margin-bottom: 20px;
    min-width: 0;
  }

  .form-label {
    display: block;
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--slate-700);
    margin-bottom: 6px;
  }

  .form-label .required {
    color: var(--danger);
  }

  .form-label .optional {
    font-weight: 400;
    color: var(--slate-500);
  }

  .form-control {
    width: 100%;
    padding: 10px 14px;
    font-size: 0.9rem;
    border: 1px solid var(--slate-300);
    border-radius: var(--radius-md);
    color: var(--slate-800);
    background-color: #ffffff;
    transition: border-color 0.2s, box-shadow 0.2s;
    outline: none;
  }

  .form-control:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px var(--primary-glow);
  }

  .form-control.is-invalid {
    border-color: var(--danger);
  }

  .form-control:disabled {
    background-color: var(--slate-100);
    color: var(--slate-500);
  }

  textarea.form-control {
    resize: vertical;
    min-height: 110px;
  }

  .form-help {
    font-size: 0.775rem;
    color: var(--slate-500);
    margin-top: 4px;
  }

  .form-help a {
    color: var(--primary);
    font-weight: 600;
  }

  .form-error {
    font-size: 0.78rem;
    color: var(--danger);
    margin-top: 5px;
    font-weight: 500;
  }

  .form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding-top: 20px;
    border-top: 1px solid var(--slate-200);
  }

  /* Filter */
  .filter-bar {
    background: #ffffff;
    border: 1px solid var(--slate-200);
    border-radius: var(--radius-lg);
    padding: 16px 20px;
    margin-bottom: 20px;
    display: flex;
    align-items: flex-end;
    flex-wrap: wrap;
    gap: 14px;
  }

  .filter-bar .form-group {
    margin-bottom: 0;
    flex: 0 1 260px;
  }

  .filter-bar .form-control {
    padding: 8px 12px;
    font-size: 0.85rem;
  }

  /* Tabel */
  .table-card {
    background: #ffffff;
    border: 1px solid var(--slate-200);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
  }

  .table-responsive {
    width: 100%;
    overflow-x: auto;
  }

  .custom-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
  }

  .custom-table thead tr {
    background-color: var(--slate-50);
    border-bottom: 1px solid var(--slate-200);
  }

  .custom-table th {
    padding: 14px 20px;
    font-size: 0.775rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--slate-500);
    white-space: nowrap;
  }

  .custom-table td {
    padding: 16px 20px;
    font-size: 0.875rem;
    color: var(--slate-700);
    border-bottom: 1px solid var(--slate-200);
    vertical-align: middle;
  }

  .custom-table tbody tr:hover {
    background-color: var(--slate-50);
  }

  .custom-table tbody tr:last-child td {
    border-bottom: none;
  }

  .custom-table .num {
    text-align: right;
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
  }

  .cell-title {
    font-weight: 600;
    color: var(--slate-900);
  }

  .cell-sub {
    font-size: 0.8rem;
    color: var(--slate-500);
    margin-top: 2px;
  }

  .table-empty {
    text-align: center;
    padding: 48px 20px !important;
    color: var(--slate-500) !important;
  }

  .table-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }

  .action-btn {
    background: none;
    border: 1px solid var(--slate-200);
    border-radius: var(--radius-sm);
    padding: 6px 9px;
    cursor: pointer;
    color: var(--slate-600);
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }

  .action-btn:hover {
    background-color: var(--slate-100);
    color: var(--primary);
    border-color: var(--primary);
  }

  .action-btn.delete:hover {
    background-color: var(--danger-bg);
    color: var(--danger);
    border-color: var(--danger-border);
  }

  /* Badge */
  .badge {
    display: inline-flex;
    align-items: center;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 600;
    white-space: nowrap;
    border: 1px solid transparent;
  }

  .badge-success { background: var(--emerald-50); color: var(--emerald-700); border-color: #a7f3d0; }
  .badge-warning { background: var(--amber-50); color: var(--amber-700); border-color: #fde68a; }
  .badge-danger { background: var(--rose-50); color: var(--rose-700); border-color: #fecdd3; }
  .badge-neutral { background: var(--slate-100); color: var(--slate-600); border-color: var(--slate-300); }

  /* Pagination */
  .pagination-wrapper {
    padding: 16px 24px;
    border-top: 1px solid var(--slate-200);
    background-color: var(--slate-50);
  }

  .pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    width: 100%;
    font-size: 0.82rem;
    color: var(--slate-500);
  }

  .pagination-links {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
  }

  .page-link {
    min-width: 34px;
    padding: 6px 10px;
    text-align: center;
    border: 1px solid var(--slate-200);
    border-radius: var(--radius-sm);
    background: #ffffff;
    color: var(--slate-700);
    font-weight: 600;
  }

  a.page-link:hover {
    border-color: var(--primary);
    color: var(--primary);
  }

  .page-link.active {
    background: var(--primary);
    border-color: var(--primary);
    color: #ffffff;
  }

  .page-link.disabled {
    color: var(--slate-400);
    background: var(--slate-50);
  }

  @media (max-width: 640px) {
    .form-row {
      grid-template-columns: 1fr;
    }

    .form-card {
      padding: 20px;
    }

    .filter-bar .form-group {
      flex-basis: 100%;
    }
  }
</style>
