<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\AccountSetup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InstitutionSetupTest extends TestCase
{
    use RefreshDatabase;

    public function test_institution_submits_only_its_details_authorization_and_address(): void
    {
        $disk = Storage::fake('local');
        $user = User::factory()->create(['account_type' => null]);
        $this->actingAs($user);
        $answers = [
            'account_type' => 'institution', 'institution_name' => 'Sample College', 'industry' => 'education', 'organization_link' => 'https://example.edu',
            'region' => '1300000000', 'area' => '1381300000', 'barangay' => '1381300001', 'street' => null, 'representative_name' => 'Maria Santos', 'mobile' => '09123456789',
            'authorization_proof' => UploadedFile::fake()->createWithContent('letter.pdf', "%PDF-1.4\n%%EOF"),
        ];
        foreach ($answers as $step => $value) {
            $page = $this->get(route('account.setup'))->assertOk()->assertSee(AccountSetup::label($step, 'institution'));
            if ($step === 'authorization_proof') {
                $page->assertSee('type="file"', false);
                $this->post(route('account.setup.store'), ['step' => $step])->assertSessionHasErrors($step);
                $this->post(route('account.setup.store'), ['step' => 'business_permit'])->assertRedirect(route('account.setup'));
            }
            if ($step === 'authorization_proof') {
                $page->assertSee('Submit for PESO verification');
            }
            $response = $this->post(route('account.setup.store'), ['step' => $step, $step => $value])->assertSessionHasNoErrors();
        }
        $response->assertRedirect(route('institution.pending'));
        $user->refresh();
        $this->assertSame('pending', $user->institution_verification_status);
        $this->assertSame(array_keys($answers), array_keys($user->setup_answers));
        $disk->assertExists($user->setup_answers['authorization_proof']);
        $this->get(route('institution.pending'))->assertOk()->assertSee('Sample College');
        $this->get(route('account'))->assertRedirect(route('institution.pending'));
        $this->get(route('company.pending'))->assertRedirect(route('institution.pending'));
        $this->post(route('logout'));
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('institution.pending'));
        $this->actingAs(User::factory()->create())->get(route('institution.pending'))->assertForbidden();
    }
}
