<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\User; // Pastikan model User diimpor

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambah kolom role dengan enum
            // Pastikan kolom ini belum ada jika Anda menjalankan migrasi ini setelah yang sebelumnya
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['user', 'admin', 'superadmin'])->default('user')->after('email');
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }
            if (!Schema::hasColumn('users', 'last_login')) {
                $table->timestamp('last_login')->nullable()->after('is_active');
            }
            if (!Schema::hasColumn('users', 'profile_photo')) {
                $table->text('profile_photo')->nullable()->after('last_login');
            }
        });

        // Definisi pemetaan dari role_id (integer) ke role (enum string)
        $roleMapping = [
            1 => 'admin',
            2 => 'user',
            3 => 'superadmin',
        ];

        // Iterasi melalui semua pengguna dan atur kolom 'role' berdasarkan 'role_id' yang sudah ada
        User::all()->each(function ($user) use ($roleMapping) {
            if (isset($roleMapping[$user->role_id])) {
                $user->role = $roleMapping[$user->role_id];
                $user->is_active = true; // Pastikan pengguna aktif
                $user->save();
                echo "User ID {$user->id} ({$user->name}) berhasil diupdate menjadi peran: {$user->role}.\n";
            } else {
                // Jika role_id tidak cocok dengan pemetaan, atur ke 'user' default
                $user->role = 'user';
                $user->is_active = true;
                $user->save();
                echo "User ID {$user->id} ({$user->name}) memiliki role_id yang tidak dikenal ({$user->role_id}), diatur ke peran default: user.\n";
            }
        });

        // Tampilkan ringkasan
        $userCount = User::where('role', 'user')->count();
        $adminCount = User::where('role', 'admin')->count();
        $superadminCount = User::where('role', 'superadmin')->count();
        
        echo "=== RINGKASAN PENETAPAN PERAN ===\n";
        echo "Total Pengguna (User): {$userCount}\n";
        echo "Total Admin: {$adminCount}\n";
        echo "Total Superadmin: {$superadminCount}\n";
    }

    /**
     * Balikkan migrasi.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Pastikan kolom ada sebelum mencoba menghapusnya
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
            if (Schema::hasColumn('users', 'is_active')) {
                $table->dropColumn('is_active');
            }
            if (Schema::hasColumn('users', 'last_login')) {
                $table->dropColumn('last_login');
            }
            if (Schema::hasColumn('users', 'profile_photo')) {
                $table->dropColumn('profile_photo');
            }
        });
    }
};
