<style>
    /* ===== SIKEL Panel — Sistem Desain & Perapian Tampilan Lengkap ===== */

    :root {
        --sikel-radius-lg: 0.875rem;
        --sikel-radius: 0.75rem;
        --sikel-radius-sm: 0.5rem;
        --sikel-input-radius: 0.55rem;
        --sikel-shadow-xs: 0 1px 2px 0 rgba(15, 23, 42, 0.04);
        --sikel-shadow: 0 1px 3px 0 rgba(15, 23, 42, 0.06), 0 1px 2px -1px rgba(15, 23, 42, 0.04);
        --sikel-shadow-md: 0 4px 6px -1px rgba(15, 23, 42, 0.07), 0 2px 4px -2px rgba(15, 23, 42, 0.05);
        --sikel-shadow-lg: 0 10px 15px -3px rgba(15, 23, 42, 0.08), 0 4px 6px -4px rgba(15, 23, 42, 0.04);
        --sikel-border: rgba(226, 232, 240, 0.9);
        --sikel-border-dark: rgba(51, 65, 85, 0.7);
    }

    /* Optical smoothing & rendering */
    html {
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        text-rendering: optimizeLegibility;
    }

    /* Tabular numbers on numeric stats, badges, and data cells */
    .fi-wi-stats-overview-stat-value,
    .fi-badge,
    .fi-ta-cell,
    td,
    th,
    .tabular-nums {
        font-variant-numeric: tabular-nums;
    }

    /* Headings balance & text wrap */
    .fi-header-heading,
    .fi-section-header-heading,
    .fi-modal-heading,
    h1, h2, h3 {
        text-wrap: balance;
    }

    .fi-header-subheading,
    .fi-section-header-description,
    .fi-fo-field-wrp-helper-text,
    p {
        text-wrap: pretty;
    }

    /* --- SIDEBAR --- */
    .fi-sidebar {
        border-inline-end: 1px solid var(--sikel-border);
    }

    .fi-sidebar-header {
        padding-block: 0.85rem;
        border-bottom: 1px solid var(--sikel-border);
    }

    .fi-sidebar-nav {
        padding-inline: 0.625rem;
        padding-block: 0.5rem;
    }

    .fi-sidebar-group {
        padding-block: 0.15rem;
    }

    .fi-sidebar-group-label {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: rgb(100 116 139);
        padding-inline: 0.7rem;
        margin-block: 0.6rem 0.2rem;
    }

    .fi-sidebar-item {
        margin-block: 0.08rem;
    }

    .fi-sidebar-item-button {
        border-radius: var(--sikel-input-radius);
        padding-block: 0.5rem;
        padding-inline: 0.7rem;
        font-size: 0.875rem;
        gap: 0.7rem;
        min-height: 2.25rem;
        transition-property: background-color, color;
        transition-duration: 0.15s;
        transition-timing-function: ease-out;
    }

    .fi-sidebar-item-button:hover {
        background-color: rgba(148, 163, 184, 0.12);
    }

    .fi-sidebar-item-icon {
        width: 1.15rem;
        height: 1.15rem;
        flex-shrink: 0;
    }

    .fi-sidebar-item-label {
        font-weight: 500;
    }

    .fi-sidebar-item-active .fi-sidebar-item-button,
    .fi-sidebar-item-button[aria-current="page"] {
        font-weight: 600;
        background-color: rgba(16, 185, 129, 0.12) !important;
        color: rgb(5 150 105) !important;
    }

    .fi-sidebar-group-collapse-button,
    .fi-sidebar-group-dropdown-trigger-button {
        border-radius: var(--sikel-input-radius);
    }

    .fi-sidebar-group-items {
        gap: 0.05rem;
    }

    .fi-sidebar-footer {
        border-top: 1px solid var(--sikel-border);
        padding: 0.65rem;
    }

    /* --- SUB-NAVIGASI CLUSTER --- */
    .fi-page-sub-navigation {
        gap: 0.35rem;
        margin-block: 0.85rem 1.25rem;
    }

    .fi-page-sub-navigation .fi-page-sub-navigation-item {
        border-radius: var(--sikel-input-radius);
        padding-block: 0.5rem;
        padding-inline: 0.85rem;
        font-size: 0.86rem;
        font-weight: 500;
        min-height: 2.25rem;
        color: rgb(71 85 105);
        transition-property: background-color, color;
        transition-duration: 0.15s;
        transition-timing-function: ease-out;
    }

    .dark .fi-page-sub-navigation .fi-page-sub-navigation-item {
        color: rgb(203 213 225);
    }

    .fi-page-sub-navigation .fi-page-sub-navigation-item:hover {
        background-color: rgba(148, 163, 184, 0.12);
        color: rgb(15 23 42);
    }

    .dark .fi-page-sub-navigation .fi-page-sub-navigation-item:hover {
        color: rgb(241 245 249);
    }

    .fi-page-sub-navigation .fi-page-sub-navigation-item[aria-current="page"],
    .fi-page-sub-navigation .fi-page-sub-navigation-active-item .fi-page-sub-navigation-item {
        background-color: rgba(16, 185, 129, 0.12) !important;
        color: rgb(5 150 105) !important;
        font-weight: 600;
    }

    /* --- JEDA KONTEN TERHADAP SUB-NAV --- */
    .fi-main {
        padding-top: 1.25rem;
        padding-inline: 1.5rem;
        gap: 1.5rem;
    }

    /* --- FORM INPUTS, SELECTS, & WRAPPERS --- */
    .fi-fo-field-wrp {
        margin-bottom: 0.25rem;
    }

    .fi-fo-field-wrp-label label {
        font-size: 0.84rem;
        font-weight: 600;
        color: rgb(30 41 59);
        letter-spacing: -0.005em;
        margin-bottom: 0.35rem;
    }

    .dark .fi-fo-field-wrp-label label {
        color: rgb(226 232 240);
    }

    .fi-fo-field-wrp-helper-text {
        font-size: 0.76rem;
        color: rgb(100 116 139);
        margin-top: 0.3rem;
    }

    .fi-fo-field-wrp-error-message {
        font-size: 0.76rem;
        font-weight: 500;
        margin-top: 0.3rem;
    }

    /* Input wrapper (border, radius, shadow) */
    .fi-input-wrp {
        border-radius: var(--sikel-input-radius);
        border: 1px solid rgba(203, 213, 225, 0.9);
        box-shadow: 0 1px 2px 0 rgba(15, 23, 42, 0.03);
        transition-property: border-color, box-shadow;
        transition-duration: 0.15s;
        transition-timing-function: ease-out;
    }

    .dark .fi-input-wrp {
        border-color: rgba(71, 85, 105, 0.8);
        box-shadow: none;
    }

    .fi-input-wrp:focus-within {
        border-color: rgb(16 185 129) !important;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15) !important;
    }

    .fi-input-wrp input,
    .fi-input-wrp select,
    .fi-input-wrp textarea {
        font-size: 0.875rem;
    }

    /* Textarea styling */
    textarea.fi-input {
        border-radius: var(--sikel-input-radius);
        line-height: 1.5;
        padding: 0.65rem 0.85rem;
    }

    /* KeyValue component inside forms */
    .fi-fo-key-value {
        border-radius: var(--sikel-input-radius);
        border: 1px solid var(--sikel-border);
        overflow: hidden;
    }

    /* --- FORM ACTION BUTTONS --- */
    .fi-form-actions {
        padding-top: 0.75rem;
        gap: 0.75rem;
    }

    .fi-btn {
        border-radius: var(--sikel-input-radius);
        font-weight: 600;
        font-size: 0.86rem;
        padding-block: 0.55rem;
        padding-inline: 1.1rem;
        min-height: 2.35rem;
        transition-property: background-color, border-color, color, box-shadow, transform;
        transition-duration: 0.15s;
        transition-timing-function: ease-out;
    }

    .fi-btn:active {
        transform: scale(0.98);
    }

    .fi-btn-color-primary {
        box-shadow: 0 1px 2px 0 rgba(16, 185, 129, 0.2);
    }

    .fi-btn-color-primary:hover {
        box-shadow: 0 3px 6px -1px rgba(16, 185, 129, 0.25);
    }

    /* Badges */
    .fi-badge {
        border-radius: 0.375rem;
        font-weight: 600;
        font-size: 0.75rem;
        letter-spacing: 0.01em;
        padding-block: 0.2rem;
        padding-inline: 0.55rem;
    }

    /* --- STATS OVERVIEW WIDGETS --- */
    .fi-wi-stats-overview-stat {
        border-radius: var(--sikel-radius) !important;
        border: 1px solid var(--sikel-border) !important;
        box-shadow: var(--sikel-shadow-xs) !important;
        transition-property: box-shadow, border-color, transform;
        transition-duration: 0.2s;
        transition-timing-function: ease-out;
    }

    .dark .fi-wi-stats-overview-stat {
        border-color: var(--sikel-border-dark) !important;
    }

    .fi-wi-stats-overview-stat:hover {
        box-shadow: var(--sikel-shadow-md) !important;
        border-color: rgba(16, 185, 129, 0.4) !important;
    }

    /* --- SECTIONS POLISH --- */
    .fi-section {
        border-radius: var(--sikel-radius) !important;
        border: 1px solid var(--sikel-border) !important;
        box-shadow: var(--sikel-shadow-xs) !important;
    }

    .dark .fi-section {
        border-color: var(--sikel-border-dark) !important;
    }

    /* --- TABLE (Warna & Gaya Default Filament) --- */
    .fi-ta-table {
        border-collapse: collapse;
    }

    /* Action icon buttons inside tables */
    .fi-ta-actions .fi-icon-btn {
        min-width: 2rem;
        min-height: 2rem;
        border-radius: var(--sikel-radius-sm);
        transition-property: background-color, transform;
        transition-duration: 0.12s;
        transition-timing-function: ease-out;
    }

    .fi-ta-actions .fi-icon-btn:active {
        transform: scale(0.94);
    }

    /* --- MODALS --- */
    .fi-modal-window {
        border-radius: 1rem;
        border: 1px solid var(--sikel-border);
        box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.1), 0 8px 10px -6px rgba(15, 23, 42, 0.1);
    }

    .dark .fi-modal-window {
        border-color: var(--sikel-border-dark);
    }

    .fi-modal-header {
        padding-inline: 1.5rem;
        padding-block: 1.25rem 0.75rem;
    }

    .fi-modal-heading {
        font-weight: 700;
        font-size: 1.1rem;
        letter-spacing: -0.015em;
    }

    .fi-modal-content {
        padding-inline: 1.5rem;
        padding-block: 0.75rem 1.25rem;
    }

    .fi-modal-footer {
        padding-inline: 1.5rem;
        padding-block: 0.85rem;
        border-top: 1px solid var(--sikel-border);
    }

    .dark .fi-modal-footer {
        border-top-color: var(--sikel-border-dark);
    }

    /* --- NOTIFICATION TOASTS --- */
    .fi-no-notification {
        border-radius: var(--sikel-radius) !important;
        border: 1px solid var(--sikel-border) !important;
        box-shadow: var(--sikel-shadow-lg) !important;
    }

    /* --- HEADER HALAMAN --- */
    .fi-header-heading {
        letter-spacing: -0.025em;
        font-weight: 700;
        font-size: 1.5rem;
    }

    .fi-header-subheading {
        font-size: 0.85rem;
        color: rgb(100 116 139);
        margin-top: 0.25rem;
    }

    /* --- KARTU AKUN --- */
    .fi-account-widget {
        border-radius: var(--sikel-radius);
        border: 1px solid var(--sikel-border);
        box-shadow: var(--sikel-shadow);
    }

    /* --- CUSTOM SCROLLBARS --- */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    ::-webkit-scrollbar-track {
        background: transparent;
    }

    ::-webkit-scrollbar-thumb {
        background-color: rgba(148, 163, 184, 0.35);
        border-radius: 9999px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background-color: rgba(148, 163, 184, 0.55);
    }

    /* --- SIKEL REPORT & STATS TABLES --- */
    .sikel-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.875rem;
    }

    .sikel-table th {
        padding: 0.65rem 0.85rem !important;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.72rem;
        letter-spacing: 0.05em;
        color: rgb(148 163 184);
        border-bottom: 1px solid rgba(226, 232, 240, 0.8);
    }

    .dark .sikel-table th {
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        color: rgb(156 163 175);
    }

    .sikel-table td {
        padding: 0.65rem 0.85rem !important;
        border-bottom: 1px solid rgba(226, 232, 240, 0.5);
    }

    .dark .sikel-table td {
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .sikel-table tbody tr:hover {
        background-color: rgba(148, 163, 184, 0.06);
    }
</style>
