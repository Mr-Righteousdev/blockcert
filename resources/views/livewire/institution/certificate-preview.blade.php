<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate - {{ $certificate->student_name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Georgia', serif;
            background: #f5f5f5;
            padding: 20px;
        }
        .certificate {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border: 10px solid #1e3a8a;
            position: relative;
        }
        .certificate::before {
            content: '';
            position: absolute;
            top: 5px;
            left: 5px;
            right: 5px;
            bottom: 5px;
            border: 2px solid #1e3a8a;
            pointer-events: none;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            font-size: 28px;
            color: #1e3a8a;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .header .institution-name {
            font-size: 20px;
            color: #374151;
            margin-top: 10px;
            font-weight: bold;
        }
        .title {
            text-align: center;
            font-size: 24px;
            color: #1e3a8a;
            margin: 30px 0;
            text-transform: uppercase;
        }
        .title span {
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 5px;
        }
        .content {
            text-align: center;
            margin: 30px 0;
        }
        .content .student-name {
            font-size: 28px;
            font-weight: bold;
            color: #111827;
            margin: 20px 0;
        }
        .content .programme {
            font-size: 18px;
            color: #374151;
            margin: 10px 0;
        }
        .details {
            display: flex;
            justify-content: space-between;
            margin: 30px 0;
            font-size: 14px;
        }
        .details div {
            text-align: center;
        }
        .details .label {
            color: #6b7280;
            font-size: 12px;
            text-transform: uppercase;
        }
        .details .value {
            font-weight: bold;
            color: #111827;
        }
        .footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }
        .qr-code {
            text-align: center;
        }
        .qr-code img {
            width: 100px;
            height: 100px;
        }
        .qr-code p {
            font-size: 10px;
            color: #6b7280;
        }
        .hash {
            text-align: right;
            font-size: 10px;
            color: #9ca3af;
            max-width: 200px;
            word-break: break-all;
        }
        .hash .label {
            display: block;
            font-size: 8px;
            text-transform: uppercase;
            color: #6b7280;
        }
        .issued-date {
            text-align: left;
            font-size: 12px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="header">
            <h1>Certificate of Completion</h1>
            <p class="institution-name">{{ $institution->name }}</p>
        </div>

        <div class="title">
            <span>This is to certify that</span>
        </div>

        <div class="content">
            <p class="student-name">{{ $certificate->student_name }}</p>
            <p class="programme">{{ $certificate->programme }}</p>
        </div>

        <div class="details">
            <div>
                <span class="label">Award</span>
                <p class="value">{{ $certificate->award }}</p>
            </div>
            <div>
                <span class="label">Grade</span>
                <p class="value">{{ $certificate->grade }}</p>
            </div>
            <div>
                <span class="label">Graduation Year</span>
                <p class="value">{{ $certificate->graduation_year }}</p>
            </div>
        </div>

        <div class="footer">
            <div class="issued-date">
                <p>Issued on: {{ $certificate->issued_at ? $certificate->issued_at->format('F d, Y') : $certificate->created_at->format('F d, Y') }}</p>
            </div>
            <div class="qr-code">
                <img src="{{ $qrCode }}" alt="QR Code" />
                <p>Scan to verify</p>
            </div>
            <div class="hash">
                <span class="label">Certificate Hash</span>
                {{ $certificate->certificate_hash }}
            </div>
        </div>
    </div>
</body>
</html>