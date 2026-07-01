<?php

use Illuminate\Support\Facades\Storage;

if (!function_exists('secure_file_url')) {
    /**
     * Generate secure URL untuk file pendaftaran
     */
    function secure_file_url($path, $type = null) {
        if (!$path) {
            return null;
        }

        // Extract filename dari path
        $filename = basename($path);
        
        // Auto-detect type jika tidak diberikan
        if (!$type) {
            if (str_contains($path, 'surat_pengantar_kp')) {
                $type = 'surat_pengantar_kp';
            } elseif (str_contains($path, 'kartu_identitas')) {
                $type = 'kartu_identitas';
            } elseif (str_contains($path, 'cv')) {
                $type = 'cv';
            } else {
                // Fallback ke Storage::url jika tidak bisa auto-detect
                return Storage::url($path);
            }
        }

        return route('files.serve', ['type' => $type, 'filename' => $filename]);
    }
}

if (!function_exists('secure_download_url')) {
    /**
     * Generate secure download URL untuk file pendaftaran
     */
    function secure_download_url($path, $type = null) {
        if (!$path) {
            return null;
        }

        // Extract filename dari path
        $filename = basename($path);
        
        // Auto-detect type jika tidak diberikan
        if (!$type) {
            if (str_contains($path, 'surat_pengantar_kp')) {
                $type = 'surat_pengantar_kp';
            } elseif (str_contains($path, 'kartu_identitas')) {
                $type = 'kartu_identitas';
            } elseif (str_contains($path, 'cv')) {
                $type = 'cv';
            } else {
                // Return null jika tidak bisa auto-detect
                return null;
            }
        }

        return route('files.download', ['type' => $type, 'filename' => $filename]);
    }
}