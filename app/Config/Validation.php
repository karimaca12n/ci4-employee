<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Validation\CreditCardRules;
use CodeIgniter\Validation\FileRules;
use CodeIgniter\Validation\FormatRules;
use CodeIgniter\Validation\Rules;

class Validation extends BaseConfig
{
    public $ruleSets = [
        Rules::class,
        FormatRules::class,
        FileRules::class,
        CreditCardRules::class,
        \App\Validation\CustomRules::class,
    ];

    public $templates = [
        'list'   => 'CodeIgniter\Validation\Views\list',
        'single' => 'CodeIgniter\Validation\Views\single',
    ];

    public $employee = [
        'nip' => [
            'rules' => 'required|min_length[5]|max_length[50]|is_unique[employees.nip]|nip_format',
            'errors' => [
                'required' => 'NIP harus diisi.',
                'min_length' => 'NIP minimal 5 karakter.',
                'is_unique' => 'NIP sudah digunakan.',
                'nip_format' => 'Format NIP harus: EMP-12345',
            ],
        ],
        'name' => [
            'rules' => 'required|min_length[3]|max_length[255]',
            'errors' => [
                'required' => 'Nama harus diisi.',
                'min_length' => 'Nama minimal 3 karakter.',
            ],
        ],
        'email' => [
            'rules' => 'required|valid_email|is_unique[employees.email]',
            'errors' => [
                'required' => 'Email harus diisi.',
                'valid_email' => 'Email tidak valid.',
                'is_unique' => 'Email sudah digunakan.',
            ],
        ],
        'salary' => [
            'rules' => 'required|numeric|salary_range',
            'errors' => [
                'required' => 'Gaji harus diisi.',
                'numeric' => 'Gaji harus angka.',
                'salary_range' => 'Gaji harus antara 1,000,000 - 100,000,000.',
            ],
        ],
        'photo' => [
            'rules' => 'uploaded[photo]|max_size[photo,1024]|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png]',
            'errors' => [
                'uploaded' => 'Foto harus diupload.',
                'max_size' => 'Ukuran foto maksimal 1MB.',
                'is_image' => 'File harus berupa gambar.',
                'mime_in' => 'Format foto harus JPG/JPEG/PNG.',
            ],
        ],
    ];
}