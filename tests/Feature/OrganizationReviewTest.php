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
        $company->forceFill(['setup_answers' => $company->setup_answers + array_fill_keys($company->reviewDocuments(), $path)])->save();
        $checked = ['revision' => 0, 'items' => array_fill_keys($company->reviewDocuments(), ['status' => 'ok'])];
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
        $this->get($queue.'&type=personal')->assertOk()->assertSee('No accounts to review.')->assertDontSee('Sample Company');
        $this->get($detail)->assertOk()->assertSee('Sample Company')->assertSee('Legacy address')
            ->assertSee($company->email)->assertSee('<iframe src="'.$url.'"', false)->assertDontSee($institution->email);
        $this->get($url)->assertOk()->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'inline; filename=business_permit.pdf');
        $this->post($decision, ['decision' => 'verify'] + $checked)->assertRedirect($queue);
        $this->post($decision, ['decision' => 'reject', 'reason' => 'Late decision'])->assertNotFound();
        $this->get($queue.'&type=company')->assertDontSee('Sample Company');
        $this->get($detail)->assertNotFound();
        $this->get($url)->assertNotFound();
        $this->assertSame('verified', $company->fresh()->company_verification_status);
        $this->actingAs($company->fresh())->get(route('account'))->assertOk();
    }

    public function test_verified_employers_go_to_the_employer_dashboard(): void
    {
        foreach (['company' => 'company', 'institution' => 'institution', 'personal' => 'employer'] as $type => $prefix) {
            $user = User::factory()->create(['account_type' => $type, $prefix.'_verification_status' => 'pending',
                'setup_answers' => ['mode' => 'employer', 'owns_business' => 'no']]);
            $pending = route($prefix.'.pending');
            $this->actingAs($user)->get($pending)->assertOk()->assertSee('checkVerification');
            $this->get(route('employer.dashboard'))->assertRedirect($pending);

            $user->forceFill([$prefix.'_verification_status' => 'verified'])->save();
            $this->actingAs($user->fresh())->get($pending)->assertRedirect(route('employer.dashboard'));
            $this->get(route('employer.dashboard'))->assertOk()->assertSee('Employer Dashboard')
                ->assertSee(route('employer.requests.create'));
            $this->get(route($prefix === 'company' ? 'institution.pending' : 'company.pending'))->assertForbidden();

            $this->post(route('logout'));
            $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
                ->assertRedirect(route('employer.dashboard'));
        }
    }

    public function test_rejection_requires_a_reason_and_shows_it_to_the_institution(): void
    {
        $institution = $this->application('institution');
        $personal = User::factory()->create();
        $decision = route('admin.applications.decide', $institution);
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->post(route('admin.applications.decide', $personal), ['decision' => 'verify'])->assertNotFound();
        $this->post($decision, ['decision' => 'reject', 'reason' => 'Typed reason', 'revision' => 0])
            ->assertSessionHasErrors(['decision'], null, 'review'.$institution->id);
        $this->assertSame('pending', $institution->fresh()->institution_verification_status);
        $this->post($decision, ['decision' => 'reject', 'revision' => 0,
            'items' => ['authorization_proof' => ['status' => 'problem', 'reasons' => ['other'], 'other' => 'Authorization is unreadable.']]])->assertRedirect();
        $this->assertSame('rejected', $institution->fresh()->institution_verification_status);
        $this->actingAs($institution->fresh())->get(route('account'))->assertRedirect(route('institution.pending'));
        $this->get(route('institution.pending'))->assertOk()->assertSee('Authorization is unreadable.')->assertDontSee('Awaiting PESO');
    }
}
