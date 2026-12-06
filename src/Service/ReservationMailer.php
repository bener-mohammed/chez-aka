<?php

namespace App\Service;

use App\Entity\Reservation;
use Psr\Log\LoggerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Mailer\Exception\UnexpectedResponseException;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;

final class ReservationMailer
{
    public function __construct(
        private MailerInterface $mailer,

        #[Autowire('%env(MAILER_FROM)%')]
        private string $fromEmail,

        #[Autowire(service: 'monolog.logger.mail_delivery')]
        private LoggerInterface $logger
    ) {
    }

    public function sendReceived(
        Reservation $reservation
    ): void {
        $email = (new TemplatedEmail())
            ->from(
                new Address(
                    $this->fromEmail,
                    'Chez Aka'
                )
            )
            ->to($reservation->getEmail())
            ->subject('Votre demande de réservation - Chez Aka')
            ->htmlTemplate(
                'emails/reservation_received.html.twig'
            )
            ->context([
                'reservation' => $reservation,
            ]);

        $this->send(
            $email,
            'reservation_received'
        );
    }

    public function sendConfirmed(
        Reservation $reservation
    ): void {
        $email = (new TemplatedEmail())
            ->from(
                new Address(
                    $this->fromEmail,
                    'Chez Aka'
                )
            )
            ->to($reservation->getEmail())
            ->subject('Réservation confirmée - Chez Aka')
            ->htmlTemplate(
                'emails/reservation_confirmed.html.twig'
            )
            ->context([
                'reservation' => $reservation,
            ]);

        $this->send(
            $email,
            'reservation_confirmed'
        );
    }

    public function sendRefused(
        Reservation $reservation
    ): void {
        $email = (new TemplatedEmail())
            ->from(
                new Address(
                    $this->fromEmail,
                    'Chez Aka'
                )
            )
            ->to($reservation->getEmail())
            ->subject('Réponse à votre demande de réservation - Chez Aka')
            ->htmlTemplate(
                'emails/reservation_refused.html.twig'
            )
            ->context([
                'reservation' => $reservation,
            ]);

        $this->send(
            $email,
            'reservation_refused'
        );
    }

    private function send(
        TemplatedEmail $email,
        string $notification
    ): void {
        $this->logger->info(
            'Email sending started.',
            [
                'notification' => $notification,
            ]
        );

        try {
            $this->mailer->send($email);

            $this->logger->info(
                'Mailer completed without exception.',
                [
                    'notification' => $notification,
                ]
            );
        } catch (\Throwable $exception) {
            $errors = [];
            $current = $exception;

            do {
                $error = [
                    'type' => $current::class,
                    'code' => $current->getCode(),
                ];

                if ($current instanceof UnexpectedResponseException) {
                    $message = $current->getMessage();

                    if (preg_match(
                        '/got code\s+"?([245]\d{2})/i',
                        $message,
                        $matches
                    )) {
                        $error['smtp_code'] = $matches[1];
                    }

                    if (preg_match(
                        '/Expected response code "([0-9\/]+)"/i',
                        $message,
                        $matches
                    )) {
                        $error['smtp_expected_code'] = $matches[1];
                    }

                    if (preg_match(
                        '/with message "(.*)"\.\s*$/s',
                        $message,
                        $matches
                    )) {
                        $response = $matches[1];

                        if (preg_match(
                            '/[45]\d{2}[ -]+([45]\.\d{1,3}\.\d{1,3})\b/',
                            $response,
                            $status
                        )) {
                            $error['smtp_enhanced_code'] = $status[1];
                        }

                        preg_match_all(
                            '/\b(spam|blocked|policy|quota|rate limit|too many|reputation|blacklisted|authentication|relay|recipient|sender|denied|rejected|invalid|mailbox|content|not allowed)\b/i',
                            $response,
                            $keywords
                        );

                        $error['smtp_indicators'] = array_values(
                            array_unique(
                                array_map(
                                    'strtolower',
                                    $keywords[0]
                                )
                            )
                        );
                    }
                }

                $errors[] = $error;
                $current = $current->getPrevious();
            } while ($current !== null);

            $this->logger->error(
                'Email sending failed.',
                [
                    'notification' => $notification,
                    'errors' => $errors,
                ]
            );

            throw $exception;
        }
    }
}
