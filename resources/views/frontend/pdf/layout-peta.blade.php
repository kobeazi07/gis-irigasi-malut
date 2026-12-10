<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <style>
        @page {
            margin: 18px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #222;
        }

        .header {
            width: 100%;
            border-bottom: 2px solid #111;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }

        .header-table,
        .content-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-title {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
        }

        .header-subtitle {
            text-align: center;
            font-size: 10px;
        }

        .map-title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .map-image {
            width: 100%;
            height: auto;
        }

        .map-container {
            width: 78%;
            vertical-align: top;
        }

        .legend-container {
            width: 22%;
            padding-left: 12px;
            vertical-align: top;
        }

        .legend-box {
            border: 1px solid #999;
            padding: 8px;
        }

        .legend-title {
            font-weight: bold;
            font-size: 11px;
            margin-bottom: 8px;
        }

        .legend-item {
            margin-bottom: 8px;
        }

        .legend-color {
            display: inline-block;
            width: 13px;
            height: 8px;
            margin-right: 5px;
        }

        .footer {
            border-top: 1px solid #999;
            margin-top: 12px;
            padding-top: 7px;
            font-size: 8px;
        }
    </style>
</head>

<body>

    <!-- HEADER INSTANSI -->
    <div class="header">
        <table class="header-table">
            <tr>
                <td width="15%" align="center">
                    <img src="{{ public_path('assets/landing/logo-malut.webp') }}" width="55">
                </td>

                <td width="85%">
                    <div class="header-title">
                        PEMERINTAH PROVINSI MALUKU UTARA
                    </div>

                    <div class="header-subtitle">
                        SISTEM INFORMASI GEOGRAFIS IRIGASI
                    </div>

                    <div class="header-subtitle">
                        Pemetaan Daerah Irigasi Maluku Utara
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- JUDUL PETA -->
    <div class="map-title">
        {{ $title }}
    </div>

    <!-- PETA DAN LEGENDA -->
    <table class="content-table">
        <tr>
            <td class="map-container">
                <img src="{{ $mapImage }}" class="map-image">
            </td>

            <td class="legend-container">
                <div class="legend-box">
                    <div class="legend-title">LEGENDA</div>

                    @foreach ($layers as $layer)
                        <div class="legend-item">
                            <span class="legend-color"
                                style="background-color: {{ $layer['color'] ?? '#777777' }};"></span>

                            {{ $layer['name'] }}
                        </div>
                    @endforeach
                </div>
            </td>
        </tr>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        Sumber Data: WebGIS Irigasi Maluku Utara
        <br>
        Sistem Koordinat: WGS 84
        <br>
        Dicetak pada: {{ $printedAt }}
    </div>

</body>

</html>
