<?php

namespace App\Http\Controllers;

use App\Enum\JenisKerusakan;
use App\Models\LaporanKerusakan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class PelaporanKerusakanController extends Controller
{
    public function create(): View
    {
        return view('frontend.pages.pelaporan-kerusakan');
    }

    public function store(Request $request): RedirectResponse
    {
        $ukuran = ['a1_cm', 'b1_cm', 'c1_cm', 'd1_cm', 'e1_cm', 'a2_cm', 'b2_cm', 'c2_cm', 'd2_cm', 'e2_cm', 'ld_cm', 'td_cm'];
        $aturanUkuran = ['numeric', 'decimal:0,2', 'between:0,99999999.99'];
        $detailSaluran = ['tipe_pasangan_saluran', 'panjang_kerusakan_meter', ...$ukuran];
        $saluran = JenisKerusakan::Saluran->value;
        $aturan = [
            'jenis_kerusakan' => ['required', Rule::enum(JenisKerusakan::class)],
            'nama_pelapor' => ['required', 'string', 'max:255'],
            'nomor_telepon' => ['required', 'string', 'max:32'],
            'lokasi' => ['nullable', 'string', 'max:255'],
            'nama_daerah_irigasi' => ['required', 'string', 'max:255'],
            'keterangan' => ['required', 'string'],
            'foto' => ['required', 'array', 'list', 'min:1', 'max:5'],
            'foto.*' => ['required', 'file', 'mimetypes:image/jpeg,image/tiff', 'max:10240'],
            'detail_saluran' => ['exclude_unless:jenis_kerusakan,' . $saluran, 'required', 'array:' . implode(',', $detailSaluran)],
            'detail_saluran.tipe_pasangan_saluran' => ['nullable', 'string', 'max:255'],
            'detail_saluran.panjang_kerusakan_meter' => ['required_if:jenis_kerusakan,' . $saluran, ...$aturanUkuran],
        ];

        foreach ($ukuran as $kolom) {
            $aturan['detail_saluran.' . $kolom] = ['nullable', ...$aturanUkuran];
        }

        $pesanBatasUnggahan = [];

        foreach (Arr::wrap($request->file('foto')) as $indeks => $berkas) {
            if ($berkas instanceof UploadedFile && $berkas->getError() === UPLOAD_ERR_INI_SIZE) {
                $batasUnggahan = ini_get('upload_max_filesize');
                $pesanBatasUnggahan['foto.' . $indeks . '.uploaded'] = "Ukuran foto melebihi batas unggah server ({$batasUnggahan} per foto).";
            }
        }

        $data = $request->validate($aturan, [
            ...$pesanBatasUnggahan,
            'foto.required' => 'Pilih minimal satu foto kerusakan.',
            'foto.max' => 'Unggah maksimal 5 foto.',
            'foto.*.max' => 'Ukuran setiap foto maksimal 10 MB.',
            'foto.*.mimetypes' => 'Unggah ulang foto dalam format JPEG atau TIFF.',
            'foto.*.uploaded' => 'Unggahan foto gagal diterima server. Coba unggah ulang foto.',
        ]);

        abort_unless(function_exists('exif_read_data'), 503, 'Pemeriksaan lokasi foto sedang tidak tersedia.');

        $koordinat = [];
        $pesan = [];

        foreach ($data['foto'] as $indeks => $berkas) {
            $exif = @exif_read_data($berkas->getPathname(), 'GPS', true);
            $gps = $exif['GPS'] ?? [];
            $lintang = $this->derajatGps($gps['GPSLatitude'] ?? null, $gps['GPSLatitudeRef'] ?? null, 'N', 'S', 90);
            $bujur = $this->derajatGps($gps['GPSLongitude'] ?? null, $gps['GPSLongitudeRef'] ?? null, 'E', 'W', 180);
            $nomor = $indeks + 1;

            // if ($lintang === null || $bujur === null) {
            //     $gpsLengkap = isset($gps['GPSLatitude'], $gps['GPSLatitudeRef'], $gps['GPSLongitude'], $gps['GPSLongitudeRef']);
            //     $pesan['foto.'.$indeks] = $gpsLengkap
            //         ? "Koordinat GPS foto {$nomor} tidak valid. Ambil ulang foto dengan tag lokasi kamera aktif."
            //         : "GPS foto {$nomor} tidak terbaca dari berkas yang diunggah. Pemilih foto di HP bisa menghilangkan tag lokasi. Coba Ambil Foto dengan tag lokasi kamera aktif atau unggah berkas asli dari komputer.";

            //     continue;
            // }

            $lebar = (int) ($exif['COMPUTED']['Width'] ?? 0);
            $tinggi = (int) ($exif['COMPUTED']['Height'] ?? 0);
            $orientasi = (int) ($exif['IFD0']['Orientation'] ?? 1);

            if (in_array($orientasi, [5, 6, 7, 8], true)) {
                [$lebar, $tinggi] = [$tinggi, $lebar];
            }

            // if ($tinggi <= 0 || $lebar <= $tinggi) {
            //     $pesan['foto.' . $indeks] = "Foto {$nomor} harus dalam posisi lanskap. Ambil ulang dengan kamera dalam posisi mendatar.";

            //     continue;
            // }

            $koordinat[$indeks] = ['lintang' => $lintang, 'bujur' => $bujur];
        }

        if ($pesan !== []) {
            throw ValidationException::withMessages($pesan);
        }

        // $disk = Storage::disk('local');
        // $foto = [];

        // try {
        //     foreach ($data['foto'] as $indeks => $berkas) {
        //         $jalur = $disk->putFile('foto-laporan-kerusakan', $berkas);

        //         if ($jalur === false) {
        //             throw new RuntimeException('Foto laporan gagal disimpan.');
        //         }

        //         $foto[] = ['jalur_berkas' => $jalur, ...$koordinat[$indeks]];
        //     }

        //     $laporan = LaporanKerusakan::simpanLaporan(
        //         Arr::except($data, ['detail_saluran', 'foto']),
        //         $data['detail_saluran'] ?? null,
        //         $foto,
        //     );
        // } catch (Throwable $error) {
        //     $disk->delete(array_column($foto, 'jalur_berkas'));

        //     throw $error;
        // }

        $disk = Storage::disk('public');

        $foto = [];

        try {
            foreach ($data['foto'] as $indeks => $berkas) {
                $jalur = $disk->putFile(
                    'foto-laporan-kerusakan',
                    $berkas
                );

                if ($jalur === false) {
                    throw new RuntimeException('Foto laporan gagal disimpan.');
                }

                $foto[] = [
                    'jalur_berkas' => $jalur,
                    ...$koordinat[$indeks],
                ];
            }

            $laporan = LaporanKerusakan::simpanLaporan(
                Arr::except($data, ['detail_saluran', 'foto']),
                $data['detail_saluran'] ?? null,
                $foto,
            );
        } catch (Throwable $error) {
            $disk->delete(array_column($foto, 'jalur_berkas'));

            throw $error;
        }

        return to_route('home.pelaporan-kerusakan')->with([
            'nomor_pelaporan' => $laporan->nomor_pelaporan,
            'tanggal_pelaporan' => $laporan->dibuat_pada->timezone('Asia/Jayapura')->toDateString(),
        ]);
    }

    public function respons(Request $request): View
    {
        $masukan = $request->query('nomor_pelaporan');
        $nomorPelaporan = is_string($masukan) ? strtoupper(trim($masukan)) : '';
        $laporan = strlen($nomorPelaporan) <= 40 && preg_match('/\ALP-[0-9]{4}-[0-9]{4,}\z/', $nomorPelaporan)
            ? LaporanKerusakan::query()->where('nomor_pelaporan', $nomorPelaporan)->first([
                'status',
                'tindak_lanjut',
                'dibuat_pada',
                'jenis_kerusakan',
                'lokasi',
                'nama_daerah_irigasi',
                'keterangan',
            ])
            : null;

        return view('frontend.pages.respons-pelaporan', [
            'nomorPelaporan' => $nomorPelaporan,
            'laporan' => $laporan,
            'detailAktif' => $request->query('tab') === 'detail',
        ]);
    }

    private function derajatGps(mixed $pecahan, mixed $arah, string $positif, string $negatif, int $maksimum): ?float
    {
        if (! is_array($pecahan) || ! array_is_list($pecahan) || count($pecahan) !== 3 || ! in_array($arah, [$positif, $negatif], true)) {
            return null;
        }

        $bagian = [];

        foreach ($pecahan as $nilai) {
            if (! is_string($nilai) || ! preg_match('/\A([0-9]+)\/([1-9][0-9]*)\z/', $nilai, $angka)) {
                return null;
            }

            $bagian[] = (float) $angka[1] / (float) $angka[2];
        }

        [$derajat, $menit, $detik] = $bagian;
        $hasil = $derajat + $menit / 60 + $detik / 3600;

        if (! is_finite($hasil) || $hasil > $maksimum || $menit >= 60 || $detik >= 60) {
            return null;
        }

        return $arah === $negatif ? -$hasil : $hasil;
    }
}
