<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class TestMail extends Mailable
{
    public function build()
    {
        return $this
            ->subject('Tes Email Laravel')
            ->html('
                <h2>Halo 👋</h2>
                <p>Kalau email ini sampai, berarti konfigurasi SMTP berhasil.</p>
            ');
    }
}