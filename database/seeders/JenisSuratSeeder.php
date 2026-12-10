<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use Illuminate\Database\Seeder;

class JenisSuratSeeder extends Seeder
{
    public function run(): void
    {
        $jenisSurats = [
            [
                'kode' => 'SRT-RT',
                'nama' => 'Surat Pengantar RT',
                'level' => 'rt',
                'template' => "Yang bertanda tangan di bawah ini, Ketua RT {{rt}} RW {{rw}} {{kelurahan}}, dengan ini menerangkan bahwa:\n\nNama\t: {{nama}}\nNIK\t: {{nik}}\nTempat/Tgl Lahir\t: {{tempat_lahir}}, {{tanggal_lahir}}\nJenis Kelamin\t: {{jenis_kelamin}}\nAlamat\t: {{alamat}}\n\nAdalah benar warga yang berdomisili di wilayah kami. Surat pengantar ini dibuat untuk keperluan {{keperluan}}.",
                'field_tambahan' => null,
            ],
            [
                'kode' => 'SRT-RW',
                'nama' => 'Surat Keterangan RW',
                'level' => 'rw',
                'template' => "Yang bertanda tangan di bawah ini, Ketua RW {{rw}} {{kelurahan}}, dengan ini menerangkan bahwa:\n\nNama\t: {{nama}}\nNIK\t: {{nik}}\nTempat/Tgl Lahir\t: {{tempat_lahir}}, {{tanggal_lahir}}\nJenis Kelamin\t: {{jenis_kelamin}}\nPekerjaan\t: {{pekerjaan}}\nAlamat\t: {{alamat}}\n\nAdalah benar warga yang berdomisili di wilayah kami. Surat keterangan ini dibuat untuk keperluan {{keperluan}}.",
                'field_tambahan' => null,
            ],
            [
                'kode' => 'DOM',
                'nama' => 'Surat Keterangan Domisili',
                'level' => 'kelurahan',
                'template' => "Yang bertanda tangan di bawah ini, Lurah {{kelurahan}}, dengan ini menerangkan bahwa:\n\nNama\t: {{nama}}\nNIK\t: {{nik}}\nTempat/Tgl Lahir\t: {{tempat_lahir}}, {{tanggal_lahir}}\nJenis Kelamin\t: {{jenis_kelamin}}\nAgama\t: {{agama}}\nPekerjaan\t: {{pekerjaan}}\nStatus Perkawinan\t: {{status_perkawinan}}\nAlamat\t: {{alamat}}\n\nAdalah benar penduduk yang berdomisili di {{kelurahan}}. Surat keterangan domisili ini dibuat untuk keperluan {{keperluan}}.",
                'field_tambahan' => null,
            ],
            [
                'kode' => 'KTPKK',
                'nama' => 'Surat Pengantar KTP/KK',
                'level' => 'kelurahan',
                'template' => "Yang bertanda tangan di bawah ini, Lurah {{kelurahan}}, dengan ini menerangkan bahwa:\n\nNama\t: {{nama}}\nNIK\t: {{nik}}\nTempat/Tgl Lahir\t: {{tempat_lahir}}, {{tanggal_lahir}}\nJenis Kelamin\t: {{jenis_kelamin}}\nAlamat\t: {{alamat}}\n\nAdalah benar penduduk {{kelurahan}} dan yang bersangkutan bermaksud mengurus KTP/KK. Surat pengantar ini dibuat untuk keperluan {{keperluan}}.",
                'field_tambahan' => null,
            ],
            [
                'kode' => 'SKTM',
                'nama' => 'Surat Keterangan Tidak Mampu',
                'level' => 'kelurahan',
                'template' => "Yang bertanda tangan di bawah ini, Lurah {{kelurahan}}, dengan ini menerangkan bahwa:\n\nNama\t: {{nama}}\nNIK\t: {{nik}}\nTempat/Tgl Lahir\t: {{tempat_lahir}}, {{tanggal_lahir}}\nPekerjaan\t: {{pekerjaan}}\nAlamat\t: {{alamat}}\n\nAdalah benar penduduk yang termasuk dalam kategori keluarga kurang mampu. Surat keterangan ini dibuat untuk keperluan {{keperluan}}.",
                'field_tambahan' => null,
            ],
            [
                'kode' => 'USH',
                'nama' => 'Surat Keterangan Usaha',
                'level' => 'kelurahan',
                'template' => "Yang bertanda tangan di bawah ini, Lurah {{kelurahan}}, dengan ini menerangkan bahwa:\n\nNama\t: {{nama}}\nNIK\t: {{nik}}\nTempat/Tgl Lahir\t: {{tempat_lahir}}, {{tanggal_lahir}}\nAlamat\t: {{alamat}}\n\nAdalah benar penduduk yang memiliki usaha di wilayah {{kelurahan}}. Surat keterangan usaha ini dibuat untuk keperluan {{keperluan}}.",
                'field_tambahan' => [
                    ['key' => 'nama_usaha', 'label' => 'Nama Usaha', 'type' => 'text'],
                    ['key' => 'jenis_usaha', 'label' => 'Jenis Usaha', 'type' => 'text'],
                    ['key' => 'modal_usaha', 'label' => 'Modal Usaha', 'type' => 'number'],
                ],
            ],
            [
                'kode' => 'KEL',
                'nama' => 'Surat Keterangan Kelahiran',
                'level' => 'kelurahan',
                'template' => "Yang bertanda tangan di bawah ini, Lurah {{kelurahan}}, dengan ini menerangkan bahwa telah lahir seorang anak dengan data:\n\nNama\t: {{nama}}\nTempat/Tgl Lahir\t: {{tempat_lahir}}, {{tanggal_lahir}}\nJenis Kelamin\t: {{jenis_kelamin}}\n\nSurat keterangan kelahiran ini dibuat untuk keperluan {{keperluan}}.",
                'field_tambahan' => [
                    ['key' => 'nama_ayah', 'label' => 'Nama Ayah', 'type' => 'text'],
                    ['key' => 'nama_ibu', 'label' => 'Nama Ibu', 'type' => 'text'],
                ],
            ],
            [
                'kode' => 'MTI',
                'nama' => 'Surat Keterangan Kematian',
                'level' => 'kelurahan',
                'template' => "Yang bertanda tangan di bawah ini, Lurah {{kelurahan}}, dengan ini menerangkan bahwa telah meninggal dunia seorang warga dengan data:\n\nNama\t: {{nama}}\nNIK\t: {{nik}}\nTempat/Tgl Lahir\t: {{tempat_lahir}}, {{tanggal_lahir}}\nAlamat\t: {{alamat}}\n\nSurat keterangan kematian ini dibuat untuk keperluan {{keperluan}}.",
                'field_tambahan' => [
                    ['key' => 'tanggal_meninggal', 'label' => 'Tanggal Meninggal', 'type' => 'date'],
                    ['key' => 'tempat_meninggal', 'label' => 'Tempat Meninggal', 'type' => 'text'],
                    ['key' => 'penyebab', 'label' => 'Penyebab', 'type' => 'textarea'],
                ],
            ],
            [
                'kode' => 'PND',
                'nama' => 'Surat Keterangan Pindah',
                'level' => 'kelurahan',
                'template' => "Yang bertanda tangan di bawah ini, Lurah {{kelurahan}}, dengan ini menerangkan bahwa:\n\nNama\t: {{nama}}\nNIK\t: {{nik}}\nTempat/Tgl Lahir\t: {{tempat_lahir}}, {{tanggal_lahir}}\nAlamat Asal\t: {{alamat}}\n\nAdalah benar penduduk {{kelurahan}} yang akan pindah ke luar wilayah. Surat keterangan pindah ini dibuat untuk keperluan {{keperluan}}.",
                'field_tambahan' => [
                    ['key' => 'alamat_tujuan', 'label' => 'Alamat Tujuan', 'type' => 'textarea'],
                ],
            ],
            [
                'kode' => 'SKCK',
                'nama' => 'Surat Pengantar SKCK',
                'level' => 'kelurahan',
                'template' => "Yang bertanda tangan di bawah ini, Lurah {{kelurahan}}, dengan ini menerangkan bahwa:\n\nNama\t: {{nama}}\nNIK\t: {{nik}}\nTempat/Tgl Lahir\t: {{tempat_lahir}}, {{tanggal_lahir}}\nJenis Kelamin\t: {{jenis_kelamin}}\nAlamat\t: {{alamat}}\n\nAdalah benar penduduk {{kelurahan}} dan berkelakuan baik. Surat pengantar ini dibuat untuk keperluan pembuatan SKCK.",
                'field_tambahan' => null,
            ],
        ];

        foreach ($jenisSurats as $jenisSurat) {
            JenisSurat::query()->updateOrCreate(
                ['kode' => $jenisSurat['kode']],
                $jenisSurat + ['is_active' => true]
            );
        }
    }
}
