<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $letter->title }} - {{ $letter->letter_number ?? $letter->reference }}</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #e9ecef;
            color: #000;
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
        }

        .print-actions {
            position: sticky;
            top: 0;
            z-index: 100;
            padding: 12px;
            background: rgba(233, 236, 239, 0.92);
            backdrop-filter: blur(4px);
            text-align: center;
            border-bottom: 1px solid #ced4da;
        }

        .print-actions button {
            border: 0;
            border-radius: 6px;
            padding: 10px 22px;
            background: #2b3a4a;
            color: #fff;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        }

        .print-actions button:hover {
            background: #1d2833;
        }

        /* Ukuran Kertas A4 */
        .paper {
            width: 210mm;
            min-height: 297mm;
            margin: 20px auto 32px;
            padding: 16mm 22mm 18mm 25mm;
            /* Margin resmi: Atas 1.6cm, Kanan 2.2cm, Bawah 1.8cm, Kiri 2.5cm */
            background: #fff;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.16);
            position: relative;
            display: flex;
            flex-direction: column;
        }

        /* Kop Surat Dinas */
        .letter-header {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 8px;
            border-bottom: 3px solid #000;
            position: relative;
        }

        /* Garis tipis ganda di bawah garis tebal kop surat */
        .letter-header::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: -6px;
            border-bottom: 1px solid #000;
        }

        .letter-logo {
            width: 78px;
            height: 78px;
            object-fit: contain;
            flex: 0 0 78px;
        }

        .letter-logo-placeholder {
            width: 78px;
            height: 78px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 78px;
            border: 1.5px solid #333;
            border-radius: 50%;
            font-size: 10pt;
            font-weight: bold;
            text-align: center;
        }

        .letter-header-text {
            flex: 1;
            text-align: center;
            line-height: 1.25;
        }

        .letter-header-text .government {
            font-size: 13pt;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .letter-header-text .district {
            font-size: 12.5pt;
            font-weight: 700;
            letter-spacing: 0.4px;
        }

        .letter-header-text h1 {
            margin: 2px 0 3px;
            font-size: 16.5pt;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }

        .letter-header-text .address {
            font-size: 10pt;
            font-style: italic;
            line-height: 1.35;
        }

        /* Judul & Nomor Surat */
        .letter-title {
            margin: 26px 0 18px;
            text-align: center;
        }

        .letter-title h2 {
            display: inline-block;
            margin: 0;
            padding-bottom: 1px;
            border-bottom: 1.5px solid #000;
            font-size: 13.5pt;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .letter-number {
            margin-top: 4px;
            font-size: 11.5pt;
        }

        /* Isi Surat */
        .letter-body {
            font-size: 12pt;
            line-height: 1.55;
            text-align: justify;
        }

        .letter-body p {
            margin: 0 0 10px;
        }

        .letter-body p.indent {
            text-indent: 32px;
        }

        /* Tabel Biodata Penduduk */
        .identity-table {
            width: 100%;
            margin: 10px 0 14px 28px;
            border-collapse: collapse;
        }

        .identity-table td {
            padding: 2.5px 4px;
            vertical-align: top;
            line-height: 1.45;
        }

        .identity-table td:first-child {
            width: 175px;
        }

        .identity-table td:nth-child(2) {
            width: 14px;
            text-align: center;
        }

        .identity-table td:last-child {
            padding-right: 28px;
        }

        /* Blok Tanda Tangan Pejabat */
        .signature-wrapper {
            display: flex;
            justify-content: flex-end;
            margin-top: 28px;
        }

        .signature {
            width: 52%;
            text-align: center;
            font-size: 12pt;
            line-height: 1.45;
        }

        .signature-name {
            margin-top: 64px;
            font-weight: 700;
            text-decoration: underline;
        }

        .signature-nipd {
            font-size: 11pt;
            margin-top: 2px;
        }

        /* Footer Referensi Arsip */
        .letter-footer {
            margin-top: auto;
            padding-top: 8px;
            border-top: 1px dashed #999;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8.5pt;
            color: #555;
            display: flex;
            justify-content: space-between;
        }

        @media print {
            @page {
                size: A4;
                margin: 0;
            }

            body {
                background: #fff;
            }

            .print-actions {
                display: none !important;
            }

            .paper {
                width: 210mm;
                min-height: 297mm;
                margin: 0;
                padding: 16mm 22mm 18mm 25mm;
                box-shadow: none;
            }
        }
    </style>
</head>

<body>
    @php
        $village = $letter->village_snapshot ?? [];
        $resident = $letter->resident_snapshot ?? [];
        $official = $letter->official_snapshot ?? [];
        $payload = $letter->payload ?? [];

        $activeSetting = $setting ?? null;
        if (!$activeSetting && \Illuminate\Support\Facades\Schema::hasTable('settings')) {
            $activeSetting = \App\Models\Setting::first();
        }

        $header = array_merge($village, $activeSetting ? $activeSetting->toArray() : []);
        $logo = $activeSetting?->village_logo;

        $cleanVillageName = trim(preg_replace('/^desa\s+/i', '', $header['village_name'] ?? ''));
        $cleanSubdistrictName = trim(preg_replace('/^kecamatan\s+/i', '', $header['subdistrict_name'] ?? ''));
        $cleanRegencyName = trim(preg_replace('/^(kabupaten|kab\.?)\s+/i', '', $header['regency_name'] ?? ''));
        $letterDate = ($letter->created_at ?? now())->locale('id')->isoFormat('D MMMM Y');

        $templateSlug = strtolower($letter->letterTemplate?->slug ?? '');
        $letterTitleLower = strtolower($letter->title ?? '');
        $isSuratPengantar = str_contains($templateSlug, 'pengantar') || str_contains($letterTitleLower, 'pengantar');

        // Menggabungkan kontak desa dalam baris ringkas
        $contacts = array_filter([
            !empty($header['village_phone']) ? 'Telp. ' . $header['village_phone'] : null,
            !empty($header['village_email']) ? 'Email: ' . $header['village_email'] : null,
            !empty($header['village_website']) ? 'Website: ' . $header['village_website'] : null,
        ]);
    @endphp

    <div class="print-actions">
        <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <main class="paper">
        {{-- KOP SURAT --}}
        <header class="letter-header">
            @if (!empty($logo))
                <img class="letter-logo" src="{{ asset('storage/' . $logo) }}" alt="Logo Desa">
            @else
                <div class="letter-logo-placeholder">LOGO<br>DESA</div>
            @endif

            <div class="letter-header-text">
                <div class="government">PEMERINTAH KABUPATEN {{ strtoupper($cleanRegencyName) }}</div>
                <div class="district">KECAMATAN {{ strtoupper($cleanSubdistrictName) }}</div>
                <h1>DESA {{ strtoupper($cleanVillageName) }}</h1>
                <div class="address">
                    {{ $header['village_address'] ?? '' }}
                    @if (!empty($contacts))
                        <br>{{ implode(' | ', $contacts) }}
                    @endif
                </div>
            </div>
        </header>

        {{-- JUDUL & NOMOR SURAT --}}
        <section class="letter-title">
            <h2>{{ $letter->title }}</h2>
            <div class="letter-number">Nomor : {{ $letter->letter_number ?? '____ / ____ / ____ / ' . date('Y') }}</div>
        </section>

        {{-- ISI SURAT --}}
        <section class="letter-body">
            <p class="indent">
                @if ($isSuratPengantar)
                    Yang bertanda tangan di bawah ini {{ $official['official_position'] ?? 'Kepala Desa' }}
                    {{ ucwords(strtolower($cleanVillageName)) }}, Kecamatan
                    {{ ucwords(strtolower($cleanSubdistrictName ?: '-')) }}, Kabupaten
                    {{ ucwords(strtolower($cleanRegencyName ?: '-')) }}, dengan ini menerangkan dan memberikan
                    pengantar kepada:
                @else
                    Yang bertanda tangan di bawah ini {{ $official['official_position'] ?? 'Kepala Desa' }}
                    {{ ucwords(strtolower($cleanVillageName)) }}, Kecamatan
                    {{ ucwords(strtolower($cleanSubdistrictName ?: '-')) }}, Kabupaten
                    {{ ucwords(strtolower($cleanRegencyName ?: '-')) }}, dengan ini menerangkan bahwa:
                @endif
            </p>

            <table class="identity-table">
                <tr>
                    <td>Nama Lengkap</td>
                    <td>:</td>
                    <td><strong>{{ strtoupper($resident['name'] ?? '-') }}</strong></td>
                </tr>
                <tr>
                    <td>NIK</td>
                    <td>:</td>
                    <td>{{ $resident['nik'] ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Tempat / Tanggal Lahir</td>
                    <td>:</td>
                    <td>
                        {{ $resident['birth_place'] ?? '-' }},
                        {{ !empty($resident['birth_date']) ? \Carbon\Carbon::parse($resident['birth_date'])->locale('id')->isoFormat('D MMMM Y') : '-' }}
                    </td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>:</td>
                    <td>{{ ($resident['gender'] ?? '') === 'L' ? 'Laki-laki' : (($resident['gender'] ?? '') === 'P' ? 'Perempuan' : '-') }}
                    </td>
                </tr>
                @if (!empty($resident['religion']))
                    <tr>
                        <td>Agama</td>
                        <td>:</td>
                        <td>{{ $resident['religion'] }}</td>
                    </tr>
                @endif
                @if (!empty($resident['marital_status']))
                    <tr>
                        <td>Status Perkawinan</td>
                        <td>:</td>
                        <td>{{ $resident['marital_status'] }}</td>
                    </tr>
                @endif
                <tr>
                    <td>Pekerjaan</td>
                    <td>:</td>
                    <td>{{ $resident['occupation'] ?? '-' }}</td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>:</td>
                    <td>
                        {{ $resident['address'] ?? '-' }}{{ !empty($resident['rt']) ? ', RT ' . $resident['rt'] : '' }}{{ !empty($resident['rw']) ? ' / RW ' . $resident['rw'] : '' }},
                        Desa {{ ucwords(strtolower($cleanVillageName)) }}
                    </td>
                </tr>
            </table>

            @if ($isSuratPengantar)
                <p class="indent">
                    Orang tersebut di atas adalah benar-benar warga penduduk yang berdomisili di Desa
                    {{ ucwords(strtolower($cleanVillageName)) }}, Kecamatan
                    {{ ucwords(strtolower($cleanSubdistrictName ?: '-')) }}, Kabupaten
                    {{ ucwords(strtolower($cleanRegencyName ?: '-')) }}. Surat pengantar ini diberikan kepada yang
                    bersangkutan untuk keperluan <strong>{{ $payload['keperluan'] ?? '-' }}</strong>.
                </p>

                @if (!empty($payload['keterangan']))
                    <p class="indent">Keterangan: {{ $payload['keterangan'] }}</p>
                @endif

                <p class="indent">
                    Demikian surat pengantar ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya,
                    serta kepada pihak yang berkepentingan mohon kiranya dapat memberikan bantuan dan pelayanan
                    seperlunya.
                </p>
            @else
                <p class="indent">
                    Orang tersebut di atas adalah benar-benar warga penduduk yang berdomisili di wilayah kami. Surat
                    keterangan ini diberikan kepada yang bersangkutan untuk keperluan
                    <strong>{{ $payload['keperluan'] ?? '-' }}</strong>.
                </p>

                @if (!empty($payload['keterangan']))
                    <p class="indent">Keterangan: {{ $payload['keterangan'] }}</p>
                @endif

                <p class="indent">
                    Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana
                    mestinya.
                </p>
            @endif
        </section>

        {{-- TANDA TANGAN --}}
        <section class="signature-wrapper">
            <div class="signature">
                <div>{{ ucwords(strtolower($cleanVillageName)) }}, {{ $letterDate }}</div>
                <div>{{ $official['official_position'] ?? 'Kepala Desa' }}</div>
                <div class="signature-name">{{ $official['official_name'] ?? '..........................' }}</div>
                @if (!empty($official['official_nipd']))
                    <div class="signature-nipd">NIPD. {{ $official['official_nipd'] }}</div>
                @endif
            </div>
        </section>

        {{-- FOOTER ARSIP --}}
        <footer class="letter-footer">
            <span>Kode Referensi Arsip: {{ $letter->reference }}</span>
            <span>Dicetak melalui Sistem Administrasi Desa</span>
        </footer>
    </main>
</body>

</html>
