<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Sends one plain e-mail RIGHT NOW (no queue) to check the SMTP settings.
 *
 *   php artisan venatomar:test-mail            -> to the internal recipient
 *   php artisan venatomar:test-mail you@x.com
 */
class TestMail extends Command
{
    protected $signature = 'venatomar:test-mail
                            {to? : Recipient (default: VENATOMAR_LEAD_RECIPIENT)}
                            {--pdf : Attach a small test PDF (Step 4 deliverability test)}';

    protected $description = 'Send a progressive transactional test e-mail to check SMTP & inbox deliverability';

    public function handle(): int
    {
        $to = $this->argument('to') ?: config('venatomar.lead_recipient');
        $from = (string) config('mail.from.address');
        $fromName = (string) (config('mail.from.name') ?: 'Venatomar');
        $withPdf = (bool) $this->option('pdf');

        $this->line(sprintf(
            'SMTP %s:%s (%s) · user %s · from "%s" <%s> · single_sender=%s · to %s · pdf=%s',
            config('mail.mailers.smtp.host'),
            config('mail.mailers.smtp.port'),
            config('mail.mailers.smtp.scheme') ?: 'auto',
            config('mail.mailers.smtp.username'),
            $fromName,
            $from,
            config('mail.single_sender') ? 'true' : 'false',
            $to,
            $withPdf ? 'yes' : 'no',
        ));

        if (blank(config('mail.mailers.smtp.password'))) {
            $this->error('MAIL_PASSWORD is empty in .env.');

            return self::FAILURE;
        }

        $sentAt = now()->timezone('Europe/Madrid')->format('d/m/Y H:i:s');
        $subject = sprintf('%s - Verification de confirmation (%s)', $fromName, $sentAt);
        $plain = implode("\n\n", [
            "Bonjour,",
            "Ceci est un message de confirmation transactionnel envoyé par {$fromName} ({$from}) le {$sentAt}.",
            "Si vous recevez ce message dans votre boîte principale, l'authentification SMTP, SPF, DKIM et DMARC fonctionne correctement.",
            "Cordialement,\n{$fromName}",
        ]);
        $html = '<div style="font-family:Arial,Helvetica,sans-serif;font-size:14px;line-height:1.6;color:#1e293b;max-width:560px;margin:0 auto;padding:24px;">'
            .'<p style="margin:0 0 12px;">Bonjour,</p>'
            .'<p style="margin:0 0 12px;">Ceci est un message de confirmation transactionnel envoyé par <strong>'.e($fromName).'</strong> ('.e($from).') le '.e($sentAt).'.</p>'
            .'<p style="margin:0 0 16px;">Si vous recevez ce message dans votre boîte principale, l’authentification SMTP, SPF, DKIM et DMARC fonctionne correctement.</p>'
            .'<p style="margin:0;color:#475569;">Cordialement,<br><strong>'.e($fromName).'</strong></p>'
            .'</div>';

        try {
            Mail::html($html, function ($m) use ($to, $from, $fromName, $subject, $plain, $withPdf) {
                $m->from($from, $fromName)
                    ->replyTo($from, $fromName)
                    ->to($to)
                    ->subject($subject);
                $m->getSymfonyMessage()->text($plain);
                $m->getHeaders()->addTextHeader('X-Auto-Response-Suppress', 'OOF, AutoReply');

                if ($withPdf) {
                    $pdfStub = "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF\n";
                    $m->attachData($pdfStub, 'Venatomar-Test-Deliverability.pdf', ['mime' => 'application/pdf']);
                }
            });
        } catch (Throwable $e) {
            $this->error('Sending failed: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->info('Sent cleanly to '.$to.'. Check Inbox (and Spam) + Hostinger Email Delivery logs.');

        return self::SUCCESS;
    }
}
