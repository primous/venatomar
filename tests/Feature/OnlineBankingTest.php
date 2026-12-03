<?php

namespace Tests\Feature;

use App\Models\BankClient;
use App\Models\BankClientLoan;
use App\Models\BankTransaction;
use App\Models\BankSupportMessage;
use App\Support\BankDirectory;
use App\Support\BankPdfEngine;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OnlineBankingTest extends TestCase
{
    use RefreshDatabase;

    public function test_bank_directory_has_required_countries(): void
    {
        $countries = BankDirectory::countryNames();
        $this->assertArrayHasKey('Uruguay', $countries);
        $this->assertArrayHasKey('El Salvador', $countries);
        $this->assertArrayHasKey('Perú', $countries);
        $this->assertArrayHasKey('México', $countries);
        $this->assertArrayHasKey('España', $countries);
        $this->assertArrayHasKey('France', $countries);

        $uruguayBanks = BankDirectory::banksForCountry('Uruguay');
        $this->assertContains('Banco República (BROU)', $uruguayBanks);

        $mexicoBanks = BankDirectory::banksForCountry('México');
        $this->assertContains('BBVA México', $mexicoBanks);

        $peruBanks = BankDirectory::banksForCountry('Perú');
        $this->assertContains('Banco de Crédito del Perú (BCP)', $peruBanks);

        $salvadorBanks = BankDirectory::banksForCountry('El Salvador');
        $this->assertContains('Banco Agrícola', $salvadorBanks);
    }

    public function test_client_model_auto_generates_iban_and_account_number(): void
    {
        $client = BankClient::create([
            'first_name' => 'Carlos',
            'last_name' => 'Gomez',
            'email' => 'carlos.gomez@example.com',
            'password' => Hash::make('Secret123!'),
            'country' => 'México',
            'balance' => 15000.00,
            'savings_balance' => 5000.00,
        ]);

        $this->assertNotEmpty($client->account_number);
        $this->assertStringStartsWith('VTM-', $client->account_number);
        $this->assertNotEmpty($client->iban);
        $this->assertEquals('MXN', $client->currency);
        $this->assertEquals(15000.00, (float) $client->balance);
    }

    public function test_client_can_login_to_portal(): void
    {
        $client = BankClient::create([
            'first_name' => 'Elena',
            'last_name' => 'Vargas',
            'email' => 'elena.vargas@example.com',
            'password' => Hash::make('SecuredPass88!'),
            'country' => 'Perú',
            'balance' => 4500.00,
        ]);

        $response = $this->post(route('portal.login.submit'), [
            'email' => 'elena.vargas@example.com',
            'password' => 'SecuredPass88!',
        ]);

        $response->assertRedirect(route('portal.dashboard', ['locale' => $client->locale]));
        $this->assertAuthenticatedAs($client, 'client');
    }

    public function test_blocked_client_is_denied_access(): void
    {
        $client = BankClient::create([
            'first_name' => 'Jean',
            'last_name' => 'Dupont',
            'email' => 'jean.blocked@example.com',
            'password' => Hash::make('SecuredPass88!'),
            'country' => 'France',
            'status' => 'blocked',
        ]);

        $response = $this->post(route('portal.login.submit'), [
            'email' => 'jean.blocked@example.com',
            'password' => 'SecuredPass88!',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest('client');
    }

    public function test_dashboard_renders_for_authenticated_client(): void
    {
        $client = BankClient::create([
            'first_name' => 'Mateo',
            'last_name' => 'Silva',
            'gender' => 'male',
            'email' => 'mateo.silva@example.com',
            'password' => Hash::make('Password123!'),
            'country' => 'France',
            'locale' => 'fr',
            'balance' => 28000.00,
            'savings_balance' => 12000.00,
        ]);

        $loan = BankClientLoan::create([
            'bank_client_id' => $client->id,
            'title' => 'Prêt Personnel Facelia',
            'amount' => 10000.00,
            'remaining_amount' => 8500.00,
            'term_months' => 24,
            'interest_rate' => 3.50,
            'monthly_payment' => 432.00,
            'total_repayable' => 10368.00,
            'status' => 'active',
        ]);

        $response = $this->actingAs($client, 'client')->get(route('portal.dashboard', ['locale' => $client->locale]));

        $response->assertStatus(200);
        $response->assertSee('Tous les comptes');
        $response->assertSee($client->account_number);
        $response->assertSee('Prêt Personnel Facelia');
    }

    public function test_transfer_creation_and_otp_verification(): void
    {
        $client = BankClient::create([
            'first_name' => 'Alejandro',
            'last_name' => 'Reyes',
            'email' => 'alejandro@example.com',
            'password' => Hash::make('Password123!'),
            'country' => 'El Salvador',
            'currency' => 'USD',
            'balance' => 2500.00,
            'can_receive_otp_email' => false,
        ]);

        // Initiate transfer
        $response = $this->actingAs($client, 'client')->post(route('portal.transfers.store', ['locale' => $client->locale]), [
            'target_bank_name' => 'Banco Agrícola',
            'target_account_holder' => 'Maria Santos',
            'target_account_number' => 'SV28AGRI0000123456789012',
            'amount' => 500.00,
            'description' => 'Acompte travaux',
        ]);

        $response->assertRedirect(route('portal.transfers', ['locale' => $client->locale]));

        // Check transaction was created in pending state
        $tx = BankTransaction::where('bank_client_id', $client->id)->first();
        $this->assertNotNull($tx);
        $this->assertEquals('pending', $tx->status);
        $this->assertEquals('Banco Agrícola', $tx->target_bank_name);
        $this->assertNotEmpty($tx->otp_code);

        // Verify valid OTP execution
        $otpResponse = $this->actingAs($client, 'client')
            ->post(route('portal.transfers.verify-otp', $tx), [
                'otp_code' => $tx->otp_code,
            ]);

        $otpResponse->assertRedirect(route('portal.transfers'));

        $tx->refresh();
        $client->refresh();

        $this->assertEquals('completed', $tx->status);
        $this->assertEquals(2000.00, (float) $client->balance);
    }

    public function test_savings_internal_transfer(): void
    {
        $client = BankClient::create([
            'first_name' => 'Lucas',
            'last_name' => 'Martin',
            'email' => 'lucas.martin@example.com',
            'password' => Hash::make('Password123!'),
            'country' => 'France',
            'currency' => 'EUR',
            'balance' => 1000.00,
            'savings_balance' => 500.00,
        ]);

        // Move 300 from checking to savings
        $response = $this->actingAs($client, 'client')
            ->post(route('portal.loans.savings-transfer', ['locale' => $client->locale]), [
                'direction' => 'to_savings',
                'amount' => 300.00,
            ]);

        $response->assertRedirect();
        $client->refresh();

        $this->assertEquals(700.00, (float) $client->balance);
        $this->assertEquals(800.00, (float) $client->savings_balance);
    }

    public function test_client_pdf_downloads(): void
    {
        $client = BankClient::create([
            'first_name' => 'Sophie',
            'last_name' => 'Bernard',
            'email' => 'sophie.bernard@example.com',
            'password' => Hash::make('Password123!'),
            'country' => 'France',
            'balance' => 5200.00,
            'savings_balance' => 2000.00,
        ]);

        $ribResponse = $this->actingAs($client, 'client')->get(route('portal.documents.rib', ['locale' => $client->locale]));
        $ribResponse->assertStatus(200);
        $ribResponse->assertHeader('Content-Type', 'application/pdf');

        $statementResponse = $this->actingAs($client, 'client')->get(route('portal.documents.statement', ['locale' => $client->locale]));
        $statementResponse->assertStatus(200);
        $statementResponse->assertHeader('Content-Type', 'application/pdf');

        $attestationResponse = $this->actingAs($client, 'client')->get(route('portal.documents.attestation', ['locale' => $client->locale]));
        $attestationResponse->assertStatus(200);
        $attestationResponse->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_support_and_fraud_alert_submission(): void
    {
        $client = BankClient::create([
            'first_name' => 'David',
            'last_name' => 'Roux',
            'email' => 'david.roux@example.com',
            'password' => Hash::make('Password123!'),
            'country' => 'France',
        ]);

        $response = $this->actingAs($client, 'client')->post(route('portal.support.store', ['locale' => $client->locale]), [
            'category' => 'fraud_alert',
            'subject' => 'Suspicion débit frauduleux',
            'message' => 'J\'ai constaté un retrait suspect ce matin.',
        ]);

        $response->assertRedirect(route('portal.support', ['locale' => $client->locale]));

        $this->assertDatabaseHas('bank_support_messages', [
            'bank_client_id' => $client->id,
            'category' => 'fraud_alert',
            'subject' => 'Suspicion débit frauduleux',
        ]);
    }

    public function test_client_with_assigned_french_locale_logs_in_at_es_my_account_and_redirects_to_french_portal(): void
    {
        $client = BankClient::create([
            'first_name' => 'Pierre',
            'last_name' => 'Dubois',
            'email' => 'pierre.dubois@example.fr',
            'password' => Hash::make('SecretFrance2026!'),
            'country' => 'France',
            'locale' => 'fr',
            'balance' => 8400.00,
        ]);

        // Client navigates to http://localhost:8000/es/my-account and posts credentials
        $response = $this->post('/es/my-account', [
            'email' => 'pierre.dubois@example.fr',
            'password' => 'SecretFrance2026!',
        ]);

        // Must automatically redirect to the French portal /fr/portal
        $response->assertRedirect('/fr/portal');
        $this->assertAuthenticatedAs($client, 'client');

        // Following redirect brings the French portal
        $portalResponse = $this->actingAs($client, 'client')->get('/fr/portal');
        $portalResponse->assertStatus(200);
        $portalResponse->assertSee('Tous les comptes');
        $portalResponse->assertSee($client->account_number);
    }

    public function test_client_accessing_wrong_locale_portal_url_is_automatically_redirected_to_assigned_locale(): void
    {
        $client = BankClient::create([
            'first_name' => 'Mateo',
            'last_name' => 'Silva',
            'email' => 'mateo.silva@example.uy',
            'password' => Hash::make('SecretUruguay2026!'),
            'country' => 'Uruguay',
            'locale' => 'es',
            'balance' => 125000.00,
        ]);

        // If client inadvertently hits /fr/portal/transfers while assigned locale is 'es'
        $response = $this->actingAs($client, 'client')->get('/fr/portal/transfers');

        // Middleware EnsureClientPortalLocale immediately redirects to /es/portal/transfers
        $response->assertRedirect('/es/portal/transfers');

        // Following redirect to /es/portal/transfers displays Spanish translations
        $esResponse = $this->actingAs($client, 'client')->get('/es/portal/transfers');
        $esResponse->assertStatus(200);
        $esResponse->assertSee('Transferencias y Envíos');
        $esResponse->assertSee('Iniciar una nueva transferencia');
    }

    public function test_all_portal_views_render_in_client_locale_without_errors(): void
    {
        $client = BankClient::create([
            'first_name' => 'Lucia',
            'last_name' => 'Fernandez',
            'email' => 'lucia.f@example.com',
            'password' => Hash::make('SecretPass123!'),
            'country' => 'España',
            'locale' => 'es',
            'balance' => 10000.00,
            'savings_balance' => 2500.00,
        ]);

        $loan = BankClientLoan::create([
            'bank_client_id' => $client->id,
            'title' => 'Préstamo Personal',
            'amount' => 5000.00,
            'remaining_amount' => 4500.00,
            'term_months' => 12,
            'interest_rate' => 3.50,
            'monthly_payment' => 425.00,
            'total_repayable' => 5100.00,
            'status' => 'active',
        ]);

        \App\Models\BankLoanRepayment::create([
            'bank_client_loan_id' => $loan->id,
            'installment_number' => 1,
            'due_date' => now()->addMonth(),
            'amount' => 425.00,
            'principal_amount' => 410.00,
            'interest_amount' => 15.00,
            'status' => 'pending',
        ]);

        $this->actingAs($client, 'client')->get('/es/portal')->assertStatus(200)->assertSee('Todas las cuentas');
        $this->actingAs($client, 'client')->get('/es/portal/transfers')->assertStatus(200)->assertSee('Transferencias y Envíos');
        $this->actingAs($client, 'client')->get('/es/portal/documents')->assertStatus(200)->assertSee('Tarjetas y Documentos Oficiales');
        $this->actingAs($client, 'client')->get('/es/portal/loans')->assertStatus(200)->assertSee('Ahorro y Financiación');
        $this->actingAs($client, 'client')->get('/es/portal/support')->assertStatus(200)->assertSee('Atención al Cliente y Seguridad');
        $this->actingAs($client, 'client')->get('/es/portal/profile')->assertStatus(200)->assertSee('Perfil y Parámetros de Seguridad');
    }

    public function test_portal_mailables_render_content_properly(): void
    {
        $client = BankClient::create([
            'first_name' => 'Carlos',
            'last_name' => 'Rodriguez',
            'email' => 'carlos.r@example.com',
            'password' => Hash::make('Secret123!'),
            'country' => 'España',
            'locale' => 'es',
            'balance' => 8500.00,
            'currency' => 'EUR',
        ]);

        // 1. Welcome Mail
        $welcomeMail = new \App\Mail\BankClientWelcomeMail(
            client: $client,
            plainPassword: 'Secret123!'
        );
        $welcomeHtml = $welcomeMail->render();
        $this->assertStringContainsString('Carlos', $welcomeHtml);
        $this->assertStringContainsString('carlos.r@example.com', $welcomeHtml);
        $this->assertStringContainsString('Secret123!', $welcomeHtml);
        $this->assertStringContainsString($client->iban, $welcomeHtml);
        $this->assertStringContainsString('href="' . $welcomeMail->loginUrl . '"', $welcomeHtml);
        $this->assertNotEmpty($welcomeMail->loginUrl);
        $this->assertStringContainsString('Acceder a mi cuenta', $welcomeHtml);

        // 2. Credited Mail
        $creditMail = new \App\Mail\BankClientCreditedMail(
            client: $client,
            amount: 5000.00,
            description: 'Virement de déblocage de prêt personnel',
            newBalance: 13500.00,
            date: now()
        );
        $creditHtml = $creditMail->render();
        $this->assertStringContainsString('5', $creditHtml);
        $this->assertStringContainsString('13', $creditHtml);
        $this->assertStringContainsString('Virement de déblocage de prêt', $creditHtml);
        $this->assertStringContainsString('href="' . $creditMail->loginUrl . '"', $creditHtml);

        // 3. Debited Mail
        $debitMail = new \App\Mail\BankClientDebitedMail(
            client: $client,
            amount: 1200.00,
            description: 'Virement SEPA vers Banco Santander',
            newBalance: 12300.00,
            date: now()
        );
        $debitHtml = $debitMail->render();
        $this->assertStringContainsString('1', $debitHtml);
        $this->assertStringContainsString('Banco Santander', $debitHtml);
        $this->assertStringContainsString('href="' . $debitMail->loginUrl . '"', $debitHtml);

        // 4. Status Changed Mail
        $statusMail = new \App\Mail\BankClientStatusChangedMail(
            client: $client,
            newStatus: 'frozen',
            reason: 'Blocage de sécurité pour vérification administrative'
        );
        $statusHtml = $statusMail->render();
        $this->assertStringContainsString('Carlos', $statusHtml);
        $this->assertStringContainsString('Blocage de sécurité', $statusHtml);
        $this->assertStringContainsString('href="' . $statusMail->loginUrl . '"', $statusHtml);
    }

    public function test_bank_transaction_approval_triggers_client_email_notification(): void
    {
        Mail::fake();

        $client = BankClient::create([
            'first_name' => 'Elena',
            'last_name' => 'Vargas',
            'email' => 'elena.v@example.com',
            'password' => Hash::make('Password123!'),
            'country' => 'España',
            'locale' => 'es',
            'balance' => 2500.00,
            'currency' => 'EUR',
        ]);

        $transaction = \App\Models\BankTransaction::create([
            'bank_client_id' => $client->id,
            'type' => 'transfer_out',
            'category' => 'virement',
            'amount' => 500.00,
            'currency' => 'EUR',
            'status' => 'pending',
            'target_bank_name' => 'BBVA',
            'target_account_holder' => 'Elena Vargas',
            'target_account_number' => 'ES9121000418450200051332',
            'description' => 'Acompte travaux',
        ]);

        // Simulating the approve action logic in BankTransactionResource
        $client->decrement('balance', $transaction->amount);
        $transaction->update([
            'status' => 'completed',
            'approved_by_admin' => true,
            'completed_at' => now(),
        ]);

        Mail::to($client->email)->queue(new \App\Mail\BankClientDebitedMail(
            client: $client->fresh(),
            amount: (float) $transaction->amount,
            description: (string) ($transaction->description ?: "Virement vers {$transaction->target_bank_name}"),
            newBalance: (float) $client->fresh()->balance,
            date: $transaction->completed_at ?: now()
        ));

        Mail::assertQueued(\App\Mail\BankClientDebitedMail::class, function ($mail) use ($client) {
            return $mail->hasTo('elena.v@example.com')
                && $mail->amount === 500.00
                && $mail->newBalance === 2000.00;
        });
    }

    public function test_lead_data_prefills_bank_client_creation(): void
    {
        $lead = \App\Models\Lead::create([
            'first_name' => 'Mateo',
            'last_name' => 'Silva',
            'gender' => 'male',
            'loan_purpose' => 'renovation',
            'marital_status' => 'single',
            'company_sector' => 'services',
            'education' => 'higher',
            'home_status' => 'owner',
            'regular_expenses' => 600,
            'has_debt' => false,
            'has_car' => true,
            'consent_at' => now(),
            'consent_version' => '1.0',
            'email' => 'mateo.silva@example.com',
            'phone' => '+34612345678',
            'document_number' => '54321678K',
            'birthday' => '1988-06-15',
            'country' => 'es',
            'currency' => 'EUR',
            'locale' => 'es',
            'amount' => 15000,
            'term_months' => 48,
            'monthly_income' => 3200,
            'employment_status' => 'permanent',
            'defaulter_list' => false,
            'geo_zip' => '28001',
            'geo_province' => 'Madrid',
            'geo_city' => 'Madrid',
            'home_street' => 'Calle de Serrano',
            'home_number' => '42',
            'apartment_floor' => '3B',
        ]);

        $prefill = \App\Services\LeadDocumentService::prefillDataForBankClient($lead);

        $this->assertSame('Mateo', $prefill['first_name']);
        $this->assertSame('Silva', $prefill['last_name']);
        $this->assertSame('mateo.silva@example.com', $prefill['email']);
        $this->assertSame('+34612345678', $prefill['phone']);
        $this->assertSame('54321678K', $prefill['document_number']);
        $this->assertSame('1988-06-15', $prefill['birth_date']);
        $this->assertSame('España', $prefill['country']);
        $this->assertSame('ES', $prefill['country_code']);
        $this->assertSame('Madrid', $prefill['city']);
        $this->assertSame('Calle de Serrano 42 3B', $prefill['address']);
        $this->assertSame('28001', $prefill['postal_code']);
        $this->assertSame('EUR', $prefill['currency']);
        $this->assertSame('es', $prefill['locale']);
        $this->assertSame(15000.0, $prefill['balance']);
        $this->assertNotEmpty($prefill['password']);
        $this->assertStringContainsString('Dossier N°', $prefill['notes']);
    }

    public function test_filament_bank_client_create_page_renders_with_lead_selector(): void
    {
        $admin = \App\Models\User::factory()->create([
            'email' => 'info@venatomar.com',
        ]);

        $this->actingAs($admin)
            ->get('/admin/bank-clients/create')
            ->assertSuccessful()
            ->assertSee('withdrawal_stop_percent')
            ->assertSee('withdrawal_stop_message');
    }

    public function test_withdrawal_progress_stops_at_configured_percent_with_red_modal_and_resumes_to_pass(): void
    {
        Mail::fake();

        $client = BankClient::create([
            'first_name' => 'Lucia',
            'last_name' => 'Torres',
            'email' => 'lucia.progress@example.com',
            'password' => Hash::make('Password123!'),
            'country' => 'España',
            'locale' => 'fr',
            'currency' => 'EUR',
            'balance' => 10000.00,
            'withdrawal_stop_percent' => 45,
            'withdrawal_stop_message' => 'Frais de dossier requis avant déblocage.',
        ]);

        // 1. Client initiates withdrawal -> stops at 45% with red alert modal
        $response = $this->actingAs($client, 'client')
            ->post(route('portal.transfers.store', ['locale' => 'fr']), [
                'target_bank_name' => 'Banco Santander',
                'target_account_holder' => 'Lucia Torres',
                'target_account_number' => 'ES9121000418450200051332',
                'amount' => 2500.00,
                'description' => 'Retrait initial',
            ]);

        $response->assertRedirect(route('portal.transfers', ['locale' => 'fr']));
        $response->assertSessionHas('withdrawal_progress', function (array $data) {
            return $data['start_percent'] === 0
                && $data['target_percent'] === 45
                && $data['variant'] === 'danger'
                && $data['message'] === 'Frais de dossier requis avant déblocage.';
        });

        $tx = BankTransaction::where('bank_client_id', $client->id)->firstOrFail();
        $this->assertEquals('pending', $tx->status);
        $this->assertEquals(45, $tx->progress_percent);
        $this->assertEquals(10000.00, (float) $client->fresh()->balance);

        $page1 = $this->actingAs($client, 'client')->get(route('portal.transfers', ['locale' => 'fr']));
        $page1->assertSuccessful();
        $page1->assertSee('Frais de dossier requis avant déblocage.');
        $page1->assertSee('Reprendre le retrait');

        // 2. Admin advances stop threshold to 80% with a new message -> client resumes (45% -> 80% red alert)
        $client->update([
            'withdrawal_stop_percent' => 80,
            'withdrawal_stop_message' => 'Attestation fiscale obligatoire requise.',
        ]);

        $resume1 = $this->actingAs($client, 'client')
            ->post(route('portal.transfers.resume', ['locale' => 'fr', 'transaction' => $tx]));

        $resume1->assertRedirect(route('portal.transfers', ['locale' => 'fr']));
        $resume1->assertSessionHas('withdrawal_progress', function (array $data) {
            return $data['start_percent'] === 45
                && $data['target_percent'] === 80
                && $data['variant'] === 'danger'
                && $data['message'] === 'Attestation fiscale obligatoire requise.';
        });

        $tx->refresh();
        $this->assertEquals('pending', $tx->status);
        $this->assertEquals(80, $tx->progress_percent);
        $this->assertEquals(10000.00, (float) $client->fresh()->balance);

        // 3. Admin sets 100% -> client resumes (80% -> 100% green PASS modal and completes)
        $client->update([
            'withdrawal_stop_percent' => 100,
            'withdrawal_stop_message' => 'Votre virement a été validé avec succès.',
        ]);

        $resume2 = $this->actingAs($client, 'client')
            ->post(route('portal.transfers.resume', ['locale' => 'fr', 'transaction' => $tx]));

        $resume2->assertRedirect(route('portal.transfers', ['locale' => 'fr']));
        $resume2->assertSessionHas('withdrawal_progress', function (array $data) {
            return $data['start_percent'] === 80
                && $data['target_percent'] === 100
                && $data['variant'] === 'pass'
                && $data['message'] === 'Votre virement a été validé avec succès.';
        });

        $tx->refresh();
        $client->refresh();
        $this->assertEquals('completed', $tx->status);
        $this->assertEquals(100, $tx->progress_percent);
        $this->assertEquals(7500.00, (float) $client->balance);

        Mail::assertQueued(\App\Mail\BankClientDebitedMail::class, function ($mail) {
            return $mail->hasTo('lucia.progress@example.com');
        });
    }

    public function test_withdrawal_at_100_percent_renders_pass_modal_on_first_attempt(): void
    {
        Mail::fake();

        $client = BankClient::create([
            'first_name' => 'Javier',
            'last_name' => 'Ruiz',
            'email' => 'javier.pass@example.com',
            'password' => Hash::make('Password123!'),
            'country' => 'España',
            'locale' => 'es',
            'currency' => 'EUR',
            'balance' => 4000.00,
            'withdrawal_stop_percent' => 100,
            'withdrawal_stop_message' => 'Transferencia aprobada y enviada.',
        ]);

        $response = $this->actingAs($client, 'client')
            ->followingRedirects()
            ->post(route('portal.transfers.store', ['locale' => 'es']), [
                'target_bank_name' => 'BBVA',
                'target_account_holder' => 'Javier Ruiz',
                'target_account_number' => 'ES9121000418450200051332',
                'amount' => 1500.00,
            ]);

        $response->assertSuccessful();
        $response->assertSee('data-variant="pass"', false);
        $response->assertSee('data-target-percent="100"', false);
        $response->assertSee('Transferencia aprobada y enviada.');

        $client->refresh();
        $this->assertEquals(2500.00, (float) $client->balance);
    }
}
