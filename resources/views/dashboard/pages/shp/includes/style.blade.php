<style>
    /* =====================================
       THEME VARIABLES
    ===================================== */

    .upload-page {
        --upload-bg: #f5f7fb;
        --upload-card: #ffffff;
        --upload-text: #273142;
        --upload-muted: #8993a4;
        --upload-border: #e5eaf0;
        --upload-input-bg: #ffffff;
        --upload-drop-bg: #f8fbf8;
        --upload-drop-border: #cbdccf;
        --upload-primary: #2e8730;
        --upload-primary-hover: #246e26;

        padding: 24px;
        color: var(--upload-text);
    }

    /* Dark Theme */
    html[data-bs-theme="dark"] .upload-page,
    body[data-bs-theme="dark"] .upload-page,
    html.dark-mode .upload-page,
    body.dark-mode .upload-page {
        --upload-bg: #111827;
        --upload-card: #1f2937;
        --upload-text: #e5e7eb;
        --upload-muted: #9ca3af;
        --upload-border: #374151;
        --upload-input-bg: #273449;
        --upload-drop-bg: #273449;
        --upload-drop-border: #4b6352;
        --upload-primary: #39a968;
        --upload-primary-hover: #2e955a;
    }

    /* =====================================
       HEADER
    ===================================== */

    .upload-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    .upload-breadcrumb {
        font-size: 12px;
        color: var(--upload-muted);
        margin-bottom: 8px;
    }

    .upload-breadcrumb span {
        margin: 0 7px;
    }

    .upload-header h4 {
        font-size: 22px;
        font-weight: 700;
        color: var(--upload-text);
        margin: 0 0 6px;
    }

    .upload-header p {
        font-size: 13px;
        color: var(--upload-muted);
        margin: 0;
    }

    .upload-back {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: var(--upload-text);
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        padding: 9px 14px;
        border: 1px solid var(--upload-border);
        border-radius: 7px;
        background: var(--upload-card);
    }

    .upload-back:hover {
        color: var(--upload-primary);
        border-color: var(--upload-primary);
    }

    /* =====================================
       WRAPPER & CARD
    ===================================== */

    .upload-wrapper {
        max-width: 760px;
        margin: 0 auto;
    }

    .upload-card {
        background: var(--upload-card);
        border: 1px solid var(--upload-border);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 18px rgba(0, 0, 0, .035);
    }

    .upload-card-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 23px 27px;
        border-bottom: 1px solid var(--upload-border);
    }

    .upload-heading-icon {
        width: 45px;
        height: 45px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: rgba(46, 135, 48, .12);
        color: var(--upload-primary);
        font-size: 23px;
    }

    .upload-card-header h5 {
        font-size: 15px;
        font-weight: 700;
        color: var(--upload-text);
        margin: 0 0 5px;
    }

    .upload-card-header p {
        font-size: 12px;
        color: var(--upload-muted);
        margin: 0;
    }

    .upload-card-body {
        padding: 27px;
    }

    /* =====================================
       FORM
    ===================================== */

    .upload-form-group {
        margin-bottom: 23px;
    }

    .upload-page .upload-label {
        display: block;
        color: var(--upload-text);
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .upload-page .upload-label span {
        color: #dc5454;
    }

    .upload-page .upload-control {
        display: block;
        width: 100%;
        min-height: 44px;
        padding: 10px 13px;
        border: 1px solid var(--upload-border);
        border-radius: 7px;
        outline: none;
        background-color: var(--upload-input-bg);
        color: var(--upload-text);
        font-size: 13px;
        transition: .2s;
    }

    .upload-page .upload-control:focus {
        border-color: var(--upload-primary);
        box-shadow: 0 0 0 3px rgba(46, 135, 48, .10);
    }

    .upload-page .upload-control option {
        background: var(--upload-card);
        color: var(--upload-text);
    }

    .upload-error {
        display: block;
        color: #dc5454;
        font-size: 11px;
        margin-top: 7px;
    }

    /* =====================================
       DROPZONE
    ===================================== */

    .upload-dropzone {
        display: block;
        position: relative;
        width: 100%;
        padding: 32px 20px;
        text-align: center;
        cursor: pointer;
        border: 2px dashed var(--upload-drop-border);
        border-radius: 10px;
        background: var(--upload-drop-bg);
        transition: .2s ease;
    }

    .upload-dropzone:hover,
    .upload-dropzone.has-file {
        border-color: var(--upload-primary);
        background: rgba(46, 135, 48, .07);
    }

    .upload-icon {
        width: 58px;
        height: 58px;
        margin: 0 auto 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(46, 135, 48, .13);
        color: var(--upload-primary);
        border-radius: 50%;
        font-size: 27px;
    }

    .upload-dropzone h6 {
        font-size: 14px;
        font-weight: 700;
        color: var(--upload-text);
        margin-bottom: 7px;
    }

    .upload-dropzone p {
        font-size: 12px;
        color: var(--upload-muted);
        margin: 0;
    }

    .upload-format {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        margin-top: 14px;
        border-radius: 5px;
        background: var(--upload-card);
        border: 1px solid var(--upload-border);
        color: var(--upload-muted);
        font-size: 11px;
    }

    .upload-file-name {
        color: var(--upload-primary);
        font-size: 12px;
        font-weight: 600;
        margin-top: 14px;
        word-break: break-all;
    }

    /* =====================================
       BUTTONS
    ===================================== */

    .upload-form-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 20px;
        border-top: 1px solid var(--upload-border);
    }

    .upload-btn-submit,
    .upload-btn-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 19px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .upload-btn-submit {
        background: var(--upload-primary);
        color: #fff;
        border: 1px solid var(--upload-primary);
    }

    .upload-btn-submit:hover {
        background: var(--upload-primary-hover);
        border-color: var(--upload-primary-hover);
        color: #fff;
    }

    .upload-btn-cancel {
        background: var(--upload-card);
        color: var(--upload-text);
        border: 1px solid var(--upload-border);
    }

    .upload-btn-cancel:hover {
        background: var(--upload-bg);
        color: var(--upload-text);
    }

    /* =====================================
       INFORMATION
    ===================================== */

    .upload-info {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-top: 16px;
        padding: 16px;
        border: 1px solid var(--upload-border);
        border-radius: 9px;
        background: var(--upload-card);
    }

    .upload-info-icon {
        color: var(--upload-primary);
        font-size: 19px;
        margin-top: 1px;
    }

    .upload-info strong {
        display: block;
        font-size: 12px;
        color: var(--upload-text);
        margin-bottom: 5px;
    }

    .upload-info p {
        font-size: 11px;
        line-height: 1.7;
        color: var(--upload-muted);
        margin: 0;
    }

    /* =====================================
       ALERT
    ===================================== */

    .upload-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 15px;
        margin-bottom: 15px;
        border-radius: 8px;
        font-size: 12px;
    }

    .upload-alert-success {
        background: rgba(38, 155, 97, .12);
        color: #269b61;
        border: 1px solid rgba(38, 155, 97, .2);
    }

    .upload-alert-danger {
        background: rgba(220, 53, 69, .10);
        color: #dc5454;
        border: 1px solid rgba(220, 53, 69, .2);
    }

    /* =====================================
       RESPONSIVE
    ===================================== */

    @media(max-width: 768px) {
        .upload-page {
            padding: 14px;
        }

        .upload-header h4 {
            font-size: 19px;
        }

        .upload-card-header,
        .upload-card-body {
            padding: 19px;
        }

        .upload-form-footer {
            flex-direction: column-reverse;
        }

        .upload-btn-submit,
        .upload-btn-cancel {
            width: 100%;
        }
    }
</style>
