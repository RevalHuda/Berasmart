<style>
    :root {
        color-scheme: light;
        --brand-950: #103b2c;
        --brand-900: #154b35;
        --brand-800: #1b6041;
        --brand-700: #24734d;
        --brand-100: #e8f1e9;
        --brand-50: #f3f7f3;
        --sage-100: #edf2eb;
        --ink-900: #1c2d25;
        --ink-700: #405248;
        --ink-500: #69786f;
        --line: #e1e9e2;
        --surface: #ffffff;
        --page: #f5f8f5;
        --radius-card: 18px;
        --radius-control: 11px;
        --shadow-card: 0 8px 24px rgba(27, 55, 39, 0.055);
        --shadow-raised: 0 16px 36px rgba(27, 55, 39, 0.11);
    }

    html {
        scroll-behavior: smooth;
    }

    body {
        background: var(--page);
        color: var(--ink-900);
        font-family: Inter, "Segoe UI", Arial, sans-serif;
        text-rendering: optimizeLegibility;
        -webkit-font-smoothing: antialiased;
    }

    h1,
    h2,
    h3,
    h4 {
        color: var(--ink-900);
        letter-spacing: -0.025em;
    }

    a,
    button,
    input,
    select,
    textarea {
        transition-duration: 160ms;
        transition-timing-function: ease;
    }

    a:focus-visible,
    button:focus-visible,
    input:focus-visible,
    select:focus-visible,
    textarea:focus-visible {
        outline: 3px solid rgba(36, 115, 77, 0.24);
        outline-offset: 2px;
    }

    :root body :is(input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
        select,
        textarea) {
        border: 1px solid #d5e0d7;
        border-radius: var(--radius-control);
        background-color: var(--surface);
        color: var(--ink-900);
        box-shadow: inset 0 1px 2px rgba(20, 50, 33, 0.025);
    }

    :root body :is(input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
        select,
        textarea):focus {
        border-color: var(--brand-700);
        outline: 3px solid rgba(36, 115, 77, 0.12);
    }

    :root body :is(input, select, textarea, button):disabled {
        cursor: not-allowed;
        opacity: 0.62;
    }

    :root body :is(.button,
        .button-secondary,
        .button-danger,
        .button-success,
        .button-primary,
        .button-outline,
        .button-link,
        .submit-button,
        .nav-login-btn,
        .logout,
        .orders-button,
        .orders-link,
        .notification-action,
        .notification-row-action,
        .back-button,
        .recommendation-link,
        .cart-link,
        .reset,
        .action-link) {
        min-height: 42px;
        border-radius: var(--radius-control);
        font-weight: 650;
        transition-property: color, background-color, border-color, box-shadow, transform;
    }

    :root body :is(.button,
        .button-primary,
        .button-success,
        .submit-button,
        .orders-button,
        .recommendation-link):not(.secondary):not(.button-secondary):not(.button-outline):not(.danger):not(.delete):not(.button-danger):not(.button-delete) {
        border-color: var(--brand-800);
        background: var(--brand-800);
        color: #ffffff;
        box-shadow: 0 5px 12px rgba(27, 96, 65, 0.13);
    }

    :root body :is(.button,
        .button-primary,
        .button-success,
        .submit-button,
        .orders-button,
        .recommendation-link):not(.secondary):not(.button-secondary):not(.button-outline):not(.danger):not(.delete):not(.button-danger):not(.button-delete):hover {
        border-color: var(--brand-950);
        background: var(--brand-950);
        box-shadow: 0 8px 18px rgba(27, 96, 65, 0.19);
        color: #ffffff;
        transform: translateY(-1px);
    }

    :root body :is(.button-secondary,
        .button.secondary,
        .button-outline,
        .back-button,
        .cart-link,
        .reset,
        .orders-link.secondary,
        .notification-row-action) {
        border-color: #cbd9ce;
        background: #ffffff;
        color: var(--brand-800);
        box-shadow: none;
    }

    :root body :is(.button-secondary,
        .button-outline,
        .back-button,
        .cart-link,
        .reset,
        .orders-link.secondary,
        .notification-row-action):hover {
        border-color: #a9c5b0;
        background: var(--brand-50);
        color: var(--brand-950);
        transform: translateY(-1px);
    }

    :root body :is(.button-danger, .button-delete, .danger, .delete-button, .nav-logout-btn):not(.logout) {
        border-color: #edcfcb;
        background: #fff7f6;
        color: #9c302a;
        box-shadow: none;
    }

    :root body :is(.button-danger, .button-delete, .danger, .delete-button, .nav-logout-btn):hover {
        border-color: #e8b8b2;
        background: #fff0ee;
        color: #85241f;
    }

    :root body :is(.button,
        .button-primary,
        .button-success,
        .button-secondary,
        .button-danger,
        .button-outline,
        .button-link,
        .submit-button,
        .orders-button,
        .orders-link):active {
        transform: scale(0.985);
    }

    :root body :is(.admin-topbar, .karyawan-topbar) {
        background: rgba(255, 255, 255, 0.96);
        border-color: var(--line);
        box-shadow: 0 4px 16px rgba(27, 55, 39, 0.04);
    }

    :root body :is(.admin-sidebar, .karyawan-sidebar) {
        background: var(--brand-950);
    }

    :root body :is(.admin-sidebar nav a.active, .karyawan-sidebar nav a.active) {
        background: rgba(255, 255, 255, 0.13);
        border-color: rgba(219, 239, 223, 0.28);
        box-shadow: inset 3px 0 #a9cfb2;
    }

    :root body :is(.admin-sidebar nav a:hover, .karyawan-sidebar nav a:hover) {
        background: rgba(255, 255, 255, 0.09);
    }

    :root body :is(.stat,
        .panel,
        .card,
        .feature-card,
        .table-card,
        .orders-panel,
        .order-panel,
        .orders-table-wrap,
        .summary,
        .summary-card,
        .form-card,
        .filter,
        .filter-panel,
        .detail-card,
        .media-card,
        .info-card,
        .confirmation,
        .product-card,
        .notifications-panel,
        .notice,
        .delivery-info,
        .recommendation-card) {
        border-color: var(--line);
        border-radius: var(--radius-card);
        box-shadow: var(--shadow-card);
    }

    :root body :is(.stat, .panel, .table-card, .orders-panel, .order-panel, .summary-card, .form-card, .filter-panel) {
        background-color: var(--surface);
    }

    :root body :is(.stat, .card, .feature-card, .product-card) {
        transition: border-color 160ms ease, box-shadow 160ms ease, transform 160ms ease;
    }

    :root body :is(.stat, .card, .feature-card, .product-card):hover {
        border-color: #c9dccd;
        box-shadow: var(--shadow-raised);
    }

    :root body :is(.table-wrap, .table-container, .orders-table-wrap, .sales-table-wrap) {
        max-width: 100%;
        overflow-x: auto;
        border-color: var(--line);
        border-radius: 14px;
        background: var(--surface);
        scrollbar-color: #aebfae #f2f5f1;
        scrollbar-width: thin;
    }

    table {
        border-color: var(--line);
    }

    :root body th {
        background-color: #f0f5f0;
        color: #3e5548;
        font-weight: 700;
    }

    :root body :is(td, th) {
        border-color: #eaf0ea;
    }

    tbody tr {
        transition: background-color 140ms ease;
    }

    tbody tr:hover {
        background-color: #f7faf7;
    }

    :root body :is(.badge, .status, .order-status, .status-label, .stock, .product-tag, .product-tags span) {
        border-radius: 999px;
        font-weight: 650;
    }

    :root body :is(.empty, .orders-empty, .notification-empty, .notification-empty-page) {
        border-color: #dce7dc;
        border-radius: 14px;
        background-color: #f8faf8;
        color: var(--ink-500);
    }

    :root body :is(.alert, .error, .error-message, .warning, .notice, .success, .success-message) {
        border-radius: 12px;
    }

    :root body :is(.pagination, nav[aria-label*="Pagination"]) {
        color: var(--ink-700);
    }

    :root body nav[role="navigation"][aria-label*="Pagination Navigation"] {
        display: flex;
        width: 100%;
        justify-content: center;
        color: var(--ink-700);
    }

    :root body nav[role="navigation"][aria-label*="Pagination Navigation"] > div:first-child {
        display: none;
    }

    :root body nav[role="navigation"][aria-label*="Pagination Navigation"] > div:nth-child(2) {
        display: flex;
        width: 100%;
        min-width: 0;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px 20px;
    }

    :root body nav[role="navigation"][aria-label*="Pagination Navigation"] p {
        margin: 0;
        color: var(--ink-700);
        font-size: 14px;
        line-height: 1.45;
    }

    :root body nav[role="navigation"][aria-label*="Pagination Navigation"] > div:nth-child(2) > div:last-child > span {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 4px;
        border-radius: 0;
        box-shadow: none;
    }

    :root body nav[role="navigation"][aria-label*="Pagination Navigation"] > div:nth-child(2) > div:last-child > span > a,
    :root body nav[role="navigation"][aria-label*="Pagination Navigation"] > div:nth-child(2) > div:last-child > span > span > span {
        display: inline-flex;
        min-width: 40px;
        min-height: 40px;
        align-items: center;
        justify-content: center;
        padding: 8px 12px;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: #ffffff;
        color: var(--brand-800);
        font-size: 14px;
        line-height: 1.25;
        text-decoration: none;
    }

    :root body nav[role="navigation"][aria-label*="Pagination Navigation"] > div:nth-child(2) > div:last-child > span > a:hover {
        border-color: #a9c5b0;
        background: var(--brand-50);
        color: var(--brand-950);
    }

    :root body nav[role="navigation"][aria-label*="Pagination Navigation"] > div:nth-child(2) > div:last-child > span > span[aria-current="page"] > span {
        border-color: var(--brand-800);
        background: var(--brand-800);
        color: #ffffff;
        font-weight: 700;
    }

    :root body nav[role="navigation"][aria-label*="Pagination Navigation"] > div:nth-child(2) > div:last-child > span > span[aria-disabled="true"] > span {
        background: #f3f6f3;
        color: var(--ink-500);
        cursor: not-allowed;
    }

    :root body nav[role="navigation"][aria-label*="Pagination Navigation"] svg {
        display: block;
        width: 18px;
        max-width: 18px;
        height: 18px;
        max-height: 18px;
        flex: none;
    }

    @media (max-width: 640px) {
        :root body nav[role="navigation"][aria-label*="Pagination Navigation"] > div:nth-child(2) {
            justify-content: center;
        }

        :root body nav[role="navigation"][aria-label*="Pagination Navigation"] > div:nth-child(2) > div:first-child {
            flex-basis: 100%;
            text-align: center;
        }

        :root body nav[role="navigation"][aria-label*="Pagination Navigation"] > div:nth-child(2) > div:last-child,
        :root body nav[role="navigation"][aria-label*="Pagination Navigation"] > div:nth-child(2) > div:last-child > span {
            max-width: 100%;
        }

        :root body nav[role="navigation"][aria-label*="Pagination Navigation"] > div:nth-child(2) > div:last-child > span {
            justify-content: center;
        }
    }

    .header-inner {
        gap: 20px;
    }

    :root body :is(.nav-links a, .nav-links button) {
        transition: color 150ms ease, background-color 150ms ease;
    }

    .notification-dropdown {
        border-color: var(--line);
        border-radius: 16px;
        box-shadow: var(--shadow-raised);
    }

    .notification-dropdown-heading,
    .notification-dropdown-footer {
        background: #ffffff;
    }

    .hero {
        background: #edf4ee;
    }

    .hero h1 {
        max-width: 13ch;
        color: var(--brand-950);
        font-size: clamp(36px, 5vw, 58px);
        font-weight: 750;
        letter-spacing: -0.055em;
    }

    .hero .label,
    .eyebrow {
        color: var(--brand-700);
    }

    .hero .button {
        border-radius: 12px;
    }

    .feature-card {
        border: 1px solid var(--line);
        background: #ffffff;
    }

    .feature-card h3 {
        color: var(--brand-900);
    }

    .cta {
        background: var(--brand-950);
    }

    .auth-shell {
        border-color: var(--line);
        border-radius: 24px;
        box-shadow: 0 24px 60px rgba(17, 58, 39, 0.1);
    }

    .brand-panel {
        background: var(--brand-900);
    }

    .form-panel {
        background: #ffffff;
    }

    .store-header {
        position: sticky;
        z-index: 20;
        top: 0;
        padding: 0 28px;
        border-bottom: 1px solid rgba(218, 228, 219, 0.9);
        background: rgba(251, 252, 249, 0.96);
        backdrop-filter: blur(16px);
    }

    .store-header .header-inner {
        width: min(100%, 1440px);
        min-height: 82px;
        gap: 36px;
    }

    .store-brand {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        gap: 11px;
        color: var(--brand-950);
        text-decoration: none;
    }

    .store-brand-mark {
        display: grid;
        width: 42px;
        height: 42px;
        place-items: center;
        border-radius: 14px 14px 14px 5px;
        background: var(--brand-900);
        color: #ffffff;
        font-size: 19px;
        font-weight: 800;
    }

    .store-brand > span:last-child {
        display: grid;
        gap: 1px;
    }

    .store-brand strong {
        font-size: 17px;
        letter-spacing: -0.035em;
    }

    .store-brand small {
        color: var(--ink-500);
        font-size: 10px;
        letter-spacing: 0.015em;
    }

    .store-nav,
    .store-nav .nav-actions {
        display: flex;
        align-items: center;
        gap: 22px;
    }

    .store-nav .nav-links {
        gap: 24px;
    }

    .store-nav .nav-links a,
    .store-nav .nav-actions > a:not(.store-cta):not(.store-login-link) {
        color: var(--ink-700);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .store-nav .nav-links a:hover,
    .store-nav .nav-actions > a:hover {
        color: var(--brand-700);
    }

    .store-nav .nav-actions {
        gap: 16px;
        padding-left: 20px;
        border-left: 1px solid var(--line);
    }

    .store-cart-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .store-login-link {
        color: var(--brand-900);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }

    .store-manager-menu {
        position: relative;
        z-index: 1;
        flex: 0 0 auto;
    }

    .store-manager-menu[open] {
        z-index: 21;
    }

    .store-manager-menu summary {
        display: inline-flex;
        min-height: 40px;
        align-items: center;
        gap: 8px;
        color: var(--ink-700);
        font-size: 13px;
        font-weight: 650;
        cursor: pointer;
        list-style: none;
        white-space: nowrap;
    }

    .store-manager-menu summary::-webkit-details-marker {
        display: none;
    }

    .store-manager-menu summary > span {
        color: var(--brand-700);
        font-size: 15px;
        transition: transform 150ms ease;
    }

    .store-manager-menu[open] summary > span {
        transform: rotate(180deg);
    }

    .store-manager-menu summary:hover {
        color: var(--brand-700);
    }

    .store-manager-menu summary:focus-visible,
    .store-manager-dropdown a:focus-visible {
        outline: 3px solid rgba(93, 139, 103, 0.3);
        outline-offset: 3px;
    }

    .store-manager-dropdown {
        position: absolute;
        z-index: 22;
        top: calc(100% + 8px);
        right: 0;
        display: grid;
        width: 194px;
        padding: 6px;
        border: 1px solid var(--line);
        background: #ffffff;
        box-shadow: 0 12px 28px rgba(27, 52, 35, 0.14);
    }

    .store-manager-dropdown a {
        display: flex;
        min-height: 40px;
        align-items: center;
        padding: 8px 11px;
        color: var(--ink-700);
        font-size: 12px;
        font-weight: 650;
        text-decoration: none;
        white-space: nowrap;
    }

    .store-manager-dropdown a:hover {
        background: #f2f6f1;
        color: var(--brand-800);
    }

    .store-cta {
        display: inline-flex;
        min-height: 50px;
        align-items: center;
        justify-content: center;
        gap: 26px;
        padding: 0 20px;
        border: 1px solid var(--brand-900);
        border-radius: 5px;
        background: var(--brand-900);
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: background-color 160ms ease, transform 160ms ease, box-shadow 160ms ease;
    }

    .store-cta:hover {
        background: var(--brand-950);
        box-shadow: 0 8px 18px rgba(16, 59, 44, 0.18);
        color: #ffffff;
        transform: translateY(-1px);
    }

    .store-cta-small {
        min-height: 42px;
        gap: 12px;
        padding-inline: 16px;
        border-radius: 5px;
        font-size: 12px;
        text-decoration: none;
    }

    .storefront {
        width: 100%;
    }

    .store-hero {
        display: grid;
        width: min(100%, 1440px);
        min-height: 570px;
        grid-template-columns: minmax(0, 0.92fr) minmax(0, 1.08fr);
        align-items: stretch;
        gap: clamp(32px, 6vw, 90px);
        margin: 0 auto;
        padding: 62px 38px 72px;
        background: transparent;
    }

    .store-hero-copy {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        justify-content: center;
        padding: 12px 0 12px 16px;
    }

    .store-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--brand-700);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.11em;
        text-transform: uppercase;
    }

    .store-hero .store-eyebrow {
        padding: 9px 12px;
        border-left: 2px solid #9bbda0;
        background: #edf3ec;
        letter-spacing: 0.06em;
    }

    .store-hero h1 {
        max-width: 10ch;
        margin: 25px 0 18px;
        color: var(--brand-950);
        font-family: Georgia, "Times New Roman", serif;
        font-size: clamp(45px, 5.2vw, 72px);
        font-weight: 500;
        line-height: 1.04;
        letter-spacing: -0.06em;
    }

    .store-hero h1 em {
        color: var(--brand-700);
        font-weight: 500;
    }

    .store-hero-copy > p {
        max-width: 440px;
        margin: 0;
        color: var(--ink-500);
        font-size: 15px;
        line-height: 1.85;
    }

    .store-hero-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 22px;
        margin-top: 28px;
    }

    .store-text-link {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: var(--brand-800);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }

    .store-text-link:hover {
        color: var(--brand-950);
    }

    .store-hero-proof {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-top: 42px;
        padding-top: 19px;
        border-top: 1px solid var(--line);
    }

    .proof-icon {
        display: grid;
        width: 30px;
        height: 30px;
        place-items: center;
        border: 1px solid #c8dcca;
        border-radius: 50%;
        color: var(--brand-700);
        font-size: 13px;
    }

    .store-hero-proof > span:last-child,
    .store-photo-note > span:last-child {
        display: grid;
        gap: 2px;
    }

    .store-hero-proof strong,
    .store-photo-note strong {
        color: var(--ink-900);
        font-size: 12px;
    }

    .store-hero-proof small,
    .store-photo-note small {
        color: var(--ink-500);
        font-size: 11px;
    }

    .store-hero-media {
        position: relative;
        min-height: 440px;
        align-self: center;
        margin-right: 12px;
    }

    .store-hero-media::before {
        position: absolute;
        top: -18px;
        right: -18px;
        width: 42%;
        height: 42%;
        border-top: 1px solid #9ab59d;
        border-right: 1px solid #9ab59d;
        content: "";
    }

    .store-hero-media > img {
        display: block;
        width: 100%;
        height: 440px;
        object-fit: cover;
        object-position: center;
        box-shadow: 20px 20px 0 #e8eee5;
    }

    .store-photo-note {
        position: absolute;
        right: -16px;
        bottom: 26px;
        display: flex;
        min-width: 230px;
        align-items: center;
        gap: 12px;
        padding: 15px 19px;
        border: 1px solid var(--line);
        background: #ffffff;
        box-shadow: var(--shadow-card);
    }

    .store-photo-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: #72a27b;
        box-shadow: 0 0 0 5px #edf4ed;
    }

    .store-hero-index {
        position: absolute;
        right: 0;
        top: calc(100% + 24px);
        color: var(--ink-500);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.15em;
    }

    .store-benefits,
    .store-discovery,
    .store-steps {
        width: min(100%, 1360px);
        margin: 0 auto;
        padding: 76px 40px;
    }

    .store-benefits {
        border-top: 1px solid var(--line);
    }

    .store-section-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 30px;
        margin-bottom: 32px;
    }

    .store-section-heading h2,
    .steps-intro h2 {
        max-width: 19ch;
        margin: 11px 0 0;
        color: var(--brand-950);
        font-family: Georgia, "Times New Roman", serif;
        font-size: clamp(30px, 3.5vw, 43px);
        font-weight: 500;
        line-height: 1.15;
        letter-spacing: -0.045em;
    }

    .store-section-heading > p {
        max-width: 360px;
        margin: 0 0 4px;
        color: var(--ink-500);
        font-size: 13px;
        line-height: 1.8;
    }

    .store-benefit-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        border-top: 1px solid var(--line);
        border-bottom: 1px solid var(--line);
    }

    .store-benefit {
        position: relative;
        display: grid;
        min-height: 220px;
        align-content: start;
        padding: 26px 28px;
        border-right: 1px solid var(--line);
    }

    .store-benefit:last-child {
        border-right: 0;
    }

    .benefit-number {
        color: #93a398;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.12em;
    }

    .benefit-icon {
        display: grid;
        width: 44px;
        height: 44px;
        margin: 17px 0;
        place-items: center;
        border: 1px solid #d5e2d6;
        border-radius: 50%;
        color: var(--brand-700);
        font-size: 22px;
    }

    .store-benefit h3 {
        margin: 0 0 7px;
        color: var(--brand-950);
        font-size: 16px;
    }

    .store-benefit p {
        max-width: 290px;
        margin: 0;
        color: var(--ink-500);
        font-size: 12px;
        line-height: 1.75;
    }

    .store-discovery {
        padding-top: 50px;
        background: #f0f4ee;
    }

    .store-discovery-grid {
        display: grid;
        min-height: 380px;
        grid-template-columns: 1.15fr 0.85fr;
        grid-template-rows: repeat(2, minmax(175px, 1fr));
        gap: 12px;
    }

    .discovery-card {
        position: relative;
        display: flex;
        min-width: 0;
        overflow: hidden;
        flex-direction: column;
        justify-content: flex-end;
        padding: 28px;
        color: var(--brand-950);
        text-decoration: none;
        transition: transform 160ms ease, box-shadow 160ms ease;
    }

    .discovery-card:hover {
        box-shadow: var(--shadow-raised);
        color: var(--brand-950);
        transform: translateY(-2px);
    }

    .discovery-card-photo {
        grid-row: span 2;
        min-height: 362px;
        color: #ffffff;
    }

    .discovery-card-photo img,
    .discovery-overlay {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
    }

    .discovery-card-photo img {
        object-fit: cover;
    }

    .discovery-overlay {
        background: linear-gradient(0deg, rgba(10, 35, 25, 0.82), transparent 75%);
    }

    .discovery-copy {
        position: relative;
        z-index: 1;
        display: grid;
        gap: 9px;
    }

    .discovery-copy small {
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 0.14em;
    }

    .discovery-copy strong {
        max-width: 19ch;
        font-family: Georgia, "Times New Roman", serif;
        font-size: clamp(22px, 2.4vw, 31px);
        font-weight: 500;
        line-height: 1.16;
    }

    .discovery-copy > span {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        font-size: 11px;
    }

    .discovery-card-photo .discovery-copy > span,
    .discovery-card-photo .discovery-copy small {
        color: #eef5ef;
    }

    .discovery-card-sage {
        background: #dce8dd;
    }

    .discovery-card-cream {
        background: #eee8d8;
    }

    .discovery-card-sage .discovery-copy strong,
    .discovery-card-cream .discovery-copy strong {
        font-size: 22px;
    }

    .discovery-mark {
        position: absolute;
        top: 19px;
        right: 21px;
        color: rgba(21, 75, 53, 0.28);
        font-family: Georgia, "Times New Roman", serif;
        font-size: 52px;
    }

    .store-steps {
        display: grid;
        grid-template-columns: 0.8fr 1.2fr;
        gap: clamp(40px, 8vw, 120px);
        padding-top: 84px;
        padding-bottom: 84px;
    }

    .steps-intro > p {
        max-width: 330px;
        margin: 14px 0 23px;
        color: var(--ink-500);
        font-size: 13px;
        line-height: 1.8;
    }

    .steps-list {
        display: grid;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .steps-list li {
        display: flex;
        gap: 22px;
        padding: 20px 0;
        border-bottom: 1px solid var(--line);
    }

    .steps-list li:first-child {
        border-top: 1px solid var(--line);
    }

    .steps-list li > span {
        color: var(--brand-700);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.12em;
    }

    .steps-list strong {
        color: var(--brand-950);
        font-size: 14px;
    }

    .steps-list p {
        margin: 4px 0 0;
        color: var(--ink-500);
        font-size: 12px;
    }

    .store-footer {
        padding: 0 40px;
        background: var(--brand-950);
        color: #ffffff;
    }

    .footer-main,
    .footer-bottom {
        display: flex;
        width: min(100%, 1280px);
        align-items: center;
        justify-content: space-between;
        gap: 26px;
        margin: 0 auto;
    }

    .footer-main {
        min-height: 145px;
    }

    .footer-brand,
    .footer-brand strong {
        color: #ffffff;
    }

    .footer-brand small,
    .footer-main > p {
        color: #c3d6c9;
    }

    .footer-brand .store-brand-mark {
        border: 1px solid rgba(255,255,255,0.28);
        background: rgba(255,255,255,0.09);
    }

    .footer-main > p {
        max-width: 290px;
        font-size: 12px;
    }

    .footer-top-link,
    .footer-bottom a,
    .footer-bottom {
        color: #d5e4d8;
        font-size: 11px;
        text-decoration: none;
    }

    .footer-bottom {
        min-height: 58px;
        border-top: 1px solid rgba(255,255,255,0.15);
    }

    .footer-bottom > div {
        display: flex;
        flex-wrap: wrap;
        gap: 22px;
    }

    .catalog-shell {
        width: min(100%, 1380px);
        margin: 0 auto;
        padding: 48px 34px 72px;
    }

    .catalog-intro {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 28px;
        margin: 0 0 34px;
        padding-bottom: 27px;
        border-bottom: 1px solid var(--line);
    }

    .catalog-intro h1 {
        margin: 10px 0 7px;
        color: var(--brand-950);
        font-family: Georgia, "Times New Roman", serif;
        font-size: clamp(36px, 4vw, 52px);
        font-weight: 500;
        line-height: 1.1;
        letter-spacing: -0.05em;
        text-transform: capitalize;
    }

    .catalog-intro p {
        max-width: 550px;
        margin: 0;
        color: var(--ink-500);
        font-size: 13px;
    }

    .catalog-help-link {
        display: grid;
        gap: 5px;
        padding: 12px 0 12px 20px;
        border-left: 1px solid #cbd9ce;
        color: var(--ink-500);
        font-size: 11px;
        text-decoration: none;
    }

    .catalog-help-link strong {
        color: var(--brand-800);
        font-size: 12px;
    }

    .catalog-layout {
        display: grid;
        grid-template-columns: minmax(210px, 250px) minmax(0, 1fr);
        align-items: start;
        gap: 34px;
    }

    .catalog-filter-panel {
        position: sticky;
        top: 24px;
        padding: 20px;
        border: 1px solid var(--line);
        background: #ffffff;
    }

    .catalog-filter-title {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 18px;
        border-bottom: 1px solid var(--line);
    }

    .filter-symbol {
        display: grid;
        width: 38px;
        height: 38px;
        place-items: center;
        border: 1px solid #d6e2d7;
        border-radius: 50%;
        color: var(--brand-700);
        font-size: 22px;
    }

    .catalog-filter-title > div {
        display: grid;
        gap: 2px;
    }

    .catalog-filter-title strong {
        color: var(--brand-950);
        font-size: 13px;
    }

    .catalog-filter-title small {
        color: var(--ink-500);
        font-size: 10px;
    }

    .catalog-filter {
        display: grid;
        gap: 9px;
        margin-top: 20px;
    }

    .catalog-filter label {
        margin-top: 8px;
        color: var(--ink-700);
        font-size: 11px;
        font-weight: 700;
    }

    .catalog-filter input,
    .catalog-filter select {
        min-height: 43px;
        padding: 10px;
        border-radius: 5px;
        font-size: 12px;
    }

    .catalog-filter button {
        display: flex;
        min-height: 44px;
        align-items: center;
        justify-content: space-between;
        margin-top: 8px;
        padding: 0 13px;
        border: 0;
        border-radius: 5px;
        background: var(--brand-900);
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .catalog-filter button:hover {
        background: var(--brand-950);
    }

    .catalog-reset {
        padding: 8px;
        color: var(--ink-500);
        font-size: 11px;
        text-align: center;
        text-decoration: none;
    }

    .catalog-aside-note {
        display: flex;
        gap: 9px;
        margin-top: 23px;
        padding-top: 14px;
        border-top: 1px solid var(--line);
    }

    .catalog-aside-note > span {
        display: grid;
        width: 17px;
        height: 17px;
        flex: 0 0 17px;
        place-items: center;
        border: 1px solid #cadaca;
        border-radius: 50%;
        color: var(--brand-700);
        font-size: 10px;
    }

    .catalog-aside-note p {
        margin: 0;
        color: var(--ink-500);
        font-size: 10px;
        line-height: 1.6;
    }

    .catalog-results {
        min-width: 0;
    }

    .catalog-results-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
    }

    .catalog-results-heading h2 {
        margin: 6px 0 0;
        color: var(--brand-950);
        font-family: Georgia, "Times New Roman", serif;
        font-size: 25px;
        font-weight: 500;
    }

    .catalog-result-note {
        color: var(--ink-500);
        font-size: 10px;
    }

    .catalog-product-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        align-items: stretch;
        gap: 18px;
    }

    .catalog-product-card {
        display: flex;
        min-width: 0;
        flex-direction: column;
        border: 1px solid var(--line);
        background: #ffffff;
        transition: border-color 160ms ease, box-shadow 160ms ease, transform 160ms ease;
    }

    .catalog-product-card:hover {
        z-index: 1;
        border-color: #b7ceb9;
        box-shadow: var(--shadow-raised);
        transform: translateY(-3px);
    }

    .catalog-product-media {
        position: relative;
        display: grid;
        min-height: 215px;
        overflow: hidden;
        place-items: center;
        background: #f0f3ed;
        color: var(--ink-500);
        text-decoration: none;
    }

    .catalog-product-media img {
        display: block;
        width: 100%;
        height: 215px;
        object-fit: cover;
        transition: transform 300ms ease;
    }

    .catalog-product-card:hover .catalog-product-media img {
        transform: scale(1.035);
    }

    .catalog-image-placeholder {
        display: grid;
        justify-items: center;
        gap: 8px;
        font-size: 10px;
    }

    .catalog-image-placeholder > span {
        color: #97ab98;
        font-size: 25px;
    }

    .catalog-image-index {
        position: absolute;
        top: 12px;
        left: 12px;
        padding: 6px 8px;
        background: rgba(255,255,255,0.92);
        color: var(--brand-800);
        font-size: 8px;
        font-weight: 800;
        letter-spacing: 0.1em;
    }

    .catalog-product-content {
        display: flex;
        flex: 1;
        flex-direction: column;
        padding: 15px;
    }

    .catalog-product-kicker {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 5px 10px;
        color: var(--brand-700);
        font-size: 9px;
        font-weight: 700;
    }

    .catalog-product-kicker span:last-child {
        color: var(--ink-500);
    }

    .catalog-product-content h3 {
        margin: 10px 0 5px;
        color: var(--brand-950);
        font-family: Georgia, "Times New Roman", serif;
        font-size: 19px;
        font-weight: 500;
        line-height: 1.25;
    }

    .catalog-product-content h3 a {
        color: inherit;
        text-decoration: none;
    }

    .catalog-product-weight {
        margin: 0;
        color: var(--ink-500);
        font-size: 10px;
    }

    .catalog-product-purchase {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-top: auto;
        padding-top: 16px;
    }

    .catalog-product-price {
        color: var(--brand-950);
        font-size: 16px;
        font-weight: 800;
        letter-spacing: -0.025em;
        white-space: nowrap;
    }

    .catalog-add-form {
        display: flex;
        align-items: center;
        gap: 5px;
        margin: 0;
    }

    .catalog-add-form input {
        width: 44px;
        min-height: 36px;
        padding: 5px;
        border-radius: 4px;
        font-size: 11px;
        text-align: center;
    }

    .catalog-add-form button {
        display: inline-flex;
        min-height: 36px;
        align-items: center;
        gap: 7px;
        padding: 0 9px;
        border: 0;
        border-radius: 4px;
        background: var(--brand-900);
        color: #ffffff;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
    }

    .catalog-add-form button:hover {
        background: var(--brand-950);
    }

    .catalog-detail-link {
        display: flex;
        justify-content: space-between;
        margin-top: 13px;
        padding-top: 11px;
        border-top: 1px solid var(--line);
        color: var(--brand-800);
        font-size: 10px;
        font-weight: 700;
        text-decoration: none;
    }

    .catalog-sold-out {
        padding: 6px 9px;
        background: #f6f0e5;
        color: #755c31;
        font-size: 9px;
        font-weight: 700;
    }

    .catalog-empty {
        display: grid;
        min-height: 320px;
        align-content: center;
        justify-items: center;
        padding: 35px;
        border: 1px dashed #cbd9ce;
        background: #fbfcfa;
        text-align: center;
    }

    .catalog-empty > span {
        color: #94ae98;
        font-size: 30px;
    }

    .catalog-empty h3 {
        margin: 12px 0 4px;
        color: var(--brand-950);
        font-family: Georgia, "Times New Roman", serif;
        font-size: 24px;
        font-weight: 500;
    }

    .catalog-empty p {
        color: var(--ink-500);
        font-size: 12px;
    }

    .catalog-empty a {
        color: var(--brand-700);
        font-size: 12px;
        font-weight: 700;
    }

    .dashboard-topbar-heading {
        display: grid;
        gap: 5px;
    }

    .dashboard-topbar-heading > span,
    .dashboard-breadcrumb {
        color: #78877c;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .dashboard-topbar-heading > span span,
    .dashboard-breadcrumb span {
        padding-inline: 5px;
        color: #a4b0a7;
    }

    .dashboard-topbar-heading h1 {
        margin: 0;
        color: var(--brand-950);
        font-size: 17px;
        font-weight: 750;
    }

    .dashboard-profile {
        display: flex;
        align-items: center;
        gap: 9px;
        padding-right: 7px;
    }

    .dashboard-profile-mark {
        display: grid;
        width: 36px;
        height: 36px;
        place-items: center;
        border: 1px solid #d5e2d7;
        border-radius: 50%;
        background: #eaf1e9;
        color: var(--brand-900);
        font-size: 13px;
        font-weight: 800;
    }

    .dashboard-profile > span:last-child {
        display: grid;
        gap: 1px;
    }

    .dashboard-profile small {
        color: var(--ink-500);
        font-size: 9px;
    }

    .dashboard-profile strong {
        color: var(--brand-950);
        font-size: 11px;
    }

    .dashboard-page {
        width: min(100%, 1600px);
        padding: 31px clamp(18px, 3vw, 42px) 56px;
    }

    .dashboard-intro {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 24px;
    }

    .dashboard-intro .eyebrow {
        margin: 0 0 8px;
        font-size: 9px;
        letter-spacing: 0.13em;
    }

    .dashboard-intro h2 {
        margin: 0 0 5px;
        color: var(--brand-950);
        font-family: Georgia, "Times New Roman", serif;
        font-size: clamp(26px, 3vw, 36px);
        font-weight: 500;
        letter-spacing: -0.045em;
    }

    .dashboard-intro p {
        margin: 0;
        color: var(--ink-500);
        font-size: 12px;
    }

    .dashboard-primary-action {
        display: inline-flex;
        min-height: 42px;
        flex: 0 0 auto;
        align-items: center;
        gap: 9px;
        padding: 0 15px;
        background: var(--brand-900);
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        transition: background-color 150ms ease, transform 150ms ease;
    }

    .dashboard-primary-action:hover {
        background: var(--brand-950);
        color: #ffffff;
        transform: translateY(-1px);
    }

    .dashboard-primary-action > span {
        font-size: 17px;
        line-height: 1;
    }

    .dashboard-stat-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        margin-bottom: 22px;
        border: 1px solid var(--line);
        background: #ffffff;
    }

    .dashboard-stat {
        display: grid;
        min-width: 0;
        align-content: start;
        gap: 10px;
        padding: 19px 21px;
        border-right: 1px solid var(--line);
    }

    .dashboard-stat:last-child {
        border-right: 0;
    }

    .dashboard-stat-heading {
        display: flex;
        align-items: center;
        gap: 9px;
        color: var(--ink-500);
        font-size: 10px;
        font-weight: 650;
    }

    .dashboard-stat-icon {
        display: grid;
        width: 29px;
        height: 29px;
        place-items: center;
        border: 1px solid #dce8dd;
        background: #f2f6f1;
        color: var(--brand-800);
        font-size: 11px;
        font-weight: 800;
    }

    .dashboard-stat-value {
        overflow-wrap: anywhere;
        color: var(--brand-950);
        font-size: clamp(21px, 2.2vw, 29px);
        font-weight: 750;
        line-height: 1.15;
        letter-spacing: -0.045em;
    }

    .dashboard-stat-note {
        color: #8a968e;
        font-size: 9px;
    }

    .dashboard-analysis-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.45fr) minmax(250px, 0.75fr);
        gap: 16px;
        margin-bottom: 22px;
    }

    .sales-overview-card,
    .order-mix-card {
        min-width: 0;
        padding: 23px;
        border: 1px solid var(--line);
        background: #ffffff;
    }

    .sales-overview-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .sales-overview-heading h2 {
        margin: 5px 0 0;
        color: var(--brand-950);
        font-family: Georgia, "Times New Roman", serif;
        font-size: 21px;
        font-weight: 500;
    }

    .dashboard-section-kicker {
        color: #859389;
        font-size: 8px;
        font-weight: 800;
        letter-spacing: 0.14em;
    }

    .sales-overview-heading > a,
    .recent-sales-title a {
        color: var(--brand-700);
        font-size: 10px;
        font-weight: 700;
        text-decoration: none;
    }

    .sales-total-block {
        display: grid;
        gap: 5px;
        margin: 22px 0 21px;
        padding: 17px 19px;
        border-left: 3px solid #548365;
        background: #f3f6f1;
    }

    .sales-total-block > span,
    .sales-total-block > small {
        color: var(--ink-500);
        font-size: 10px;
    }

    .sales-total-block strong {
        color: var(--brand-950);
        font-size: clamp(24px, 3vw, 35px);
        font-weight: 750;
        letter-spacing: -0.05em;
    }

    .recent-sales-title {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
    }

    .recent-sales-title strong {
        color: var(--ink-700);
        font-size: 10px;
    }

    .recent-sale-row {
        display: grid;
        grid-template-columns: minmax(90px, 0.75fr) minmax(40px, 1fr) minmax(95px, auto);
        align-items: center;
        gap: 11px;
        padding: 8px 0;
        border-top: 1px solid #edf1ec;
    }

    .recent-sale-row > span:first-child {
        overflow: hidden;
        color: var(--ink-500);
        font-size: 9px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .recent-sale-row > strong {
        color: var(--brand-950);
        font-size: 9px;
        text-align: right;
        white-space: nowrap;
    }

    .recent-sale-track,
    .order-mix-track {
        display: block;
        height: 6px;
        overflow: hidden;
        background: #edf2eb;
    }

    .recent-sale-track i,
    .order-mix-track i {
        display: block;
        height: 100%;
        background: #689777;
    }

    .order-mix-total {
        color: var(--ink-500);
        font-size: 9px;
    }

    .order-mix-list {
        display: grid;
        gap: 17px;
        margin: 25px 0;
    }

    .order-mix-row {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 7px 10px;
        color: var(--ink-700);
        font-size: 10px;
    }

    .order-mix-row > strong {
        color: var(--brand-950);
    }

    .order-mix-track {
        grid-column: 1 / -1;
        height: 5px;
    }

    .order-mix-link {
        display: flex;
        justify-content: space-between;
        padding-top: 13px;
        border-top: 1px solid var(--line);
        color: var(--brand-700);
        font-size: 10px;
        font-weight: 700;
        text-decoration: none;
    }

    .quick-links-panel .panel-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 15px;
    }

    .quick-links-panel .panel-heading h2 {
        margin: 5px 0 0;
    }

    .dashboard-page > .panel {
        border-radius: 4px;
        box-shadow: none;
    }

    .dashboard-page .quick-links a {
        min-height: 54px;
        border-radius: 4px;
        background: #f8faf7;
        font-size: 11px;
    }

    .dashboard-page .table-wrapper {
        border-color: var(--line);
        border-radius: 4px;
    }

    .dashboard-page th {
        background: #f1f5f0;
        color: #53665a;
        font-size: 9px;
    }

    .dashboard-page td {
        color: #536158;
        font-size: 11px;
    }

    .dashboard-page .panel > p:last-child {
        margin-bottom: 0;
    }

    @media (max-width: 1100px) {
        .dashboard-stat-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dashboard-stat:nth-child(2) {
            border-right: 0;
        }

        .dashboard-stat:nth-child(-n + 2) {
            border-bottom: 1px solid var(--line);
        }
    }

    @media (max-width: 700px) {
        .dashboard-page {
            padding: 22px 16px 38px;
        }

        .dashboard-topbar-heading > span,
        .dashboard-breadcrumb {
            font-size: 9px;
        }

        .dashboard-topbar-heading h1 {
            font-size: 16px;
        }

        .dashboard-intro {
            align-items: flex-start;
            flex-direction: column;
            gap: 16px;
            margin-bottom: 19px;
        }

        .dashboard-primary-action {
            width: 100%;
            justify-content: center;
        }

        .dashboard-stat {
            gap: 8px;
            padding: 14px;
        }

        .dashboard-stat-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 7px;
            font-size: 9px;
        }

        .dashboard-stat-icon {
            width: 26px;
            height: 26px;
        }

        .dashboard-stat-value {
            font-size: clamp(18px, 5vw, 23px);
        }

        .dashboard-stat-note {
            font-size: 8px;
        }

        .dashboard-analysis-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 12px;
        }

        .sales-overview-card,
        .order-mix-card {
            padding: 17px;
        }

        .sales-overview-heading h2 {
            font-size: 19px;
        }

        .quick-links-panel .panel-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 4px;
        }
    }

    @media (max-width: 420px) {
        .dashboard-stat-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .dashboard-stat,
        .dashboard-stat:nth-child(2) {
            border-right: 0;
            border-bottom: 1px solid var(--line);
        }

        .dashboard-stat:last-child {
            border-bottom: 0;
        }

        .dashboard-stat-heading {
            align-items: center;
            flex-direction: row;
        }
    }

    .product-layout {
        gap: clamp(18px, 3vw, 34px);
        align-items: stretch;
    }

    .product-layout .media-card {
        min-width: 0;
        padding: 12px;
        border: 1px solid var(--line);
        background: #f0f3eb;
        box-shadow: none;
    }

    .product-layout .product-image {
        min-height: 100%;
        background: #e7ece2;
    }

    .product-layout .product-image img {
        width: 100%;
        min-height: 460px;
        height: 100%;
        object-fit: cover;
    }

    .product-layout .detail-card {
        display: flex;
        flex-direction: column;
        padding: clamp(22px, 4vw, 42px);
        border: 1px solid var(--line);
        background: #ffffff;
        box-shadow: none;
    }

    .product-layout .detail-card .eyebrow {
        color: #708673;
        font-size: 10px;
        letter-spacing: 0.12em;
    }

    .product-layout .detail-card h1 {
        margin: 0 0 8px;
        color: var(--brand-950);
        font-family: Georgia, "Times New Roman", serif;
        font-size: clamp(32px, 4vw, 48px);
        font-weight: 500;
        letter-spacing: -0.05em;
    }

    .product-layout .detail-card .price {
        margin: 0 0 24px;
        color: var(--brand-800);
        font-size: clamp(25px, 3vw, 34px);
        font-weight: 750;
        letter-spacing: -0.04em;
    }

    .product-layout .meta-list {
        border-top: 1px solid var(--line);
    }

    .product-layout .meta-item {
        padding: 11px 0;
        border-bottom: 1px solid var(--line);
    }

    .product-layout .description-box {
        margin: 19px 0;
        padding: 0;
        border: 0;
        background: transparent;
    }

    .product-layout .purchase-form {
        margin-top: auto;
        padding-top: 18px;
        border-top: 1px solid var(--line);
    }

    .product-layout .button,
    .product-layout .button-secondary {
        min-height: 46px;
        border-radius: 2px;
    }

    .info-card {
        border: 1px solid var(--line);
        border-radius: 0;
        background: #f4f6f1;
        box-shadow: none;
    }

    .cart-layout {
        align-items: start;
        gap: 20px;
    }

    .cart-layout .table-wrap {
        border: 1px solid var(--line);
        border-radius: 0;
        box-shadow: none;
    }

    .cart-layout .summary {
        position: sticky;
        top: 20px;
        padding: 24px;
        border: 1px solid #dfe7dc;
        border-top: 3px solid var(--brand-800);
        border-radius: 0;
        background: #ffffff;
        box-shadow: none;
    }

    .cart-layout .summary-title {
        color: var(--brand-950);
        font-family: Georgia, "Times New Roman", serif;
        font-size: 22px;
    }

    .cart-layout .summary-total {
        padding: 15px 0;
        border-top: 1px solid var(--line);
        border-bottom: 1px solid var(--line);
    }

    .cart-layout .summary-actions .button {
        min-height: 44px;
        border-radius: 2px;
    }

    .checkout-layout {
        align-items: start;
        gap: clamp(16px, 2.5vw, 30px);
    }

    .checkout-layout .order-summary {
        position: sticky;
        top: 20px;
        padding: 23px;
        border: 1px solid var(--line);
        border-top: 3px solid var(--brand-800);
        border-radius: 0;
        background: #ffffff;
        box-shadow: none;
    }

    .checkout-layout .checkout-form {
        padding: clamp(20px, 3vw, 32px);
        border: 1px solid var(--line);
        border-radius: 0;
        background: #ffffff;
        box-shadow: none;
    }

    .checkout-layout .checkout-form h2,
    .checkout-layout .section-heading {
        color: var(--brand-950);
        font-family: Georgia, "Times New Roman", serif;
        font-size: 22px;
        font-weight: 500;
    }

    .checkout-layout .button,
    .checkout-layout button[type="submit"] {
        min-height: 46px;
        border-radius: 2px;
    }

    .admin-main,
    .karyawan-main {
        background: #f5f7f3;
    }

    .admin-topbar,
    .karyawan-topbar {
        min-height: 76px;
        padding: 14px clamp(18px, 2.5vw, 36px);
        border-bottom-color: #e3e9e1;
        background: rgba(255, 255, 255, 0.96);
        box-shadow: 0 4px 16px rgba(31, 56, 38, 0.035);
        backdrop-filter: blur(12px);
    }

    .admin-topbar h1,
    .karyawan-page-heading h1 {
        color: var(--brand-950);
        font-size: 16px;
        font-weight: 750;
        letter-spacing: -0.02em;
    }

    .admin-info,
    .karyawan-user {
        gap: 12px;
        font-size: 11px;
    }

    .container {
        width: min(100%, 1500px);
        padding: 30px clamp(18px, 3vw, 42px) 48px;
    }

    body:has(.admin-sidebar) main .page-heading,
    body:has(.karyawan-sidebar) main .page-heading {
        margin-bottom: 20px;
        padding: 0 0 18px;
        border: 0;
        border-bottom: 1px solid #dfe7dd;
        border-radius: 0;
        background: transparent;
        box-shadow: none;
    }

    body:has(.admin-sidebar) main .page-heading h1,
    body:has(.admin-sidebar) main .page-heading h2,
    body:has(.karyawan-sidebar) main .page-heading h1,
    body:has(.karyawan-sidebar) main .page-heading h2 {
        color: var(--brand-950);
        font-family: Georgia, "Times New Roman", serif;
        font-size: clamp(26px, 3vw, 34px);
        font-weight: 500;
        letter-spacing: -0.04em;
    }

    body:has(.admin-sidebar) main :is(.form-card, .card, .panel, .table-wrap, .table-wrapper),
    body:has(.karyawan-sidebar) main :is(.form-card, .card, .panel, .table-wrap, .table-wrapper) {
        border-color: #e0e7de;
        border-radius: 3px;
        box-shadow: 0 5px 16px rgba(32, 54, 37, 0.035);
    }

    body:has(.admin-sidebar) main .form-card,
    body:has(.karyawan-sidebar) main .form-card {
        padding: clamp(20px, 3vw, 32px);
        background: #ffffff;
    }

    body:has(.admin-sidebar) main :is(.form-card-heading, .card-heading) {
        padding-bottom: 14px;
        border-bottom: 1px solid #e8ede7;
    }

    body:has(.admin-sidebar) main :is(.form-group, .form-field, .field-group) label,
    body:has(.karyawan-sidebar) main :is(.form-group, .form-field, .field-group) label {
        color: #43564a;
        font-size: 11px;
        font-weight: 700;
    }

    body:has(.admin-sidebar) main :is(input:not([type="hidden"]), select, textarea),
    body:has(.karyawan-sidebar) main :is(input:not([type="hidden"]), select, textarea) {
        min-height: 42px;
        border-color: #dce5db;
        border-radius: 2px;
        background: #ffffff;
        box-shadow: none;
        font: inherit;
        font-size: 12px;
    }

    body:has(.admin-sidebar) main :is(input:not([type="hidden"]), select, textarea):focus,
    body:has(.karyawan-sidebar) main :is(input:not([type="hidden"]), select, textarea):focus {
        border-color: #6b9474;
        outline: 3px solid rgba(107, 148, 116, 0.15);
    }

    body:has(.admin-sidebar) main :is(.table-wrap, .table-wrapper),
    body:has(.karyawan-sidebar) main :is(.table-wrap, .table-wrapper) {
        overflow-x: auto;
        background: #ffffff;
    }

    body:has(.admin-sidebar) main table,
    body:has(.karyawan-sidebar) main table {
        border-collapse: separate;
        border-spacing: 0;
    }

    body:has(.admin-sidebar) main th,
    body:has(.karyawan-sidebar) main th {
        border-bottom: 1px solid #dfe7dd;
        background: #f2f5f0;
        color: #58695e;
        font-size: 9px;
        letter-spacing: 0.08em;
    }

    body:has(.admin-sidebar) main td,
    body:has(.karyawan-sidebar) main td {
        border-bottom-color: #edf1ec;
        color: #46564b;
        font-size: 11px;
    }

    body:has(.admin-sidebar) main tbody tr:hover,
    body:has(.karyawan-sidebar) main tbody tr:hover {
        background: #f8faf7;
    }

    body:has(.admin-sidebar) main :is(.search-form, .filter-form, .filters),
    body:has(.karyawan-sidebar) main :is(.search-form, .filter-form, .filters) {
        padding: 14px;
        border: 1px solid #e1e8df;
        background: #ffffff;
    }

    body:has(.admin-sidebar) main :is(.button, .btn, button[type="submit"]),
    body:has(.karyawan-sidebar) main :is(.button, .btn, button[type="submit"]) {
        transition: background-color 150ms ease, color 150ms ease, border-color 150ms ease, transform 150ms ease;
    }

    body:has(.admin-sidebar) main :is(.button, .btn, button[type="submit"]):focus-visible,
    body:has(.karyawan-sidebar) main :is(.button, .btn, button[type="submit"]):focus-visible {
        outline: 3px solid rgba(93, 139, 103, 0.24);
        outline-offset: 2px;
    }

    @media (max-width: 760px) {
        .product-layout .product-image img {
            min-height: 300px;
            height: 300px;
        }

        .product-layout .detail-card {
            padding: 22px;
        }

        .cart-layout .summary,
        .checkout-layout .order-summary {
            position: static;
        }
    }

    @media (max-width: 700px) {
        .container {
            padding: 22px 16px 38px;
        }

        body:has(.admin-sidebar) main .page-heading,
        body:has(.karyawan-sidebar) main .page-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 12px;
        }

        body:has(.admin-sidebar) main .form-card,
        body:has(.karyawan-sidebar) main .form-card {
            padding: 18px;
        }
    }

    @media (max-width: 900px) {
        :root body :is(.container, .content, .notifications-page, .orders-page, .order-detail-page) {
            padding-right: 20px;
            padding-left: 20px;
        }
    }

    @media (max-width: 700px) {
        :root body :is(.header-inner, .admin-topbar, .karyawan-topbar) {
            flex-wrap: wrap;
        }

        .header-inner {
            align-items: flex-start;
        }

        :root body :is(.nav-links, .nav-account, .admin-info, .karyawan-user, .action-group, .actions-row) {
            flex-wrap: wrap;
        }

        :root body :is(.container, .content, .notifications-page, .orders-page, .order-detail-page) {
            padding-right: 16px;
            padding-left: 16px;
        }

        :root body :is(.table-wrap, .table-container, .orders-table-wrap, .sales-table-wrap) {
            border-radius: 12px;
        }
    }

    @media (max-width: 900px) {
        .store-header {
            position: relative;
            padding-inline: 18px;
        }

        .store-header .header-inner {
            min-height: 72px;
            flex-wrap: wrap;
            gap: 12px 20px;
            padding: 12px 0;
        }

        .store-nav {
            width: 100%;
            justify-content: space-between;
            gap: 14px;
        }

        .store-nav .nav-links {
            flex-wrap: wrap;
            gap: 8px 16px;
        }

        .store-nav .nav-actions {
            flex-wrap: wrap;
            gap: 12px;
            padding-left: 14px;
        }

        .store-hero {
            min-height: auto;
            grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.1fr);
            gap: 30px;
            padding: 48px 28px 60px;
        }

        .store-hero-media,
        .store-hero-media > img {
            min-height: 360px;
            height: 360px;
        }

        .store-benefits,
        .store-discovery,
        .store-steps {
            padding: 60px 28px;
        }

        .catalog-layout {
            grid-template-columns: minmax(185px, 220px) minmax(0, 1fr);
            gap: 22px;
        }

        .catalog-product-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .store-header {
            padding-inline: 16px;
        }

        .store-header .header-inner {
            min-height: auto;
        }

        .store-brand-mark {
            width: 38px;
            height: 38px;
        }

        .store-brand strong {
            font-size: 15px;
        }

        .store-nav {
            align-items: flex-start;
            flex-direction: column;
        }

        .store-nav .nav-links {
            width: 100%;
            justify-content: space-between;
            gap: 8px;
        }

        .store-nav .nav-links a {
            font-size: 12px;
        }

        .store-nav .nav-actions {
            width: 100%;
            justify-content: space-between;
            padding: 10px 0 0;
            border-top: 1px solid var(--line);
            border-left: 0;
        }

        .store-manager-menu summary {
            min-height: 38px;
            font-size: 12px;
        }

        .store-manager-dropdown {
            top: calc(100% + 5px);
            right: 0;
            width: min(194px, calc(100vw - 32px));
        }

        .catalog-shell {
            padding: 32px 18px 50px;
        }

        .catalog-intro {
            align-items: flex-start;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 22px;
        }

        .catalog-help-link {
            width: 100%;
            padding: 10px 0 0;
            border-top: 1px solid var(--line);
            border-left: 0;
        }

        .catalog-layout {
            grid-template-columns: 1fr;
            gap: 28px;
        }

        .catalog-filter-panel {
            position: static;
            padding: 15px;
        }

        .catalog-filter {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            align-items: end;
        }

        .catalog-filter-title,
        .catalog-filter label:nth-of-type(1),
        .catalog-filter input,
        .catalog-filter label:nth-of-type(2),
        .catalog-aside-note {
            grid-column: 1 / -1;
        }

        .catalog-filter button,
        .catalog-reset {
            grid-row: span 2;
        }

        .catalog-aside-note {
            margin-top: 7px;
        }

        .catalog-results-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 4px;
        }

        .catalog-product-grid {
            gap: 12px;
        }

        .catalog-product-media,
        .catalog-product-media img {
            min-height: 165px;
            height: 165px;
        }

        .catalog-product-content {
            padding: 12px;
        }

        .catalog-product-content h3 {
            font-size: 16px;
        }

        .catalog-product-purchase {
            align-items: flex-start;
            flex-direction: column;
        }

        .store-nav .nav-actions > a:not(.store-cta):not(.store-login-link) {
            font-size: 11px;
        }

        .store-cta-small {
            min-height: 38px;
            padding-inline: 12px;
            font-size: 11px;
        }

        .store-hero {
            grid-template-columns: 1fr;
            gap: 34px;
            padding: 42px 20px 56px;
        }

        .store-hero-copy {
            padding: 0;
        }

        .store-hero h1 {
            max-width: 11ch;
            margin-top: 20px;
            font-size: clamp(43px, 12vw, 58px);
        }

        .store-hero-copy > p {
            font-size: 14px;
        }

        .store-hero-proof {
            margin-top: 27px;
        }

        .store-hero-media {
            min-height: 290px;
            margin-right: 9px;
        }

        .store-hero-media > img {
            height: 290px;
            min-height: 290px;
        }

        .store-photo-note {
            right: -9px;
            bottom: 17px;
            min-width: 205px;
            padding: 12px 14px;
        }

        .store-benefits,
        .store-discovery,
        .store-steps {
            padding: 50px 20px;
        }

        .store-section-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 14px;
            margin-bottom: 24px;
        }

        .store-section-heading h2,
        .steps-intro h2 {
            font-size: 34px;
        }

        .store-benefit-grid {
            grid-template-columns: 1fr;
        }

        .store-benefit {
            min-height: 0;
            grid-template-columns: 40px 48px 1fr;
            align-items: center;
            gap: 0 10px;
            padding: 18px 8px;
            border-right: 0;
            border-bottom: 1px solid var(--line);
        }

        .store-benefit:last-child {
            border-bottom: 0;
        }

        .benefit-number {
            grid-row: span 2;
        }

        .benefit-icon {
            grid-row: span 2;
            width: 38px;
            height: 38px;
            margin: 0;
        }

        .store-benefit h3 {
            font-size: 14px;
        }

        .store-benefit p {
            font-size: 11px;
        }

        .store-discovery-grid {
            grid-template-columns: 1fr;
            grid-template-rows: 270px repeat(2, minmax(165px, auto));
        }

        .discovery-card-photo {
            grid-row: auto;
            min-height: 270px;
        }

        .discovery-card {
            padding: 22px;
        }

        .store-steps {
            grid-template-columns: 1fr;
            gap: 28px;
        }

        .footer-main {
            align-items: flex-start;
            flex-direction: column;
            gap: 15px;
            padding: 30px 0;
        }

        .footer-main > p {
            margin: 0;
        }

        .footer-bottom {
            align-items: flex-start;
            flex-direction: column;
            justify-content: center;
            gap: 8px;
            padding: 14px 0;
        }

        .footer-bottom > div {
            gap: 14px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            scroll-behavior: auto !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>
