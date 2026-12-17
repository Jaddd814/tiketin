<?php

namespace App\Controllers;

/**
 * Controller dasar TIKETIN: memuat helper + validasi dengan pesan Bahasa Indonesia.
 * Semua controller aplikasi meng-extend class ini.
 */
abstract class AppController extends BaseController
{
    protected $helpers = ['url', 'form', 'tiketin'];

    private const PESAN = [
        'required'         => '{field} wajib diisi.',
        'valid_email'      => '{field} harus berupa email yang valid.',
        'min_length'       => '{field} minimal {param} karakter.',
        'max_length'       => '{field} maksimal {param} karakter.',
        'is_unique'        => '{field} sudah terdaftar.',
        'matches'          => '{field} tidak sama dengan {param}.',
        'numeric'          => '{field} harus berupa angka.',
        'is_natural'       => '{field} harus berupa angka bulat (0 atau lebih).',
        'is_natural_no_zero' => '{field} harus berupa angka bulat lebih dari 0.',
        'less_than_equal_to' => '{field} maksimal {param}.',
        'valid_date'       => '{field} tidak valid.',
        'in_list'          => '{field} tidak valid.',
        'is_not_unique'    => '{field} tidak ditemukan.',
        'is_image'         => '{field} harus berupa gambar yang valid.',
        'ext_in'           => '{field} harus berformat JPG, PNG, atau WEBP.',
        'uploaded'         => '{field} gagal diunggah.',
        'mime_in'          => '{field} harus berformat JPG, PNG, atau WEBP.',
        'max_size'         => 'Ukuran {field} maksimal 2 MB.',
    ];

    /**
     * Validasi input. $rules = ['field' => 'aturan|aturan'], $labels = ['field' => 'Nama Tampilan'].
     */
    protected function cek(array $rules, array $labels = []): bool
    {
        $aturan = [];
        $pesan  = [];

        foreach ($rules as $field => $rule) {
            $aturan[$field] = ['label' => $labels[$field] ?? ucfirst($field), 'rules' => $rule];
            foreach (explode('|', $rule) as $r) {
                $nama = explode('[', $r)[0];
                if (isset(self::PESAN[$nama])) {
                    $pesan[$field][$nama] = self::PESAN[$nama];
                }
            }
        }

        return $this->validate($aturan, $pesan);
    }

    protected function kembaliDenganError()
    {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }
}
