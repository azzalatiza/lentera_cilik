#!/usr/bin/env bash
set -e

# Sesuaikan port Apache dengan variabel PORT dari Render (default 10000)
PORT="${PORT:-10000}"
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/*.conf

# Pastikan folder writable tersedia dan dimiliki www-data
mkdir -p \
    storage/framework/sessions \
    storage/framework/views \
    storage/framework/cache \
    storage/logs \
    bootstrap/cache \
    public/uploads/balita \
    public/uploads/imunisasi \
    public/uploads/pemeriksaan \
    public/uploads/jadwal

chown -R www-data:www-data storage bootstrap/cache public/uploads
chmod -R 775 storage bootstrap/cache public/uploads

# Pastikan file .env kosong tersedia jika belum ada (nilai diambil dari Environment Render)
if [ ! -f .env ]; then
    touch .env
fi

# Jalankan migrasi & seed awal yang aman jika tabel users masih kosong
if php artisan migrate --force; then
    USER_COUNT=$(php -r "require 'vendor/autoload.php'; \$app = require 'bootstrap/app.php'; \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo App\Models\User::count();" 2>/dev/null || echo "skip")
    if [ "$USER_COUNT" = "0" ]; then
        php artisan db:seed --class=JenisImunisasiSeeder --force || true
        php -r "
            require 'vendor/autoload.php';
            \$app = require 'bootstrap/app.php';
            \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
            \$pos = App\Models\Posyandu::firstOrCreate(
                ['nama_posyandu' => 'Posyandu Melati 01'],
                [
                    'alamat' => 'Jl. Kenanga No. 12',
                    'rt' => '001',
                    'rw' => '003',
                    'kelurahan_desa' => 'Sukasari',
                    'kecamatan' => 'Coblong',
                    'kota_kabupaten' => 'Kota Bandung',
                    'nama_penanggung_jawab' => 'Ibu Rahmawati, S.Tr.Keb',
                    'no_telepon' => '081234567891',
                ]
            );
            App\Models\User::firstOrCreate(
                ['email' => 'admin@lenteracilik.id'],
                [
                    'name' => 'Administrator Lentera Cilik',
                    'password' => Illuminate\Support\Facades\Hash::make('Admin123!'),
                    'role' => 'admin',
                    'no_hp' => '081234567890',
                    'is_active' => true,
                ]
            );
            App\Models\User::firstOrCreate(
                ['email' => 'rahmawati@lenteracilik.id'],
                [
                    'name' => 'Kader Rahmawati, S.Tr.Keb',
                    'password' => Illuminate\Support\Facades\Hash::make('Kader123!'),
                    'role' => 'kader',
                    'posyandu_id' => \$pos->id,
                    'no_hp' => '081234567891',
                    'is_active' => true,
                ]
            );
        " || true
    fi
else
    echo "Peringatan: php artisan migrate gagal, periksa koneksi database pada Environment Variables."
fi

# Cache konfigurasi, route, dan view untuk performa produksi
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

exec apache2-foreground
