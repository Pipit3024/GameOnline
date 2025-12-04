<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Message;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    public const HOME = '/redirect';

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
        // Share jumlah pesan belum dibaca ke layout user
        View::composer('layouts.user', function ($view) {
            if (Auth::check() && Auth::user()->role === 'user') {

                // Ambil admin
                $admin = User::where('role', 'admin')->first();

                // Jika tidak ada admin → unreadChats = 0 dan hentikan
                if (!$admin) {
                    $view->with('unreadChats', 0);
                    return;
                }

                // Hitung pesan yang belum dibaca
                $unreadChats = Message::where('sender_id', $admin->id)
                    ->where('receiver_id', Auth::id())
                    ->where('is_read', false)
                    ->count();

                // Kirim ke view
                $view->with('unreadChats', $unreadChats);
            }
        });
    }
}
