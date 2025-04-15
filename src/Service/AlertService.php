<?php

namespace App\Service;

use App\Entity\Sensor;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class AlertService
{
    public function __construct(
        private MailerInterface $mailer,
        private string $adminEmail = 'admin@hydro-monitor.com'
    ) {
    }

    public function sendLeakAlert(Sensor $sensor): void
    {
        $email = (new Email())
            ->from('alerts@hydro-monitor.com')
            ->to($this->adminEmail)
            ->subject('🚨 Alerte de fuite détectée - ' . $sensor->getName())
            ->html($this->getAlertTemplate($sensor));

        $this->mailer->send($email);
    }

    private function getAlertTemplate(Sensor $sensor): string
    {
        return "
            <html>
            <body style='font-family: Arial, sans-serif;'>
                <h2 style='color: #dc2626;'>🚨 Alerte de fuite détectée</h2>
                <div style='background: #fef2f2; padding: 20px; border-radius: 8px; border-left: 4px solid #dc2626;'>
                    <p><strong>Capteur:</strong> {$sensor->getName()}</p>
                    <p><strong>Localisation:</strong> {$sensor->getLocation()}</p>
                    <p><strong>Valeur actuelle:</strong> <span style='color: #dc2626; font-weight: bold;'>{$sensor->getCurrentValue()}</span></p>
                    <p><strong>Seuil d'alerte:</strong> {$sensor->getThreshold()}</p>
                    <p><strong>Date:</strong> " . date('d/m/Y H:i:s') . "</p>
                </div>
                <p style='margin-top: 20px;'>Veuillez vérifier immédiatement le capteur.</p>
            </body>
            </html>
        ";
    }
}
