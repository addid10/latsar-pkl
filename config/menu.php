<?php

return [
    'menus' => [
        'data' => [
            [
                'head-title' => '',
                'can' => ['Admin'],
                'menu' => [
                    [
                        'can' => ['Admin'],
                        'text' => 'Dashboard',
                        'url' => '/dashboard',
                        'icon' => 'bx-home-circle',
                        'submenus' => FALSE
                    ],
                ]
            ],
            [
                'head-title' => 'Akademik',
                'can' => ['Admin'],
                'menu' => [
                    [
                        'can' => ['Admin'],
                        'text' => 'Jadwal Kerja',
                        'url' => '/jadwal-kerja',
                        'icon' => 'bx-timer',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Admin'],
                        'text' => 'Tahun Akademik',
                        'url' => '/tahun-akademik',
                        'icon' => 'bx-calendar',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Admin'],
                        'text' => 'Bidang Keahlian',
                        'url' => '/bidang-keahlian',
                        'icon' => 'bx-area',
                        'submenus' => FALSE
                    ],
                ]
            ],
            [
                'head-title' => 'Data User',
                'can' => ['Admin'],
                'menu' => [
                    [
                        'can' => ['Admin'],
                        'text' => 'Data Mahasiswa',
                        'url' => '/mahasiswa',
                        'icon' => 'bxs-user-detail',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Admin'],
                        'text' => 'Data Dosen',
                        'url' => '/dosen',
                        'icon' => 'bxs-user-detail',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Admin'],
                        'text' => 'User',
                        'url' => '/user',
                        'icon' => 'bxs-user-plus',
                        'submenus' => FALSE
                    ],
                ]
            ],
        ],
        'ta' => [
            [
                'head-title' => '',
                'menu' => [
                    [
                        'can' => ['Admin', 'Mahasiswa', 'Dosen'],
                        'text' => 'Dashboard',
                        'url' => '/dashboard',
                        'icon' => 'bx-home-circle',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Mahasiswa'],
                        'text' => 'Pengajuan Judul',
                        'url' => '/pengajuan-judul',
                        'icon' => 'bxs-file-plus',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Admin', 'Koordinator TA'],
                        'text' => 'Pra Proposal',
                        'url' => '/data/pra-proposal',
                        'icon' => 'bx-file',
                        'submenus' => FALSE
                    ],
                ]
            ],
            [
                'head-title' => 'Bimbingan',
                'can' => ['Dosen'],
                'menu' => [
                    [
                        'can' => ['Dosen'],
                        'text' => 'Persetujuan',
                        'url' => '/persetujuan-bimbingan',
                        'icon' => 'bxs-file-export',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Dosen'],
                        'text' => 'Bimbingan Tugas Akhir',
                        'url' => '/bimbingan',
                        'icon' => 'bx-file',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Dosen'],
                        'text' => 'Jadwal Seminar Sidang',
                        'url' => '/penjadwalan-seminar',
                        'icon' => 'bx-calendar',
                        'submenus' => FALSE
                    ],
                ]
            ],
            [
                'head-title' => 'Pengujian',
                'can' => ['Dosen'],
                'menu' => [
                    [
                        'can' => ['Dosen'],
                        'text' => 'Penilaian',
                        'url' => '/penilaian',
                        'icon' => 'bx-calendar',
                        'submenus' => FALSE
                    ],
                ]
            ],
            [
                'head-title' => 'Tugas Akhir',
                'can' => ['Mahasiswa'],
                'menu' => [
                    [
                        'can' => ['Mahasiswa'],
                        'text' => 'Tugas Akhir',
                        'url' => '/tugas-akhir',
                        'icon' => 'bx-file',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Mahasiswa'],
                        'text' => 'Seminar/Sidang',
                        'url' => '/seminar-sidang',
                        'icon' => 'bx-calendar-event',
                        'submenus' => FALSE
                    ],
                ]
            ],
            [
                'head-title' => 'Tugas Akhir',
                'can' => ['Admin', 'Koordinator TA'],
                'menu' => [
                    [
                        'can' => ['Admin', 'Koordinator TA'],
                        'text' => 'Tugas Akhir',
                        'url' => '/data/tugas-akhir',
                        'icon' => 'bxs-file',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Admin', 'Koordinator TA'],
                        'text' => 'Seminar',
                        'url' => '/data/jadwal-seminar',
                        'icon' => 'bx-calendar',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Admin', 'Koordinator TA'],
                        'text' => 'Atur Jadwal',
                        'url' => '/data/penjadwalan-seminar',
                        'icon' => 'bx-calendar-alt',
                        'submenus' => FALSE
                    ],
                ]
            ],
            [
                'head-title' => 'Rekapitulasi',
                'can' => ['Admin', 'Koordinator TA'],
                'menu' => [
                    [
                        'can' => ['Admin', 'Koordinator TA'],
                        'text' => 'SK',
                        'url' => '/rekapitulasi/sk',
                        'icon' => 'bxs-file',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Admin', 'Koordinator TA'],
                        'text' => 'Arsip Tugas Akhir',
                        'url' => '/rekapitulasi/tugas-akhir',
                        'icon' => 'bxs-file',
                        'submenus' => FALSE
                    ],
                ]
            ],
            [
                'head-title' => 'Pengaturan',
                'can' => ['Mahasiswa', 'Dosen', 'Admin', 'Koordinator TA'],
                'menu' => [
                    [
                        'can' => ['Mahasiswa', 'Dosen', 'Admin', 'Koordinator TA'],
                        'text' => 'Notifikasi',
                        'url' => '/notifikasi',
                        'icon' => 'bxs-bell',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Mahasiswa', 'Dosen', 'Admin', 'Koordinator TA'],
                        'text' => 'Profile',
                        'url' => '/profile',
                        'icon' => 'bxs-user',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Mahasiswa', 'Dosen', 'Admin', 'Koordinator TA'],
                        'text' => 'Ganti Password',
                        'url' => '/ganti-password',
                        'icon' => 'bxs-lock-alt',
                        'submenus' => FALSE
                    ],
                ]
            ],
        ],
        'nonton' => [
            [
                'head-title' => '',
                'menu' => [
                    [
                        'can' => ['Admin', 'Mahasiswa', 'Dosen', 'Koordinator TA'],
                        'text' => 'Dashboard',
                        'url' => '/',
                        'icon' => 'bx-home-circle',
                        'submenus' => FALSE
                    ],
                ]
            ],
            [
                'head-title' => 'Nonton Seminar TA',
                'can' => ['Admin', 'Mahasiswa', 'Dosen'],
                'menu' => [
                    [
                        'can' => ['Admin', 'Koordinator TA'],
                        'text' => 'Presensi Kehadiran',
                        'url' => '/ta/presensi-seminar',
                        'icon' => 'bx-user-check',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Mahasiswa'],
                        'text' => 'Jadwal Seminar',
                        'url' => '/ta/seminar',
                        'icon' => 'bx-calendar',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Mahasiswa'],
                        'text' => 'Sertifikat Seminar',
                        'url' => '/ta/sertifikat-seminar',
                        'icon' => 'bx-tv',
                        'submenus' => FALSE
                    ],
                ]
            ],
            [
                'head-title' => 'Nonton Seminar PKL',
                'can' => ['Admin', 'Mahasiswa', 'Dosen'],
                'menu' => [
                    [
                        'can' => ['Admin', 'Koordinator TA'],
                        'text' => 'Presensi Kehadiran',
                        'url' => '/pkl/presensi-seminar-pkl',
                        'icon' => 'bx-user-check',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Mahasiswa'],
                        'text' => 'Jadwal Seminar',
                        'url' => '/pkl/seminar-pkl',
                        'icon' => 'bx-calendar',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Mahasiswa'],
                        'text' => 'Sertifikat Seminar',
                        'url' => '/pkl/sertifikat-seminar-pkl',
                        'icon' => 'bx-tv',
                        'submenus' => FALSE
                    ],
                ]
            ],
        ],
        'pkl' => [
            [
                'head-title' => '',
                'menu' => [
                    [
                        'can' => ['Admin', 'Mahasiswa', 'Dosen'],
                        'text' => 'Dashboard',
                        'url' => '/dashboard',
                        'icon' => 'bx-home-circle',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Mahasiswa'],
                        'text' => 'Pendaftaran PKL',
                        'url' => '/pendaftaran-pkl',
                        'icon' => 'bxs-file-plus',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Koordinator PKL', 'Admin'],
                        'text' => 'Persetujuan PKL',
                        'url' => '/persetujuan-pkl',
                        'icon' => 'bxs-file-plus',
                        'submenus' => FALSE
                    ],
                ]
            ],
            [
                'head-title' => 'PKL',
                'can' => ['Mahasiswa'],
                'menu' => [
                    [
                        'can' => ['Mahasiswa'],
                        'text' => 'Pengerjaan PKL',
                        'url' => '/pengerjaan-pkl',
                        'icon' => 'bxs-file',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Mahasiswa'],
                        'text' => 'Seminar PKL',
                        'url' => '/seminar-pkl',
                        'icon' => 'bx-calendar-event',
                        'submenus' => FALSE
                    ],
                ]
            ],
            [
                'head-title' => 'Bimbingan',
                'can' => ['Dosen'],
                'menu' => [
                    [
                        'can' => ['Dosen'],
                        'text' => 'Bimbingan PKL',
                        'url' => '/bimbingan-pkl',
                        'icon' => 'bx-file',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Dosen'],
                        'text' => 'Seminar',
                        'url' => '/penjadwalan-seminar-pkl',
                        'icon' => 'bx-calendar',
                        'submenus' => FALSE
                    ],
                ]
            ],
            [
                'head-title' => 'Pengujian',
                'can' => ['Dosen'],
                'menu' => [
                    [
                        'can' => ['Dosen'],
                        'text' => 'Penilaian',
                        'url' => '/penilaian-pkl',
                        'icon' => 'bx-calendar',
                        'submenus' => FALSE
                    ],
                ]
            ],
            [
                'head-title' => 'Data PKL',
                'can' => ['Koordinator PKL', 'Admin'],
                'menu' => [
                    [
                        'can' => ['Koordinator PKL', 'Admin'],
                        'text' => 'PKL',
                        'url' => '/pkl',
                        'icon' => 'bxs-file',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Koordinator PKL', 'Admin'],
                        'text' => 'PKL MBKM',
                        'url' => '/pkl-mbkm',
                        'icon' => 'bxs-file',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Koordinator PKL', 'Admin'],
                        'text' => 'Seminar PKL',
                        'url' => '/jadwal-seminar-pkl',
                        'icon' => 'bxs-calendar',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Koordinator PKL', 'Admin'],
                        'text' => 'SK PKL',
                        'url' => '/sk-pkl',
                        'icon' => 'bxs-file-import',
                        'submenus' => FALSE
                    ],
                ]
            ],
            [
                'head-title' => 'Pengaturan',
                'can' => ['Mahasiswa', 'Dosen', 'Admin', 'Koordinator PKL'],
                'menu' => [
                    [
                        'can' => ['Mahasiswa', 'Dosen', 'Admin', 'Koordinator PKL'],
                        'text' => 'Notifikasi',
                        'url' => '/notifikasi',
                        'icon' => 'bxs-bell',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Mahasiswa', 'Dosen', 'Admin', 'Koordinator PKL'],
                        'text' => 'Profile',
                        'url' => '/profile',
                        'icon' => 'bxs-user',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Mahasiswa', 'Dosen', 'Admin', 'Koordinator PKL'],
                        'text' => 'Ganti Password',
                        'url' => '/ganti-password',
                        'icon' => 'bxs-lock-alt',
                        'submenus' => FALSE
                    ],
                ]
            ],
        ],
        'sertifikasi' => [
            [
                'head-title' => '',
                'menu' => [
                    [
                        'can' => ['Admin', 'Mahasiswa', 'Dosen'],
                        'text' => 'Dashboard',
                        'url' => '/dashboard',
                        'icon' => 'bx-home-circle',
                        'submenus' => FALSE
                    ],
                ]
            ],
            [
                'head-title' => 'Sertifikasi',
                'can' => ['Admin', 'Mahasiswa'],
                'menu' => [
                    [
                        'can' => ['Mahasiswa'],
                        'text' => 'Daftar Sertifikasi',
                        'url' => '/daftar-sertifikasi',
                        'icon' => 'bx-file-blank',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Mahasiswa'],
                        'text' => 'Sertifikasi Saya',
                        'url' => '/sertifikasi-saya',
                        'icon' => 'bxs-graduation',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Admin'],
                        'text' => 'Persetujuan',
                        'url' => '/persetujuan-sertifikasi',
                        'icon' => 'bx-list-check',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Admin'],
                        'text' => 'Jadwal Sertifikasi',
                        'url' => '/jadwal-sertifikasi',
                        'icon' => 'bx-calendar',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Admin'],
                        'text' => 'Sertifikasi',
                        'url' => '/sertifikasi',
                        'icon' => 'bxs-file-blank',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Admin'],
                        'text' => 'Jenis Sertifikasi',
                        'url' => '/jenis-sertifikasi',
                        'icon' => 'bx-file-blank',
                        'submenus' => FALSE
                    ],
                ]
            ],
            [
                'head-title' => 'Pengaturan',
                'can' => ['Mahasiswa', 'Dosen', 'Admin', 'Koordinator PKL'],
                'menu' => [
                    [
                        'can' => ['Mahasiswa', 'Dosen', 'Admin', 'Koordinator PKL'],
                        'text' => 'Notifikasi',
                        'url' => '/notifikasi',
                        'icon' => 'bxs-bell',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Mahasiswa', 'Dosen', 'Admin', 'Koordinator PKL'],
                        'text' => 'Profile',
                        'url' => '/profile',
                        'icon' => 'bxs-user',
                        'submenus' => FALSE
                    ],
                    [
                        'can' => ['Mahasiswa', 'Dosen', 'Admin', 'Koordinator PKL'],
                        'text' => 'Ganti Password',
                        'url' => '/ganti-password',
                        'icon' => 'bxs-lock-alt',
                        'submenus' => FALSE
                    ],
                ]
            ],
        ]
    ],
];
