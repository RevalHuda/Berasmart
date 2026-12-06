<style>
    .notification-menu {
        position: relative;
        z-index: 1;
        flex: 0 0 auto;
    }

    .notification-menu[open] {
        z-index: 2;
    }

    .notification-menu summary {
        position: relative;
        display: inline-flex;
        min-width: 42px;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        border: 1px solid #dce8dd;
        border-radius: 12px;
        background: #f7faf6;
        color: #1d6540;
        cursor: pointer;
        list-style: none;
    }

    .notification-menu summary::-webkit-details-marker {
        display: none;
    }

    .notification-menu summary:focus-visible,
    .notification-menu a:focus-visible,
    .notification-menu button:focus-visible {
        outline: 3px solid #78a987;
        outline-offset: 3px;
    }

    .notification-bell {
        width: 21px;
        height: 21px;
    }

    .notification-badge {
        position: absolute;
        top: -7px;
        right: -7px;
        display: grid;
        min-width: 20px;
        height: 20px;
        place-items: center;
        padding: 0 5px;
        border: 2px solid #ffffff;
        border-radius: 999px;
        background: #b42318;
        color: #ffffff;
        font-size: 10px;
        font-weight: 800;
        line-height: 1;
    }

    .notification-dropdown {
        position: absolute;
        z-index: 3;
        top: calc(100% + 10px);
        right: 0;
        display: flex;
        width: min(380px, calc(100vw - 32px));
        max-height: min(72vh, 480px);
        flex-direction: column;
        overflow: hidden;
        translate: var(--notification-shift-x, 0px) 0;
        border: 1px solid #dce8dd;
        border-radius: 15px;
        background: #ffffff;
        box-shadow: 0 18px 42px rgba(27, 52, 35, 0.18);
        color: #22352a;
    }

    .notification-dropdown-heading,
    .notification-dropdown-footer {
        flex: 0 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 12px 14px;
    }

    .notification-dropdown-heading {
        border-bottom: 1px solid #edf1ec;
        color: #1d3b2d;
        font-size: 13px;
    }

    .notification-dropdown-heading form,
    .notification-dropdown-footer form {
        margin: 0;
    }

    .notification-dropdown button,
    .notification-dropdown-footer a {
        border: 0;
        background: transparent;
        color: #267447;
        font: inherit;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .notification-dropdown-list {
        min-height: 0;
        flex: 1 1 auto;
        overflow-y: auto;
        overscroll-behavior: contain;
        scrollbar-gutter: stable;
    }

    .notification-dropdown-item {
        display: grid;
        gap: 3px;
        padding: 12px 14px;
        border-bottom: 1px solid #edf1ec;
        color: #526357;
        font-size: 12px;
        line-height: 1.45;
        text-decoration: none;
        overflow-wrap: anywhere;
    }

    .notification-dropdown-item:hover,
    .notification-dropdown-item.unread {
        background: #f3f8f2;
    }

    .notification-dropdown-item strong {
        color: #1d3b2d;
        font-size: 13px;
    }

    .notification-dropdown-item time {
        color: #768178;
        font-size: 11px;
    }

    .notification-empty {
        margin: 0;
        padding: 16px;
        color: #68746b;
        font-size: 13px;
        text-align: center;
    }

    .notification-dropdown-footer {
        justify-content: center;
        border-top: 1px solid #edf1ec;
        background: #fbfcfa;
    }

    .notifications-page {
        width: min(100%, 1100px);
        margin: 0 auto;
        padding: 28px;
    }

    .notifications-panel {
        overflow: hidden;
        border: 1px solid #dce8dd;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 10px 24px rgba(36, 54, 44, 0.05);
    }

    .notifications-heading,
    .notification-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 16px 20px;
    }

    .notifications-heading {
        border-bottom: 1px solid #edf1ec;
    }

    .notifications-heading h2 {
        margin: 0;
        color: #174e35;
        font-size: 20px;
    }

    .notifications-heading form,
    .notification-row form {
        margin: 0;
    }

    .notification-row {
        align-items: flex-start;
        border-bottom: 1px solid #edf1ec;
    }

    .notification-row.unread {
        background: #f3f8f2;
    }

    .notification-row-content {
        display: grid;
        min-width: 0;
        gap: 4px;
        color: #526357;
        font-size: 13px;
    }

    .notification-row-content a {
        color: #1d6540;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .notification-row-action,
    .notification-action {
        display: inline-flex;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        padding: 8px 12px;
        border: 1px solid #c4d9c7;
        border-radius: 9px;
        background: #edf4e9;
        color: #267447;
        font: inherit;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .notification-row-action:hover,
    .notification-action:hover {
        background: #e1eee0;
    }

    .notification-empty-page {
        margin: 0;
        padding: 32px 20px;
        color: #68746b;
        text-align: center;
    }

    .whatsapp-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    .whatsapp-actions a {
        background: #eaf6ed;
        border-color: #b8d9bf;
        color: #17653b;
    }

    .whatsapp-unconfigured {
        flex-basis: 100%;
        margin: 0;
        color: #805b00;
        font-size: 12px;
    }

    @media (max-width: 600px) {
        .notifications-page {
            padding: 18px 14px;
        }

        .notifications-heading,
        .notification-row {
            align-items: flex-start;
            flex-direction: column;
            padding: 14px;
        }

        .notification-row-action {
            width: 100%;
        }
    }
</style>
