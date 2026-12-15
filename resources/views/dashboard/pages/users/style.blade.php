<style>
    .users-page {
        --users-primary: #2c3c6f;
        --users-primary-hover: #1f2d58;
        --users-border: #e5e7eb;
    }

    /* =========================
       TABLE ACTION
    ========================= */

    .users-page .users-table-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .users-page .users-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 7px 12px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .users-page .users-action-edit {
        color: #2563eb;
        background: #eff6ff;
        border-color: #bfdbfe;
    }

    .users-page .users-action-edit:hover {
        color: #fff;
        background: #2563eb;
    }

    .users-page .users-action-delete {
        color: #dc2626;
        background: #fef2f2;
        border-color: #fecaca;
    }

    .users-page .users-action-delete:hover {
        color: #fff;
        background: #dc2626;
    }

    /* =========================
       FORM
    ========================= */

    .users-page .users-form {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .users-page .users-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .users-page .users-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 0;
    }

    .users-page .users-field label {
        color: #334155;
        font-size: 13px;
        font-weight: 600;
    }

    .users-page .users-field input,
    .users-page .users-field select {
        box-sizing: border-box;
        width: 100%;
        min-height: 43px;
        padding: 10px 12px;
        border: 1px solid var(--users-border);
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: #1e293b;
        font-size: 13px;
        transition: .2s ease;
    }

    .users-page .users-field input:focus,
    .users-page .users-field select:focus {
        border-color: var(--users-primary);
        box-shadow: 0 0 0 3px rgba(44, 60, 111, .1);
    }

    .users-page .users-field .users-error {
        color: #dc2626;
        font-size: 12px;
    }

    /* =========================
       FORM BUTTONS
    ========================= */

    .users-page .users-form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        padding-top: 20px;
        border-top: 1px solid var(--users-border);
    }

    .users-page .users-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 40px;
        padding: 9px 17px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .users-page .users-btn-primary {
        color: #fff;
        background: var(--users-primary);
    }

    .users-page .users-btn-primary:hover {
        color: #fff;
        background: var(--users-primary-hover);
    }

    .users-page .users-btn-secondary {
        color: #475569;
        background: #f8fafc;
        border-color: var(--users-border);
    }

    .users-page .users-btn-secondary:hover {
        color: #334155;
        background: #e2e8f0;
    }

    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 640px) {
        .users-page .users-form-grid {
            grid-template-columns: 1fr;
        }

        .users-page .users-form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .users-page .users-btn {
            width: 100%;
        }

        .users-page .users-table-actions {
            flex-wrap: wrap;
        }
    }
</style>
