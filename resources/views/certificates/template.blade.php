<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sertifikat Relawan</title>
    <style>
        @page {
            margin: 0;
            size: A4 landscape;
        }

        body {
            font-family: 'Times New Roman', serif;
            margin: 0;
            padding: 0;
            background: white;
        }

        .certificate-container {
            position: relative;
            width: 29.7cm;
            height: 21cm;
            margin: 0 auto;
        }

        /* Watermark di belakang/slide 2 */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            opacity: 0.05;
            font-size: 120px;
            color: #000;
            font-weight: bold;
            z-index: -1; /* DI BELAKANG */
            white-space: nowrap;
        }

        .header {
            text-align: center;
            padding: 60px 60px 30px;
        }

        .title {
            color: #1a237e;
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #5c6bc0;
            font-size: 20px;
        }

        .content {
            text-align: center;
            padding: 30px 100px;
        }

        .name {
            font-size: 36px;
            font-weight: bold;
            color: #1a237e;
            margin: 30px 0;
            padding: 10px;
            border-bottom: 2px solid #ddd;
            display: inline-block;
        }

        .description {
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .signature-section {
            margin-top: 60px;
            display: flex;
            justify-content: space-between;
            padding: 0 100px;
        }

        .signature {
            text-align: center;
        }

        .signature-line {
            border-top: 1px solid #333;
            width: 150px;
            margin: 50px auto 10px;
        }

        .footer {
            position: absolute;
            bottom: 30px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="certificate-container">
        <div class="watermark">SERTIFIKAT RELAWAN</div>


        <div class="header">
            <h1 class="title">SERTIFIKAT PENGHARGAAN</h1>
            <p class="subtitle">Diberikan kepada Relawan yang telah berkontribusi</p>
        </div>

        <div class="content">
            <p class="description">
                Dengan ini menyatakan bahwa
            </p>

            <div class="name">{{ $user_name }}</div>

            <p class="description">
                telah melaksanakan kegiatan relawan dalam<br>
                <strong>"{{ $activity_title }}"</strong><br>
                yang diselenggarakan di <strong>{{ $activity_location }}</strong><br>
                pada tanggal <strong>{{ $attendance_date }}</strong>
            </p>

            <p class="description">
                Sertifikat ini diberikan sebagai bentuk apresiasi atas kontribusi,
                dedikasi, dan kerja keras yang telah diberikan selama kegiatan.
            </p>
        </div>

        <div class="signature-section">
            <div class="signature">
                <div class="signature-line"></div>
                <div>Ketua Panitia</div>
                <div>SVP - Social Volunteer Platform</div>
            </div>

            <div class="signature">
                <div class="signature-line"></div>
                <div>Direktur</div>
                <div>SVP - Social Volunteer Platform</div>
            </div>
        </div>

        <div class="footer">
            Sertifikat ini diterbitkan pada {{ $certificate_date }} | No: {{ $certificate_number }}
        </div>
    </div>
</body>
</html>
