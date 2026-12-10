<?php

namespace Tests\Feature;

use App\Mail\BankClientWelcomeMail;
use App\Mail\DeletionRequested;
use App\Mail\InsuranceCertificateMail;
use App\Mail\LeadConfirmation;
use App\Mail\LoanAcceptedMail;
use App\Mail\LoanContractMail;
use App\Models\Applicant;
use App\Models\BankClient;
use App\Models\DeletionRequest;
use App\Models\Lead;
use App\Services\LeadDocumentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MailDeliverabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_single_sender_mode_always_uses_primary_from_and_admin_reply_to(): void
    {
        config([
            'mail.single_sender' => true,
            'mail.from.address' => 'info@venatomar.com',
            'mail.from.name' => 'Venatomar',
            'mail.mailers.smtp_contact.password' => 'contact-secret',
            'mail.mailers.smtp_ayuda.password' => 'ayuda-secret',
        ]);

        foreach (['contact@venatomar.com' => 'contact', 'ayuda@venatomar.com' => 'ayuda'] as $adminEmail => $channel) {
            $applicant = Applicant::create([
                'email' => "single.{$channel}@example.com",
                'phone' => '+34600112233',
                'locale' => 'es',
            ]);

            $lead = Lead::create([
                'applicant_id' => $applicant->id,
                'status' => 'received',
                'locale' => 'es',
                'country' => 'es',
                'currency' => 'EUR',
                'amount' => 10000,
                'term_months' => 24,
                'monthly_income' => 2200,
                'employment_status' => 'employee',
                'defaulter_list' => false,
                'first_name' => 'Lucia',
                'last_name' => 'Diaz',
                'document_number' => '12345678Z',
                'birthday' => '1990-05-10',
                'email' => "single.{$channel}@example.com",
                'phone' => '+34600112233',
                'geo_zip' => '28001',
                'geo_province' => 'Madrid',
                'geo_city' => 'Madrid',
                'home_street' => 'Calle Mayor',
                'home_number' => '5',
                'gender' => 'female',
                'loan_purpose' => 'personal',
                'marital_status' => 'single',
                'company_sector' => 'services',
                'education' => 'higher_short',
                'home_status' => 'tenant',
                'regular_expenses' => 600,
                'has_debt' => false,
                'has_car' => false,
                'admin_email' => $adminEmail,
                'channel' => $channel,
                'consent_at' => now(),
                'consent_version' => '1.0',
            ]);

            $infoDoc = LeadDocumentService::generateInsuranceDocument($lead, ['document_type' => 'information', 'locale' => 'es']);
            $certDoc = LeadDocumentService::generateInsuranceDocument($lead, ['document_type' => 'certificate', 'locale' => 'es']);
            $contract = LeadDocumentService::generateLoanContract($lead, ['locale' => 'es']);
            $client = BankClient::create([
                'first_name' => 'Lucia',
                'last_name' => 'Diaz',
                'email' => "single.{$channel}@example.com",
                'password' => Hash::make('secret'),
                'country' => 'España',
                'currency' => 'EUR',
                'balance' => 1000,
                'locale' => 'es',
                'admin_email' => $adminEmail,
            ]);

            foreach ([
                new LeadConfirmation($lead),
                new LoanAcceptedMail($lead, $infoDoc),
                new InsuranceCertificateMail($certDoc, $lead),
                new LoanContractMail($contract, $lead),
                new BankClientWelcomeMail($client, 'Pass123!'),
            ] as $mailable) {
                $this->assertTrue($mailable->hasFrom('info@venatomar.com', 'Venatomar'), get_class($mailable).' must send From info@venatomar.com');
                $this->assertTrue($mailable->hasReplyTo($adminEmail), get_class($mailable).' must Reply-To '.$adminEmail);
                $this->assertNull($mailable->mailer, get_class($mailable).' must use default smtp mailer in single_sender mode');
            }
        }
    }

    public function test_queued_mail_sets_transactional_headers_and_default_reply_to(): void
    {
        config([
            'mail.from.address' => 'info@venatomar.com',
            'mail.from.name' => 'Venatomar',
        ]);

        $applicant = Applicant::create([
            'email' => 'gdpr@example.com',
            'phone' => '+34600112233',
            'locale' => 'es',
        ]);
        $deletion = DeletionRequest::create([
            'applicant_id' => $applicant->id,
            'email' => 'gdpr@example.com',
            'locale' => 'es',
        ]);

        $mail = new DeletionRequested($deletion, 'info@venatomar.com');
        $this->assertTrue($mail->hasReplyTo('info@venatomar.com'));
        $this->assertSame('OOF, AutoReply', $mail->headers()->text['X-Auto-Response-Suppress'] ?? null);
    }

    public function test_test_mail_command_sends_plain_and_pdf_messages(): void
    {
        Mail::fake();

        config([
            'mail.mailers.smtp.host' => 'smtp.hostinger.com',
            'mail.mailers.smtp.port' => 465,
            'mail.mailers.smtp.scheme' => 'smtps',
            'mail.mailers.smtp.username' => 'info@venatomar.com',
            'mail.mailers.smtp.password' => 'test-secret',
            'mail.from.address' => 'info@venatomar.com',
            'mail.from.name' => 'Venatomar',
        ]);

        $this->artisan('venatomar:test-mail', ['to' => 'client@example.com'])
            ->assertExitCode(0);

        $this->artisan('venatomar:test-mail', ['to' => 'client@example.com', '--pdf' => true])
            ->assertExitCode(0);
    }
}
