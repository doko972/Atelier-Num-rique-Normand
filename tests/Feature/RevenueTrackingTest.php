<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\AppointmentStatus;
use App\Enums\AppointmentType;
use App\Enums\ContactPreference;
use App\Enums\InterventionActivity;
use App\Enums\UserRole;
use App\Models\Appointment;
use App\Models\Intervention;
use App\Services\RevenueService;
use App\Support\RequestEraser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Registre des prestations et suivi du chiffre d'affaires.
 *
 * Le seuil de franchise de TVA, une fois dépassé, oblige à facturer la TVA :
 * il faut le voir venir, pas le découvrir en fin d'année.
 */
class RevenueTrackingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seuils fixés pour le test, indépendamment des valeurs de l'année.
        config([
            'site.micro.vat_threshold_cents' => 3_750_000,
            'site.micro.vat_increased_threshold_cents' => 4_125_000,
            'site.micro.revenue_ceiling_cents' => 8_360_000,
            'site.micro.warning_percent' => 80,
        ]);
    }

    protected function record(int $cents, string $date, InterventionActivity $activity = InterventionActivity::Wifi): Intervention
    {
        return Intervention::create([
            'performed_on' => $date,
            'activity' => $activity,
            'client_name' => 'Gîte des Pommiers',
            'duration_minutes' => 120,
            'amount_cents' => $cents,
        ]);
    }

    protected function summaryStatus(): string
    {
        return app(RevenueService::class)->yearSummary((int) now()->year)->status();
    }

    // -------------------------------------------------------------------------
    // Saisie
    // -------------------------------------------------------------------------

    #[Test]
    public function une_prestation_se_saisit_en_euros(): void
    {
        $this->actingAs($this->userWithRole(UserRole::Admin))
            ->post(route('admin.interventions.store'), [
                'performed_on' => today()->toDateString(),
                'activity' => InterventionActivity::Starlink->value,
                'client_name' => 'Ferme du Bocage',
                'duration_minutes' => 180,
                'amount' => '212,5',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertSame(21250, Intervention::query()->sole()->amount_cents);
    }

    #[Test]
    public function un_montant_illisible_est_refuse(): void
    {
        $this->actingAs($this->userWithRole(UserRole::Admin))
            ->post(route('admin.interventions.store'), [
                'performed_on' => today()->toDateString(),
                'activity' => InterventionActivity::Audit->value,
                'client_name' => 'Ferme du Bocage',
                'duration_minutes' => 60,
                'amount' => 'soixante-neuf',
            ])
            ->assertSessionHasErrors('amount');
    }

    #[Test]
    public function une_prestation_future_est_refusee(): void
    {
        $this->actingAs($this->userWithRole(UserRole::Admin))
            ->post(route('admin.interventions.store'), [
                'performed_on' => today()->addWeek()->toDateString(),
                'activity' => InterventionActivity::Audit->value,
                'client_name' => 'Ferme du Bocage',
                'duration_minutes' => 60,
                'amount' => '69',
            ])
            ->assertSessionHasErrors('performed_on');
    }

    #[Test]
    public function un_conseiller_n_a_pas_acces_au_chiffre_d_affaires(): void
    {
        $this->actingAs($this->userWithRole(UserRole::Adviser))
            ->get(route('admin.interventions.index'))
            ->assertForbidden();
    }

    #[Test]
    public function la_prestation_survit_a_l_effacement_du_rendez_vous(): void
    {
        // Une pièce comptable se garde dix ans, une demande bien moins :
        // effacer l'une ne doit pas emporter l'autre.
        $appointment = Appointment::create([
            'first_name' => 'Odette',
            'last_name' => 'Durand',
            'phone' => '0612345678',
            'type' => AppointmentType::Home,
            'need_description' => 'WiFi à l’étage.',
            'contact_preference' => ContactPreference::Phone,
            'status' => AppointmentStatus::Confirmed,
        ]);

        $intervention = Intervention::create([
            'performed_on' => today(),
            'activity' => InterventionActivity::Wifi,
            'client_name' => $appointment->fullName(),
            'appointment_id' => $appointment->id,
            'duration_minutes' => 120,
            'amount_cents' => 16000,
        ]);

        RequestEraser::erase($appointment);

        $intervention->refresh();
        $this->assertNull($intervention->appointment_id);
        $this->assertSame('Odette Durand', $intervention->client_name);
    }

    // -------------------------------------------------------------------------
    // Seuils
    // -------------------------------------------------------------------------

    #[Test]
    public function sous_les_seuils_tout_va_bien(): void
    {
        $this->record(1_000_000, now()->startOfYear()->toDateString());

        $this->assertSame('ok', $this->summaryStatus());
    }

    #[Test]
    public function a_80_pourcent_du_seuil_de_tva_le_registre_avertit(): void
    {
        $this->record(3_100_000, now()->startOfYear()->toDateString());

        $this->assertSame('warning', $this->summaryStatus());
    }

    #[Test]
    public function au_dela_du_seuil_de_base_la_tva_est_due_l_annee_suivante(): void
    {
        $this->record(3_900_000, now()->startOfYear()->toDateString());

        $this->assertSame('vat_exceeded', $this->summaryStatus());
    }

    #[Test]
    public function au_dela_du_seuil_majore_la_tva_est_due_immediatement(): void
    {
        $this->record(4_200_000, now()->startOfYear()->toDateString());

        $this->assertSame('vat_immediate', $this->summaryStatus());
    }

    #[Test]
    public function une_prestation_en_corbeille_sort_des_totaux(): void
    {
        $this->record(1_000_000, now()->startOfYear()->toDateString());
        $this->record(3_000_000, now()->startOfYear()->toDateString())->delete();

        $this->assertSame(1_000_000, app(RevenueService::class)->yearSummary((int) now()->year)->totalCents);
    }

    #[Test]
    public function le_tableau_de_bord_alerte_a_l_approche_du_seuil(): void
    {
        $this->record(3_100_000, now()->startOfYear()->toDateString());

        $this->actingAs($this->userWithRole(UserRole::Admin))
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('approche du seuil de franchise de TVA', escape: false);
    }

    // -------------------------------------------------------------------------
    // Déclarations
    // -------------------------------------------------------------------------

    #[Test]
    public function le_chiffre_d_affaires_se_ventile_par_mois_et_par_trimestre(): void
    {
        $year = (int) now()->year;

        $this->record(6900, "{$year}-01-10", InterventionActivity::Audit);
        $this->record(18000, "{$year}-02-10", InterventionActivity::Starlink);
        $this->record(11000, "{$year}-04-10", InterventionActivity::Electrician);

        $service = app(RevenueService::class);

        $this->assertSame(6900, $service->monthlyBreakdown($year)[1]['cents']);
        $this->assertSame(24900, $service->quarterlyBreakdown($year)[1]['cents']);
        $this->assertSame(11000, $service->quarterlyBreakdown($year)[2]['cents']);
        $this->assertSame('starlink', array_key_first($service->byActivity($year)));
    }

    #[Test]
    public function l_export_urssaf_donne_les_mois_et_les_trimestres(): void
    {
        $year = (int) now()->year;
        $this->record(6900, "{$year}-01-10", InterventionActivity::Audit);

        $content = $this->actingAs($this->userWithRole(UserRole::Admin))
            ->get(route('admin.interventions.report.export', ['annee' => $year]))
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString('Janvier', $content);
        $this->assertStringContainsString("Total T1 {$year}", $content);
        $this->assertStringContainsString('69,00', $content);
    }

    #[Test]
    public function la_liste_et_le_bilan_s_affichent(): void
    {
        $this->record(6900, now()->startOfYear()->toDateString(), InterventionActivity::Audit);
        $admin = $this->userWithRole(UserRole::Admin);

        $this->actingAs($admin)->get(route('admin.interventions.index'))
            ->assertOk()
            ->assertSee('Audit');

        $this->actingAs($admin)->get(route('admin.interventions.report'))
            ->assertOk()
            ->assertSee('Mois par mois');
    }
}
