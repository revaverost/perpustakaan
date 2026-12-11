<?php

namespace App\Providers;

use Illuminate\Mail\Events\MessageSent;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Event::listen(MessageSent::class, function (MessageSent $event) {
            // 1. Tambah total email terkirim secara permanen di cache file
            if (!Cache::has('siperpus_total_email')) {
                Cache::forever('siperpus_total_email', 0);
            }
            Cache::increment('siperpus_total_email');

            // 2. Hitung email terkirim khusus hari ini (otomatis reset besok)
            $keyHariIni = 'siperpus_email_' . now()->toDateString();
            if (!Cache::has($keyHariIni)) {
                Cache::put($keyHariIni, 0, now()->endOfDay());
            }
            Cache::increment($keyHariIni);

            // 3. Simpan maksimal 20 log ringkas terakhir
            $toAddresses = $event->message->getTo();
            $penerima = !empty($toAddresses) ? $toAddresses[0]->getAddress() : '-';
            $subjek = $event->message->getSubject() ?? 'Notifikasi SIPERPUS';

            $riwayat = Cache::get('siperpus_riwayat_email', []);
            array_unshift($riwayat, [
                'penerima' => $penerima,
                'subjek'   => $subjek,
                'petugas'  => Auth::check() ? Auth::user()->nama : 'Sistem',
                'waktu'    => now()->format('d/m/Y H:i'),
            ]);
            Cache::forever('siperpus_riwayat_email', array_slice($riwayat, 0, 20));
        });
    }
}