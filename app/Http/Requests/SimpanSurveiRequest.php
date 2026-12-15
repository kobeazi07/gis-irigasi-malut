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
            'client_uuid' => ['required', 'uuid'],
            'jenis_bangunan' => ['required', Rule::enum(JenisBangunan::class)],
            'tipe_bangunan' => ['required', 'string', 'max:255'],
            'fungsi_bangunan' => ['required', Rule::enum(FungsiBangunan::class)],
            'kondisi_bangunan' => ['required', Rule::enum(KondisiBangunan::class)],
            'tanggal_survei' => ['required', 'date_format:Y-m-d'],
            'lintang' => ['required', 'numeric', 'between:-90,90'],
            'bujur' => ['required', 'numeric', 'between:-180,180'],
            'foto' => ['bail', 'required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'client_uuid.required' => 'Identitas draft survei tidak ditemukan.',
            'client_uuid.uuid' => 'Identitas draft survei tidak valid.',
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
            'foto.required' => 'Pilih satu foto bangunan.',
            'foto.uploaded' => 'Foto gagal diunggah. Pilih kembali foto dan coba lagi.',
            'foto.file' => 'Unggah satu berkas foto.',
            'foto.max' => 'Ukuran foto maksimal 10 MB.',
            'foto.mimes' => 'Unggah foto dalam format JPEG, PNG, atau WebP.',
        ];
    }
}
