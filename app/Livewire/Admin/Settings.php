<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use App\Models\AdminActivity;

class Settings extends Component
{
    public $activeTab = 'general';
    
    // General Settings
    public $site_name = 'PLN Magang System';
    public $site_description = 'Sistem Pendaftaran Magang PLN';
    public $admin_email = 'admin@pln.co.id';
    public $maintenance_mode = false;
    
    // System Settings
    public $max_upload_size = '10'; // MB
    public $session_timeout = '120'; // minutes
    public $backup_enabled = true;
    public $logging_enabled = true;
    
    // Notification Settings
    public $email_notifications = true;
    public $sms_notifications = false;
    public $push_notifications = true;
    
    // Security Settings
    public $two_factor_auth = false;
    public $password_expiry = '90'; // days
    public $max_login_attempts = '5';
    public $account_lockout_duration = '30'; // minutes

    public function mount()
    {
        $this->loadSettings();
    }

    public function render()
    {
        // Settings page has been removed. Prevent rendering this component.
        abort(404);
    }

    public function loadSettings()
    {
        // Load settings from database or config
        $this->site_name = config('app.name', 'PLN Magang System');
        $this->admin_email = config('mail.from.address', 'admin@pln.co.id');
        
        // Load other settings from cache or database
        $settings = Cache::get('admin_settings', []);
        
        foreach ($settings as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }
    }

    public function saveGeneralSettings()
    {
        $settings = [
            'site_name' => $this->site_name,
            'site_description' => $this->site_description,
            'admin_email' => $this->admin_email,
            'maintenance_mode' => $this->maintenance_mode,
        ];

        $this->saveSettings($settings);
        
        AdminActivity::log(
            'update_general_settings',
            Auth::id(),
            null,
            'Updated general settings'
        );

        session()->flash('success', 'General settings berhasil disimpan!');
    }

    public function saveSystemSettings()
    {
        $settings = [
            'max_upload_size' => $this->max_upload_size,
            'session_timeout' => $this->session_timeout,
            'backup_enabled' => $this->backup_enabled,
            'logging_enabled' => $this->logging_enabled,
        ];

        $this->saveSettings($settings);
        
        AdminActivity::log(
            'update_system_settings',
            Auth::id(),
            null,
            'Updated system settings'
        );

        session()->flash('success', 'System settings berhasil disimpan!');
    }

    public function saveNotificationSettings()
    {
        $settings = [
            'email_notifications' => $this->email_notifications,
            'sms_notifications' => $this->sms_notifications,
            'push_notifications' => $this->push_notifications,
        ];

        $this->saveSettings($settings);
        
        AdminActivity::log(
            'update_notification_settings',
            Auth::id(),
            null,
            'Updated notification settings'
        );

        session()->flash('success', 'Notification settings berhasil disimpan!');
    }

    public function saveSecuritySettings()
    {
        $settings = [
            'two_factor_auth' => $this->two_factor_auth,
            'password_expiry' => $this->password_expiry,
            'max_login_attempts' => $this->max_login_attempts,
            'account_lockout_duration' => $this->account_lockout_duration,
        ];

        $this->saveSettings($settings);
        
        AdminActivity::log(
            'update_security_settings',
            Auth::id(),
            null,
            'Updated security settings'
        );

        session()->flash('success', 'Security settings berhasil disimpan!');
    }

    private function saveSettings($settings)
    {
        $currentSettings = Cache::get('admin_settings', []);
        $newSettings = array_merge($currentSettings, $settings);
        
        Cache::put('admin_settings', $newSettings, now()->addDays(30));
    }

    public function clearCache()
    {
        Cache::flush();
        
        AdminActivity::log(
            'clear_cache',
            Auth::id(),
            null,
            'Cleared application cache'
        );

        session()->flash('success', 'Cache berhasil dibersihkan!');
    }

    public function runBackup()
    {
        // Backup logic will be implemented
        AdminActivity::log(
            'run_backup',
            Auth::id(),
            null,
            'Manual backup initiated'
        );

        session()->flash('info', 'Backup sedang dijalankan...');
    }

    public function optimizeDatabase()
    {
        // Database optimization logic
        AdminActivity::log(
            'optimize_database',
            Auth::id(),
            null,
            'Database optimization initiated'
        );

        session()->flash('info', 'Database optimization sedang dijalankan...');
    }

    private function getDiskUsage()
    {
        $totalSpace = disk_total_space('/');
        $freeSpace = disk_free_space('/');
        $usedSpace = $totalSpace - $freeSpace;
        
        return [
            'total' => $this->formatBytes($totalSpace),
            'used' => $this->formatBytes($usedSpace),
            'free' => $this->formatBytes($freeSpace),
            'percentage' => round(($usedSpace / $totalSpace) * 100, 2)
        ];
    }

    private function getMemoryUsage()
    {
        return [
            'current' => $this->formatBytes(memory_get_usage(true)),
            'peak' => $this->formatBytes(memory_get_peak_usage(true))
        ];
    }

    private function getCacheSize()
    {
        // Calculate cache size (simplified)
        return $this->formatBytes(1024 * 1024 * 50); // Example: 50MB
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
