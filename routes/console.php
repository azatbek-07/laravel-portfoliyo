<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:create {email} {--name=Admin} {--password=}', function (string $email) {
    $password = $this->option('password') ?: \Illuminate\Support\Str::password(16, symbols: false);

    $user = \App\Models\User::updateOrCreate(
        ['email' => $email],
        ['name' => $this->option('name'), 'password' => \Illuminate\Support\Facades\Hash::make($password)]
    );

    $this->info("Admin tayyor: {$user->email}");
    if (! $this->option('password')) {
        $this->line("Parol: {$password}");
    }
})->purpose('Create or reset the admin panel account');

Artisan::command('geoip:update {--force}', function () {
    $dir = storage_path('app/geoip');
    $target = "$dir/city.mmdb";
    @mkdir($dir, 0775, true);

    if (! $this->option('force') && is_file($target) && date('Y-m', filemtime($target)) === now()->format('Y-m')) {
        $this->info('Baza shu oy allaqachon yangilangan.');

        return 0;
    }

    // DB-IP Lite oy boshida chiqadi; hali chiqmagan bo'lsa o'tgan oyni olamiz
    foreach ([now(), now()->subMonthNoOverflow()] as $month) {
        $url = 'https://download.db-ip.com/free/dbip-city-lite-'.$month->format('Y-m').'.mmdb.gz';
        $gz = "$dir/download.mmdb.gz";
        $tmp = "$dir/city.mmdb.new";

        $res = \Illuminate\Support\Facades\Http::timeout(300)->withOptions(['sink' => $gz])->get($url);
        if (! $res->successful()) {
            @unlink($gz);
            $this->warn("Topilmadi: $url ({$res->status()})");
            continue;
        }

        $in = gzopen($gz, 'rb');
        $out = fopen($tmp, 'wb');
        while (! gzeof($in)) {
            fwrite($out, gzread($in, 1 << 20));
        }
        gzclose($in);
        fclose($out);
        @unlink($gz);

        try {
            $check = (new \MaxMind\Db\Reader($tmp))->get('8.8.8.8');
            if (empty($check['country']['iso_code'])) {
                throw new \RuntimeException('tekshiruv natijasi bo‘sh');
            }
        } catch (\Throwable $e) {
            @unlink($tmp);
            $this->error('Yuklangan fayl buzuq: '.$e->getMessage());

            return 1;
        }

        rename($tmp, $target); // atomik almashtirish
        $this->info('Yangilandi: '.$month->format('Y-m').' ('.round(filesize($target) / 1048576).' MB)');

        return 0;
    }

    $this->error('Baza yuklab bo‘lmadi.');

    return 1;
})->purpose('DB-IP Lite shaharlar bazasini yangilash (oyiga bir marta)');
