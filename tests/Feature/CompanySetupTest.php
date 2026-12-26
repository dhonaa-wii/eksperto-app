<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\AccountSetup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CompanySetupTest extends TestCase
{
    use RefreshDatabase;

    private function answer(string $step, mixed $value)
    {
        return $this->post(route('account.setup.store'), ['step' => $step, $step => $value]);
    }

    public function test_company_submits_required_private_documents_and_waits_for_peso(): void
    {
        $disk = Storage::fake('local');
        $user = User::factory()->create(['account_type' => null]);
        $this->actingAs($user);
        foreach (['account_type' => 'company', 'company_name' => 'Sample Co.', 'industry' => 'retail', 'organization_link' => null,
            'region' => '1300000000', 'area' => '1381300000', 'barangay' => '1381300001', 'street' => null,
            'representative_name' => 'Maria Cruz', 'mobile' => '09123456789'] as $step => $answer) {
            $page = $this->get(route('account.setup'))->assertOk()->assertSee(AccountSetup::label($step, 'company'));
            if (in_array($step, ['region', 'area', 'barangay', 'industry'], true)) {
                $page->assertSee('<select', false);
            }
            $this->answer($step, $answer)->assertSessionHasNoErrors();
        }
        $this->answer('bir', 'skip')->assertRedirect(route('account.setup'));
        $this->answer('authorization_proof', UploadedFile::fake()->create('fake.pdf', 1, 'text/plain'))->assertSessionHasErrors('authorization_proof');
        foreach (AccountSetup::COMPANY_DOCUMENTS as $step) {
            $this->get(route('account.setup'))->assertOk()->assertSee('type="file"', false);
            $this->answer($step, null)->assertSessionHasErrors($step);
            $response = $this->answer($step, UploadedFile::fake()->createWithContent('proof.pdf', "%PDF-1.4\n%%EOF"));
            $response->assertSessionHasNoErrors();
            $disk->assertExists($user->fresh()->setup_answers[$step]);
        }
        $response->assertRedirect(route('company.pending'));
        $this->assertSame('pending', $user->fresh()->company_verification_status);
        $this->get(route('company.pending'))->assertOk()->assertSee('Sample Co.');
        foreach (['account', 'jobseeker.dashboard', 'account.setup'] as $route) {
            $this->get(route($route))->assertRedirect(route('company.pending'));
        }
        $this->answer('account_type', 'personal')->assertRedirect(route('company.pending'));
        $this->post(route('logout'));
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('company.pending'));
    }

    public function test_company_draft_with_a_typed_address_resumes_at_the_region_dropdown(): void
    {
        $user = User::factory()->create(['account_type' => null, 'setup_answers' => [
            'account_type' => 'company', 'company_name' => 'Sample Co.', 'industry' => 'retail', 'organization_link' => null, 'company_address' => 'Old business address',
            'representative_name' => 'Maria Cruz',
        ]]);
        $this->actingAs($user)->get(route('account.setup'))->assertSee(AccountSetup::label('region', 'company'));
        $this->answer('region', '0400000000')->assertSessionHasNoErrors();
        $this->answer('area', '0405800000')->assertSessionHasNoErrors();
        $this->get(route('account.setup'))->assertSee(AccountSetup::label('city', 'company'))->assertSee('<select', false);
        $this->answer('city', '0405801000')->assertSessionHasNoErrors();
        $this->get(route('account.setup'))->assertSee('Bagumbayan');
        $this->answer('region', '1300000000')->assertSessionHasNoErrors();
        $this->answer('area', '0405800000')->assertSessionHasErrors('area');
        $this->assertArrayNotHasKey('city', $user->fresh()->setup_answers);
        $this->assertSame('Maria Cruz', $user->fresh()->setup_answers['representative_name']);
    }

    public function test_pending_page_requires_a_submitted_company_application(): void
    {
        $this->get(route('company.pending'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get(route('company.pending'))->assertForbidden();
        $legacy = User::factory()->create(['account_type' => 'company', 'setup_completed_at' => now()]);
        $this->actingAs($legacy)->get(route('account'))->assertRedirect(route('account.setup'));
        $this->get(route('account.setup'))->assertSee(AccountSetup::label('company_name'));
    }
}
