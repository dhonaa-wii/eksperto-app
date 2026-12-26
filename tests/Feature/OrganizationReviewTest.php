<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrganizationReviewTest extends TestCase
{
    use RefreshDatabase;

    private function application(string $type): User
    {
        return User::factory()->create([
            'account_type' => $type, $type.'_verification_status' => 'pending',
            'setup_answers' => [$type.'_name' => 'Sample '.ucfirst($type), 'company_address' => 'Legacy address'],
        ]);
    }

    public function test_admin_can_inspect_documents_and_verify_a_submitted_company(): void
    {
        $company = $this->application('company');
        $path = 'company-verification/'.$company->id.'/permit.pdf';
        Storage::fake('local')->put($path, "%PDF-1.4\n%%EOF");
        $company->forceFill(['setup_answers' => $company->setup_answers + ['business_permit' => $path]])->save();
        $url = route('admin.applications.document', [$company, 'business_permit']);
        $decision = route('admin.applications.decide', $company);
        $queue = route('admin.dashboard', ['review' => 'accounts']);
        $detail = route('admin.applications.show', $company);
        $institution = $this->application('institution');
        $this->get($detail)->assertRedirect(route('login'));
        $this->get($url)->assertRedirect(route('login'));
        $this->actingAs($company)->get($queue)->assertForbidden();
        $this->get($url)->assertForbidden();
        $this->get($detail)->assertForbidden();
        $this->post($decision, ['decision' => 'verify'])->assertForbidden();
        $this->actingAs(User::factory()->create(['is_admin' => true]))->get($queue)
            ->assertOk()->assertDontSee('All types')->assertViewHas('type', 'personal')->assertDontSee('Sample Company')->assertDontSee('Sample Institution');
        $this->get($queue.'&type=company')->assertOk()->assertSee('Sample Company')->assertDontSee('Sample Institution')
            ->assertSee($detail)->assertSee($company->reviewSubmissionDate())->assertDontSee($company->email)->assertDontSee('Legacy address');
        $this->get($queue.'&type=institution')->assertOk()->assertSee('Sample Institution')->assertDontSee('Sample Company');
        $this->get($queue.'&type=personal')->assertOk()->assertSee('No pending applications.')->assertDontSee('Sample Company');
        $this->get($detail)->assertOk()->assertSee('Sample Company')->assertSee('Legacy address')
            ->assertSee($company->email)->assertSee('<iframe src="'.$url.'"', false)->assertDontSee($institution->email);
        $this->get($url)->assertOk()->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'inline; filename=business_permit.pdf');
        $this->post($decision, ['decision' => 'verify'])->assertRedirect($queue);
        $this->post($decision, ['decision' => 'reject', 'reason' => 'Late decision'])->assertNotFound();
        $this->get($queue.'&type=company')->assertDontSee('Sample Company');
        $this->get($detail)->assertNotFound();
        $this->get($url)->assertNotFound();
        $this->assertSame('verified', $company->fresh()->company_verification_status);
        $this->actingAs($company->fresh())->get(route('account'))->assertOk();
    }

    public function test_rejection_requires_a_reason_and_shows_it_to_the_institution(): void
    {
        $institution = $this->application('institution');
        $personal = User::factory()->create();
        $decision = route('admin.applications.decide', $institution);
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->post(route('admin.applications.decide', $personal), ['decision' => 'verify'])->assertNotFound();
        $this->post($decision, ['decision' => 'reject', 'reason' => '   '])
            ->assertSessionHasErrors(['reason'], null, 'review'.$institution->id);
        $this->assertSame('pending', $institution->fresh()->institution_verification_status);
        $this->post($decision, ['decision' => 'reject', 'reason' => 'Authorization is unreadable.'])->assertRedirect();
        $this->assertSame('rejected', $institution->fresh()->institution_verification_status);
        $this->actingAs($institution->fresh())->get(route('account'))->assertRedirect(route('institution.pending'));
        $this->get(route('institution.pending'))->assertOk()->assertSee('Authorization is unreadable.')->assertDontSee('Awaiting PESO');
    }
}
