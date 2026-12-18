<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>Laporan Data Irigasi</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 20mm 15mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }

        h1 {
            font-size: 18px;
            text-align: center;
            margin-bottom: 5px;
        }

        h2 {
            font-size: 12px;
            margin-top: 22px;
            margin-bottom: 8px;
            color: #263b63;
        }

        .subtitle {
            text-align: center;
            font-size: 10px;
            margin-bottom: 18px;
        }

        .meta {
            margin-bottom: 15px;
            line-height: 1.7;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 7px;
        }

        th {
            background-color: #e9edf4;
            font-weight: bold;
            text-align: center;
        }

        .metrics td {
            text-align: center;
            width: 25%;
        }

        .metric-label {
            font-size: 9px;
            color: #666;
        }

        .metric-value {
            font-size: 15px;
            font-weight: bold;
            margin-top: 5px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .section {
            margin-top: 20px;
        }

        .footer {
            margin-top: 25px;
            font-size: 9px;
            text-align: right;
            color: #777;
        }

        .empty {
            text-align: center;
            padding: 15px;
        }
    </style>
</head>

<body>

    @php
        $details = collect($dashboard['details'] ?? []);
        $irrigationSummary = $dashboard['irrigation_summary'] ?? [];

        $formatArea = fn($value) => number_format((float) $value, 2, ',', '.');

        $formatLength = fn($value) => number_format((float) $value / 1000, 2, ',', '.');
    @endphp

    {{-- HEADER --}}
    <h1>LAPORAN DATA IRIGASI</h1>

    <div class="subtitle">
        Ringkasan Data Daerah Irigasi Provinsi Maluku Utara
    </div>

    <div class="meta">
        <strong>Kategori Data:</strong> Data {{ $jenisData }}<br>
        <strong>Tanggal Cetak:</strong>
        {{ $tanggalCetak->translatedFormat('d F Y H:i') }} WIB
    </div>

    {{-- RINGKASAN METRIK --}}
    <h2>1. Ringkasan Data Irigasi</h2>

    <table class="metrics">
        <tr>
            @foreach ($metrics as $metric)
                <td>
                    <div class="metric-label">
                        {{ $metric[0] }}
                    </div>

                    <div class="metric-value">
                        {{ $metric[1] }}
                    </div>

                    <div class="metric-label">
                        {{ $metric[2] }}
                    </div>
                </td>
            @endforeach
        </tr>
    </table>

    {{-- DATA BANGUNAN --}}
    <h2>2. Statistik Bangunan</h2>

    <table>
        <thead>
            <tr>
                <th>Jenis Bangunan</th>
                <th>Jumlah</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($asset['by_type'] ?? [] as $item)
                <tr>
                    <td>{{ $item['label'] }}</td>
                    <td class="text-center">
                        {{ number_format($item['count']) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" class="empty">
                        Belum ada data bangunan.
                    </td>
                </tr>
            @endforelse

            <tr>
                <th>Total Bangunan</th>
                <th>
                    {{ number_format($asset['total'] ?? 0) }}
                </th>
            </tr>
        </tbody>
    </table>

    {{-- KONDISI BANGUNAN --}}
    <h2>3. Rekap Kondisi Bangunan</h2>

    <table>
        <thead>
            <tr>
                <th>Kondisi</th>
                <th>Jumlah</th>
                <th>Persentase</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($buildingConditionSummary ?? [] as $condition)
                <tr>
                    <td>{{ $condition['label'] }}</td>

                    <td class="text-center">
                        {{ number_format($condition['count']) }}
                    </td>

                    <td class="text-center">
                        {{ number_format($condition['percentage'], 1, ',', '.') }}%
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="empty">
                        Belum ada data kondisi bangunan.
                    </td>
                </tr>
            @endforelse

            <tr>
                <th>Total Bangunan Terdata Kondisinya</th>
                <th>{{ number_format($totalRatedBuildings ?? 0) }}</th>
                <th>100%</th>
            </tr>
        </tbody>
    </table>

    {{-- DATA P3A --}}
    <h2>4. Ringkasan Data P3A</h2>

    <table>
        <thead>
            <tr>
                <th>Total P3A</th>
                <th>Luas Layanan Irigasi (Ha)</th>
                <th>Jumlah Desa</th>
                <th>Jumlah Kecamatan</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td class="text-center">
                    {{ number_format($p3aSummary['total'] ?? 0) }}
                </td>

                <td class="text-center">
                    {{ $formatArea($p3aSummary['total_luas'] ?? 0) }}
                </td>

                <td class="text-center">
                    {{ number_format($p3aSummary['total_desa'] ?? 0) }}
                </td>

                <td class="text-center">
                    {{ number_format($p3aSummary['total_kecamatan'] ?? 0) }}
                </td>
            </tr>
        </tbody>
    </table>

    {{-- DATA PER DAERAH IRIGASI --}}
    <h2>5. Ringkasan Data per Daerah Irigasi</h2>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Daerah Irigasi</th>
                <th>Luas Fungsional (Ha)</th>
                <th>Luas Potensial (Ha)</th>
                <th>Panjang Saluran (Km)</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($irrigationSummary as $di)
                @php
                    $diKey = preg_replace('/\s+/', ' ', trim(strtolower(str_replace(['-', '_'], ' ', $di['name']))));

                    $hasFunctionalData = $details->contains(function ($detail) use ($diKey) {
                        $detailKey = preg_replace(
                            '/\s+/',
                            ' ',
                            trim(strtolower(str_replace(['-', '_'], ' ', (string) $detail['irrigation_area']))),
                        );

                        return $detailKey === $diKey && $detail['category'] === 'fungsional';
                    });

                    $hasPotentialData = $details->contains(function ($detail) use ($diKey) {
                        $detailKey = preg_replace(
                            '/\s+/',
                            ' ',
                            trim(strtolower(str_replace(['-', '_'], ' ', (string) $detail['irrigation_area']))),
                        );

                        return $detailKey === $diKey && $detail['category'] === 'potensial';
                    });
                @endphp

                <tr>
                    <td class="text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td>{{ $di['name'] }}</td>

                    <td class="text-right">
                        {{ $hasFunctionalData ? $formatArea($di['functional_area']) . ' Ha' : '—' }}
                    </td>

                    <td class="text-right">
                        {{ $hasPotentialData ? $formatArea($di['potential_area']) . ' Ha' : '—' }}
                    </td>

                    <td class="text-right">
                        {{ $formatLength($di['canal_length']) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty">
                        Belum ada data daerah irigasi.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dihasilkan secara otomatis oleh Sistem WebGIS Irigasi.
    </div>

</body>

</html>
