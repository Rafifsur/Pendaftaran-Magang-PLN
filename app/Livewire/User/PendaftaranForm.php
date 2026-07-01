<?php

namespace App\Livewire\User;

use App\Models\PendaftaranMagang;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Pendaftaran; // Menggunakan model Pendaftaran
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class PendaftaranForm extends Component
{
    use WithFileUploads;

    // Properti untuk data pendaftaran
    public $nama_lengkap = '';
    public $email = '';
    public $nomor_hp = ''; // Ditambahkan kembali
    public $institusi = '';
    public $jurusan = '';
    public $surat_pengantar_kp; // Untuk upload file
    public $kartu_identitas; // Untuk upload file
    public $cv; // Untuk upload file (opsional)
    public $tanggal_masuk = ''; // Ditambahkan kembali, nullable
    public $tanggal_keluar = ''; // Ditambahkan kembali, nullable

    public $pendaftaranId = null;
    public $sudahMendaftar = false;
    public $pendaftaranExisting = null;

    /**
     * Mount the component.
     * Menginisialisasi properti saat komponen dimuat.
     *
     * @param int|null $id ID pendaftaran jika sedang mengedit.
     */
    public function mount($id = null)
    {
        $user = Auth::user();
        
        // Cek apakah user sudah pernah mendaftar
        $existingPendaftaran = PendaftaranMagang::where('email', $user->email)->first();
        
        if ($existingPendaftaran) {
            $this->sudahMendaftar = true;
            $this->pendaftaranExisting = $existingPendaftaran;
            return; // Stop di sini jika sudah mendaftar
        }
        
        if ($id) {
            $this->pendaftaranId = $id;
            // Cari data pendaftaran berdasarkan ID
            $pendaftaran = PendaftaranMagang::findOrFail($id);
            
            // Verifikasi bahwa pendaftaran ini milik user yang login
            if ($pendaftaran->email !== $user->email) {
                abort(403, 'Unauthorized access');
            }
            
            // Isi properti dengan data yang ada
            $this->nama_lengkap = $pendaftaran->nama_lengkap;
            $this->email = $pendaftaran->email;
            $this->nomor_hp = $pendaftaran->nomor_hp;
            $this->institusi = $pendaftaran->institusi;
            $this->jurusan = $pendaftaran->jurusan;
            $this->tanggal_masuk = $pendaftaran->tanggal_masuk;
            $this->tanggal_keluar = $pendaftaran->tanggal_keluar;
        } else {
            // Isi properti dengan data user yang sedang login jika membuat pendaftaran baru
            $this->nama_lengkap = $user->name;
            $this->email = $user->email;
        }
    }

    /**
     * Save the registration data.
     * Menyimpan data pendaftaran ke database.
     */
    public function save()
    {
        $user = Auth::user();
        
        // Cek apakah user sudah pernah mendaftar
        $existingPendaftaran = PendaftaranMagang::where('email', $user->email)->first();
        if ($existingPendaftaran && !$this->pendaftaranId) {
            session()->flash('error', 'Anda sudah terdaftar dalam program magang!');
            return redirect()->route('hasil');
        }

        // Aturan validasi untuk setiap input
        $this->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'nomor_hp' => 'required|string|max:20',
            'institusi' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
            'surat_pengantar_kp' => 'required|file|mimes:pdf|max:2048',
            'kartu_identitas' => 'required|file|mimes:pdf,jpeg,jpg,png|max:2048',
            'cv' => 'nullable|file|mimes:pdf|max:2048',
            'tanggal_masuk' => 'nullable|date',
            'tanggal_keluar' => 'nullable|date|after_or_equal:tanggal_masuk',
        ]);

        // Siapkan data untuk disimpan
        $data = [
            'user_id' => Auth::id(),
            'nama_lengkap' => $this->nama_lengkap,
            'email' => $this->email,
            'nomor_hp' => $this->nomor_hp, // Tambahkan ke data
            'institusi' => $this->institusi,
            'jurusan' => $this->jurusan,
            'tanggal_masuk' => $this->tanggal_masuk, // Tambahkan ke data
            'tanggal_keluar' => $this->tanggal_keluar, // Tambahkan ke data
            // 'status_permohonan' dan 'tanggal_pengajuan' biasanya diatur oleh database atau backend secara otomatis
            // 'keterangan_admin' juga biasanya diisi oleh admin, bukan dari form pengguna
        ];

        // Unggah file dan simpan path-nya
        if ($this->surat_pengantar_kp) {
            $data['surat_pengantar_kp'] = $this->surat_pengantar_kp->store('dokumen/surat_pengantar_kp', 'public');
        }
        if ($this->kartu_identitas) {
            $data['kartu_identitas'] = $this->kartu_identitas->store('dokumen/kartu_identitas', 'public');
        }
        if ($this->cv) {
            $data['cv'] = $this->cv->store('dokumen/cv', 'public');
        }

        // Cek apakah sedang mengedit atau membuat baru
        if ($this->pendaftaranId) {
            // Perbarui data pendaftaran yang sudah ada
            PendaftaranMagang::findOrFail($this->pendaftaranId)->update($data);
            session()->flash('message', 'Pendaftaran berhasil diperbarui!');
        } else {
            // Buat pendaftaran baru
            PendaftaranMagang::create($data);
            session()->flash('message', 'Pendaftaran berhasil disimpan!');
        }

        // Redirect ke halaman dashboard setelah penyimpanan
        return redirect()->route('hasil');
    }

    /**
     * Method untuk redirect ke halaman cek hasil pendaftaran
     */
    public function cekPendaftaran()
    {
        return redirect()->route('hasil');
    }

    /**
     * Render the component.
     * Merender tampilan komponen Livewire.
     */
    public function render()
    {
        return view('livewire.user.pendaftaran-form');
    }
}
