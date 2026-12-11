<?php

namespace App\Http\Requests;

use App\Enum\FungsiBangunan;
use App\Enum\JenisBangunan;
use App\Enum\KondisiBangunan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpanSurveiRequest extends FormRequest
{
    protected $redirectRoute = 'survey.create';

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'jenis_bangunan' => ['required', Rule::enum(JenisBangunan::class)],
            'tipe_bangunan' => ['required', 'string', 'max:255'],
            'fungsi_bangunan' => ['required', Rule::enum(FungsiBangunan::class)],
            'kondisi_bangunan' => ['required', Rule::enum(KondisiBangunan::class)],
            'tanggal_survei' => ['required', 'date_format:Y-m-d'],
            'lintang' => ['required', 'numeric', 'between:-90,90'],
            'bujur' => ['required', 'numeric', 'between:-180,180'],
            'tanda_tangan' => ['bail', 'required', 'file', 'max:512', 'mimes:png', 'dimensions:width=600,height=176'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'jenis_bangunan.required' => 'Pilih jenis bangunan.',
            'jenis_bangunan.enum' => 'Pilih jenis bangunan yang tersedia.',
            'tipe_bangunan.required' => 'Isi tipe bangunan.',
            'tipe_bangunan.string' => 'Tipe bangunan harus berupa teks.',
            'tipe_bangunan.max' => 'Tipe bangunan maksimal 255 karakter.',
            'fungsi_bangunan.required' => 'Pilih fungsi bangunan.',
            'fungsi_bangunan.enum' => 'Pilih fungsi bangunan yang tersedia.',
            'kondisi_bangunan.required' => 'Pilih kondisi bangunan.',
            'kondisi_bangunan.enum' => 'Pilih kondisi bangunan yang tersedia.',
            'tanggal_survei.required' => 'Isi tanggal survei.',
            'tanggal_survei.date_format' => 'Isi tanggal survei yang valid.',
            'lintang.required' => 'Isi lintang bangunan.',
            'lintang.numeric' => 'Lintang harus berupa angka.',
            'lintang.between' => 'Lintang harus berada di antara −90 dan 90.',
            'bujur.required' => 'Isi bujur bangunan.',
            'bujur.numeric' => 'Bujur harus berupa angka.',
            'bujur.between' => 'Bujur harus berada di antara −180 dan 180.',
            'tanda_tangan.required' => 'Lengkapi tanda tangan petugas.',
            'tanda_tangan.uploaded' => 'Tanda tangan gagal diunggah. Gambar ulang tanda tangan.',
            'tanda_tangan.file' => 'Tanda tangan gagal dibaca. Gambar ulang tanda tangan.',
            'tanda_tangan.max' => 'Ukuran tanda tangan maksimal 512 KB. Gambar ulang tanda tangan.',
            'tanda_tangan.mimes' => 'Format tanda tangan harus PNG. Gambar ulang tanda tangan.',
            'tanda_tangan.dimensions' => 'Ukuran gambar tanda tangan tidak valid. Gambar ulang tanda tangan.',
        ];
    }
}
