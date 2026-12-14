<?php

namespace App\Http\Controllers;

use App\Enum\JenisKerusakan;
use App\Models\LaporanKerusakan;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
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
            'lintang' => ['required', 'numeric', 'between:-90,90'],
            'bujur' => ['required', 'numeric', 'between:-180,180'],
            'nama_daerah_irigasi' => ['required', 'string', 'max:255'],
            'keterangan' => ['required', 'string'],
            'foto' => ['required', 'array', 'list', 'min:1', 'max:5'],
            'foto.*' => [
                'bail', 'required', 'file', 'mimetypes:image/jpeg,image/tiff', 'max:10240',
                function (string $attribute, UploadedFile $berkas, Closure $fail): void {
                    [$lebar, $tinggi] = $berkas->dimensions() ?: [0, 0];

                    if ($tinggi <= 0 || $lebar <= $tinggi) {
                        $fail('Gunakan foto dalam posisi lanskap dengan lebar lebih besar daripada tinggi.');
                    }
                },
            ],
            'detail_saluran' => ['exclude_unless:jenis_kerusakan,'.$saluran, 'required', 'array:'.implode(',', $detailSaluran)],
            'detail_saluran.tipe_pasangan_saluran' => ['nullable', 'string', 'max:255'],
            'detail_saluran.panjang_kerusakan_meter' => ['required_if:jenis_kerusakan,'.$saluran, ...$aturanUkuran],
        ];

        foreach ($ukuran as $kolom) {
            $aturan['detail_saluran.'.$kolom] = ['nullable', ...$aturanUkuran];
        }

        $pesanBatasUnggahan = [];

        foreach (Arr::wrap($request->file('foto')) as $indeks => $berkas) {
            if ($berkas instanceof UploadedFile && $berkas->getError() === UPLOAD_ERR_INI_SIZE) {
                $batasUnggahan = ini_get('upload_max_filesize');
                $pesanBatasUnggahan['foto.'.$indeks.'.uploaded'] = "Ukuran foto melebihi batas unggah server ({$batasUnggahan} per foto).";
            }
        }

        $data = $request->validate($aturan, [
            ...$pesanBatasUnggahan,
            'lintang.required' => 'Isi lintang lokasi kerusakan.',
            'lintang.numeric' => 'Lintang harus berupa angka.',
            'lintang.between' => 'Lintang harus berada di antara −90 dan 90.',
            'bujur.required' => 'Isi bujur lokasi kerusakan.',
            'bujur.numeric' => 'Bujur harus berupa angka.',
            'bujur.between' => 'Bujur harus berada di antara −180 dan 180.',
            'foto.required' => 'Pilih minimal satu foto kerusakan.',
            'foto.max' => 'Unggah maksimal 5 foto.',
            'foto.*.max' => 'Ukuran setiap foto maksimal 10 MB.',
            'foto.*.mimetypes' => 'Unggah ulang foto dalam format JPEG atau TIFF.',
            'foto.*.uploaded' => 'Unggahan foto gagal diterima server. Coba unggah ulang foto.',
        ]);

        $data['lintang'] = round((float) $data['lintang'], 6);
        $data['bujur'] = round((float) $data['bujur'], 6);

        $disk = Storage::disk('public');

        $foto = [];

        try {
            foreach ($data['foto'] as $berkas) {
                $jalur = $disk->putFile('foto-laporan-kerusakan', $berkas);

                if ($jalur === false) {
                    throw new RuntimeException('Foto laporan gagal disimpan.');
                }

                $foto[] = ['jalur_berkas' => $jalur];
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
}
