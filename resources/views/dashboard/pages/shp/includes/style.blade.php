    <style>
        .upload-page {
            padding: 25px;
        }

        .upload-wrapper {
            max-width: 750px;
            margin: 20px auto;
        }

        .upload-card {
            background: #fff;
            border: 1px solid #eaeaea;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04);
        }

        .upload-title {
            font-size: 21px;
            font-weight: 600;
            color: #333;
            margin-bottom: 7px;
        }

        .upload-subtitle {
            font-size: 13px;
            color: #888;
            margin-bottom: 28px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #444;
            margin-bottom: 9px;
        }

        .form-control {
            min-height: 45px;
            font-size: 13px;
            border-radius: 6px;
            border: 1px solid #ddd;
            padding: 10px 13px;
        }

        .form-control:focus {
            border-color: #2e8730;
            box-shadow: 0 0 0 3px rgba(46, 135, 48, 0.10);
        }

        .upload-dropzone {
            position: relative;
            border: 2px dashed #cfdccf;
            background: #f9fcf9;
            border-radius: 10px;
            padding: 35px 20px;
            text-align: center;
            cursor: pointer;
            transition: .2s ease;
        }

        .upload-dropzone:hover {
            border-color: #2e8730;
            background: #f2f9f2;
        }

        .upload-icon {
            width: 55px;
            height: 55px;
            background: #e7f3e7;
            color: #2e8730;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 25px;
        }

        .upload-dropzone h6 {
            font-size: 14px;
            font-weight: 600;
            color: #444;
            margin-bottom: 7px;
        }

        .upload-dropzone p {
            font-size: 12px;
            color: #999;
            margin-bottom: 0;
        }

        .file-name {
            margin-top: 12px;
            font-size: 12px;
            color: #2e8730;
            font-weight: 600;
            word-break: break-all;
        }

        .btn-submit {
            background: #2e8730;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 11px 25px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .btn-submit:hover {
            background: #246e26;
            color: #fff;
        }

        .btn-cancel {
            background: #f1f1f1;
            color: #555;
            border-radius: 6px;
            padding: 11px 22px;
            font-size: 13px;
            text-decoration: none;
        }

        .btn-cancel:hover {
            background: #e5e5e5;
            color: #333;
        }

        @media(max-width: 768px) {
            .upload-page {
                padding: 12px;
            }

            .upload-card {
                padding: 20px;
            }
        }
    </style>
