<?php

namespace App\Http\Controllers;

use App\Models\PendaftaranMagang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class FileController extends Controller
{
    /**
     * Serve file pendaftaran magang dengan authorization yang proper
     */
    public function servePendaftaranFile(Request $request, $type, $filename)
    {
        // Validasi type file yang diizinkan
        $allowedTypes = ['surat_pengantar_kp', 'kartu_identitas', 'cv'];
        if (!in_array($type, $allowedTypes)) {
            abort(404, 'File type not allowed');
        }

        // Konstruksi path file
        $filePath = "dokumen/{$type}/{$filename}";
        
        // Cek apakah file exists
        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'File not found');
        }

        // Get user yang sedang login
        $user = Auth::user();
        
        // Jika user tidak login, deny access
        if (!$user) {
            abort(403, 'Unauthorized access');
        }

        // Authorization logic
        if ($this->canAccessFile($user, $type, $filename)) {
            // Serve file
            $fullPath = Storage::disk('public')->path($filePath);
            $mimeType = mime_content_type($fullPath);
            $file = Storage::disk('public')->get($filePath);
            
            return response($file, 200, [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline; filename="' . $filename . '"',
                'Cache-Control' => 'no-cache, must-revalidate'
            ]);
        }
        
        abort(403, 'You do not have permission to access this file');
    }

    /**
     * Cek apakah user bisa mengakses file tertentu
     */
    private function canAccessFile($user, $type, $filename)
    {
        // Admin dan superadmin bisa akses semua file
        if (in_array($user->role, ['admin', 'superadmin'])) {
            return true;
        }

        // User regular hanya bisa akses file milik mereka sendiri
        if ($user->role === 'user') {
            // Cari pendaftaran berdasarkan user dan file yang diminta
            $pendaftaran = PendaftaranMagang::where('email', $user->email)
                ->where(function($query) use ($type, $filename) {
                    // Ekstrak filename dari path storage untuk matching
                    $query->where($type, 'like', '%' . $filename);
                })
                ->first();

            return $pendaftaran ? true : false;
        }

        return false;
    }

    /**
     * Download file dengan nama yang user-friendly
     */
    public function downloadPendaftaranFile(Request $request, $type, $filename)
    {
        // Gunakan logic yang sama untuk authorization
        $user = Auth::user();
        if (!$user || !$this->canAccessFile($user, $type, $filename)) {
            abort(403, 'Unauthorized access');
        }

        $filePath = "dokumen/{$type}/{$filename}";
        
        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'File not found');
        }

        // Buat nama file yang user-friendly
        $friendlyName = $this->getFriendlyFileName($type, $filename);
        $fullPath = Storage::disk('public')->path($filePath);
        
        return response()->download($fullPath, $friendlyName);
    }

    /**
     * Generate nama file yang user-friendly untuk download
     */
    private function getFriendlyFileName($type, $filename)
    {
        $extension = pathinfo($filename, PATHINFO_EXTENSION);
        
        switch ($type) {
            case 'surat_pengantar_kp':
                return "Surat_Pengantar_KP." . $extension;
            case 'kartu_identitas':
                return "Kartu_Identitas." . $extension;
            case 'cv':
                return "CV_Lamaran." . $extension;
            default:
                return $filename;
        }
    }
}