<?php

namespace App\Providers;
use Illuminate\Auth\Notifications\ResetPassword;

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
public function boot()
{
    // Personalizar el correo de restablecimiento de contraseña
    ResetPassword::toMailUsing(function ($notifiable, $token) {
        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject('Restablecer Contraseña - ' . config('app.name'))
            ->line('Estás recibiendo este correo porque hiciste una solicitud de recuperación de contraseña para tu cuenta.')
            ->action('Restablecer Contraseña', url(route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false)))
            ->line('Este enlace de recuperación expirará en 60 minutos.')
            ->line('Si no realizaste esta solicitud, puedes ignorar este correo.');
    });
}
}
