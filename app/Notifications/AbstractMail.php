<?php

namespace App\Notifications;

/**
 * Class AbstractMail
 * @package App\Notifications
 */
abstract class AbstractMail
{
    const EMAIL_ORIGEM = 'contato@lience.com.br';
    const EMAIL_DESTINO = 'aurelyo.web@gmail.com';

    /**
     * @param string $strEmail
     * @return string
     */
    public function filtrarDestinatarioAmbiente(string $strEmail)
    {
        if (env('APP_ENV') === 'production') {
            return $strEmail;
        }
        return self::EMAIL_DESTINO;
    }
}
