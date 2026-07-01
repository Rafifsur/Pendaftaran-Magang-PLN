<?php

namespace App\Livewire\User;

use Livewire\Component;

class About extends Component
{
    // Data statistik perusahaan yang bisa ditampilkan
    public $companyStats = [
        'yearEstablished' => '2008', // Tahun beroperasi
        'capacity' => '1.760 MW',   // Kapasitas pembangkitan
        'reliability' => '99.8%',   // Faktor keandalan
        'employees' => '500+',      // Jumlah karyawan
    ];

    // Fitur-fitur utama yang ditawarkan program magang atau perusahaan
    public $features = [
        [
            'icon' => 'fas fa-microchip', // Ikon teknologi
            'title' => 'Teknologi Terdepan',
            'description' => 'Akses langsung ke teknologi pembangkitan listrik modern dan ramah lingkungan.',
            'color' => 'blue'
        ],
        [
            'icon' => 'fas fa-hands-helping', // Ikon mentorship/kolaborasi
            'title' => 'Mentorship Profesional',
            'description' => 'Bimbingan intensif dari para ahli dan insinyur berpengalaman di industri energi.',
            'color' => 'yellow'
        ],
        [
            'icon' => 'fas fa-chart-line', // Ikon karir/pertumbuhan
            'title' => 'Pengembangan Karir',
            'description' => 'Kesempatan nyata untuk membangun fondasi karir yang kuat di sektor energi nasional.',
            'color' => 'green'
        ],
        [
            'icon' => 'fas fa-leaf', // Ikon lingkungan/keberlanjutan
            'title' => 'Kontribusi Lingkungan',
            'description' => 'Berperan aktif dalam inisiatif energi bersih dan keberlanjutan lingkungan.',
            'color' => 'purple'
        ]
    ];

    // Informasi kontak
    public $contactInfo = [
        [
            'type' => 'phone',
            'title' => 'Telepon',
            'value' => '(021) 88990609',
            'icon' => 'fas fa-phone',
            'color' => 'blue'
        ],
        [
            'type' => 'fax',
            'title' => 'Fax',
            'value' => '62-21-88990055',
            'icon' => 'fas fa-fax',
            'color' => 'yellow'
        ],
        [
            'type' => 'website',
            'title' => 'Website',
            'value' => 'www.plnnusantarapower.co.id',
            'icon' => 'fas fa-globe',
            'color' => 'green'
        ]
    ];

    // Gambar untuk carousel (menggunakan gambar dari web PLN NP yang relevan)
    public $carouselImages = [
        'https://www.plnnusantarapower.co.id/assets/images/about-us/who-we-are-1.jpg', // Contoh gambar dari "Who We Are"
        'https://www.plnnusantarapower.co.id/assets/images/about-us/overview-1.jpg', // Contoh gambar dari "Overview"
        'https://www.plnnusantarapower.co.id/assets/images/about-us/project-achievement-1.jpg', // Contoh gambar dari "Project & Achievement"
        'https://www.plnnusantarapower.co.id/assets/images/about-us/sustainability-1.jpg', // Contoh gambar dari "Sustainability"
    ];

    // Data budaya perusahaan AKHLAK
    public $akhlakValues = [
        [
            'title' => 'Amanah',
            'description' => 'Memegang teguh kepercayaan yang diberikan.',
            'points' => [
                'Memenuhi janji dan komitmen',
                'Bertanggung-jawab atas tugas, keputusan dan tindakan yang dilakukan',
                'Berpegang teguh kepada nilai moral dan etika'
            ],
            'color' => 'yellow'
        ],
        [
            'title' => 'Kompeten',
            'description' => 'Terus belajar dan mengembangkan kapabilitas.',
            'points' => [
                'Terus belajar dan mengembangkan kapabilitas',
                'Meningkatkan kompetensi diri untuk menjawab tantangan yang selalu berubah',
                'Membantu orang lain belajar',
                'Menyelesaikan tugas dengan kualitas terbaik'
            ],
            'color' => 'blue'
        ],
        [
            'title' => 'Harmonis',
            'description' => 'Saling peduli dan menghargai perbedaan.',
            'points' => [
                'Memenuhi janji dan komitmen',
                'Bertanggung-jawab atas tugas, keputusan dan tindakan yang dilakukan',
                'Berpegang teguh kepada nilai moral dan etika'
            ],
            'color' => 'green'
        ],
        [
            'title' => 'Loyal',
            'description' => 'Berdedikasi dan mengutamakan kepentingan bangsa dan negara.',
            'points' => [
                'Menjaga nama baik sesama karyawan, pimpinan, BUMN dan negara',
                'Rela berkorban untuk mencapai tujuan yang lebih besar',
                'Patuh kepada pimpinan sepanjang tidak bertentangan dengan hukum dan etika'
            ],
            'color' => 'yellow'
        ],
        [
            'title' => 'Adaptif',
            'description' => 'Terus berinovasi dan antusias dalam menggerakkan ataupun menghadapi perubahan.',
            'points' => [
                'Cepat menyesuaikan diri untuk menjadi lebih baik',
                'Terus-menerus melakukan perbaikan mengikuti perkembangan teknologi',
                'Bertindak positif'
            ],
            'color' => 'blue'
        ],
        [
            'title' => 'Kolaboratif',
            'description' => 'Membangun kerja sama yang sinergis.',
            'points' => [
                'Memenuhi janji dan komitmen',
                'Bertanggung-jawab atas tugas, keputusan dan tindakan yang dilakukan',
                'Berpegang teguh kepada nilai moral dan etika'
            ],
            'color' => 'green'
        ]
    ];

    /**
     * Render the component view.
     *
     * @return \Illuminate\View\View
     */
    public function render()
    {
        return view('livewire.user.about')->layout('layouts.app');
    }
}
