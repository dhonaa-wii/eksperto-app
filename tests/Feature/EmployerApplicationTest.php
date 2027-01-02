<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\EmployerApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class EmployerApplicationTest extends TestCase
{
    use RefreshDatabase;

    private function company(): User
    {
        $company = User::factory()->create(['name' => 'Old Representative', 'account_type' => 'company', 'company_verification_status' => 'pending']);
        $answers = ['company_name' => 'Sample Company', 'industry' => 'retail', 'organization_link' => null, 'region' => '0300000000',
            'area' => '0307700000', 'city' => '0307701000', 'barangay' => '0307701001', 'street' => 'Old street',
            'representative_name' => 'Old Representative', 'mobile' => '09123456789'];
        foreach (['authorization_proof', 'business_permit', 'sec_dti', 'bir'] as $document) {
            $answers[$document] = "company-verification/{$company->id}/$document.pdf";
            Storage::disk('local')->put($answers[$document], "%PDF-1.4\n%%EOF");
        }
        $company->forceFill(['setup_answers' => $answers])->save();

        return $company;
    }

    private function decide(User $applicant, string $decision, array $problems = [], array $data = []): TestResponse
    {
        $items = [];
        foreach ($applicant->fresh()->reviewDocuments() as $key) {
            $items[$key] = isset($problems[$key]) ? ['status' => 'problem'] + $problems[$key] : ['status' => 'ok'];
        }

        return $this->actingAs(User::factory()->create(['is_admin' => true, 'name' => 'Admin Reviewer']))
            ->post(route('admin.applications.decide', $applicant), $data + ['decision' => $decision, 'items' => $items,
                'revision' => EmployerApplication::revision($applicant->fresh())]);
    }

    private function other(string $reason): array
    {
        return ['reasons' => ['other'], 'other' => $reason];
    }

    private function pdf(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('new.pdf', "%PDF-1.4\n%%EOF");
    }

    public function test_applicant_corrects_only_the_flagged_parts_of_the_same_application(): void
    {
        Storage::fake('local');
        $company = $this->company();
        $original = $company->setup_answers;
        $this->decide($company, 'return', ['bir' => ['reasons' => ['address', 'other'], 'other' => 'The BIR scan is blurred.']])
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.dashboard', ['review' => 'accounts']));
        $this->assertSame('returned', $company->fresh()->company_verification_status);
        $this->get(route('admin.applications.show', $company))->assertNotFound();

        $this->actingAs($company->fresh())->get(route('account'))->assertRedirect(route('company.pending'));
        $this->get(route('company.pending'))->assertOk()->assertSee('Changes needed')->assertSee('The BIR scan is blurred.')
            ->assertSee('BIR registration: Address does not match the uploaded document')->assertSee('name="bir"', false)->assertSee('name="region"', false)
            ->assertDontSee('name="business_permit"', false)->assertDontSee('name="company_name"', false)
            ->assertSee('Changes requested')->assertDontSee('Admin Reviewer');
        $this->getJson(route('application.address', ['region' => '0300000000']))->assertOk()->assertJsonPath('area.0307700000', 'Aurora');

        $this->post(route('application.resubmit'), ['region' => '0300000000', 'area' => '0307700000', 'city' => '0307701000', 'barangay' => 'invalid'])
            ->assertSessionHasErrors(['bir', 'barangay']);
        $this->assertSame('returned', $company->fresh()->company_verification_status);
        $this->assertSame($original, $company->fresh()->setup_answers);
        $this->post(route('application.resubmit'), ['region' => '0300000000', 'area' => '0307700000', 'city' => '0307701000',
            'barangay' => '0307701001', 'street' => 'New street', 'bir' => $this->pdf(),
            'business_permit' => $this->pdf(), 'company_name' => 'Changed Company', 'is_admin' => true])
            ->assertSessionHasNoErrors()->assertRedirect(route('company.pending'));

        $fresh = $company->fresh();
        $this->assertSame('pending', $fresh->company_verification_status);
        $this->assertFalse($fresh->is_admin);
        $this->assertSame('New street', $fresh->setup_answers['street']);
        $this->assertSame('Sample Company', $fresh->setup_answers['company_name']);
        $this->assertSame($original['business_permit'], $fresh->setup_answers['business_permit']);
        Storage::disk('local')->assertMissing($original['bir']);
        Storage::disk('local')->assertExists([$original['business_permit'], $fresh->setup_answers['bir']]);
        $this->get(route('company.pending'))->assertSee('Awaiting PESO verification')->assertDontSee('name="bir"', false);
        $files = Storage::disk('local')->allFiles();
        $this->post(route('application.resubmit'), ['bir' => $this->pdf()])->assertRedirect(route('company.pending'));
        $this->assertSame($files, Storage::disk('local')->allFiles());

        $this->actingAs(User::factory()->create(['is_admin' => true]))->get(route('admin.dashboard', ['review' => 'accounts', 'type' => 'company']))
            ->assertSee('Resubmitted');
        $this->get(route('admin.applications.show', $company))->assertOk()->assertSee('The BIR scan is blurred.')->assertSee('Admin Reviewer');
        $this->decide($company, 'verify')->assertSessionHasNoErrors();
        $this->assertSame('verified', $company->fresh()->company_verification_status);
        $this->actingAs($company->fresh())->get(route('employer.profile'))->assertOk();
        $this->post(route('application.resubmit'), ['bir' => $this->pdf()])->assertForbidden();
    }

    public function test_rejection_is_final(): void
    {
        Storage::fake('local');
        $company = $this->company();
        $this->decide($company, 'reject')->assertSessionHasErrors(['decision'], null, 'review'.$company->id);
        $this->decide($company, 'reject', ['bir' => ['reasons' => ['fraudulent', 'other'], 'other' => 'Edited seal.'], 'sec_dti' => ['reasons' => ['unreadable']]],
            ['reason' => 'Typed reason'])->assertSessionHasNoErrors();
        $this->assertSame("SEC or DTI registration: The document is blurred or unreadable\nBIR registration: The document appears fake or altered; Edited seal.",
            $company->fresh()->organization_rejection_reason);
        $this->assertSame('rejected', $company->fresh()->company_verification_status);

        $this->actingAs($company->fresh())->get(route('company.pending'))->assertOk()->assertSee('The document appears fake or altered; Edited seal.')
            ->assertSee('This decision is final.')->assertDontSee('Resubmit application');
        $this->post(route('application.resubmit'), ['bir' => $this->pdf()])->assertForbidden();
        $this->getJson(route('application.address'))->assertForbidden();
        $this->post(route('account.setup.store'), ['step' => 'company_name', 'company_name' => 'Another'])->assertRedirect(route('company.pending'));
        $this->assertSame('rejected', $company->fresh()->company_verification_status);
    }

    public function test_decision_needs_a_complete_and_current_check(): void
    {
        Storage::fake('local');
        $company = $this->company();
        $bag = 'review'.$company->id;
        $this->decide($company, 'verify', ['bir' => ['reasons' => ['unreadable']]])->assertSessionHasErrors(['decision'], null, $bag);
        $this->decide($company, 'return')->assertSessionHasErrors(['decision'], null, $bag);
        foreach (['return', 'reject'] as $decision) {
            $this->decide($company, $decision, ['bir' => []])->assertSessionHasErrors(['items.bir.reasons'], null, $bag);
            $this->decide($company, $decision, ['bir' => $this->other(' ')])->assertSessionHasErrors(['items.bir.other'], null, $bag);
            $this->decide($company, $decision, ['bir' => ['reasons' => ['unsigned']]])->assertSessionHasErrors(['items.bir.reasons.0'], null, $bag);
        }
        $this->decide($company, 'verify', [], ['items' => ['bir' => ['status' => 'ok']]])->assertSessionHasErrors(['items.business_permit.status'], null, $bag);
        $this->decide($company, 'verify', [], ['revision' => 5])->assertRedirect(route('admin.applications.show', $company));
        $answers = $company->setup_answers;
        unset($answers['bir']);
        $company->forceFill(['setup_answers' => $answers])->save();
        $this->decide($company, 'verify')->assertSessionHasErrors(['items.bir.status'], null, $bag);
        $this->assertSame('pending', $company->fresh()->company_verification_status);
        $this->actingAs($company)->post(route('admin.applications.decide', $company), ['decision' => 'verify'])->assertForbidden();
    }

    public function test_changed_representative_name_rechecks_only_the_authorization(): void
    {
        Storage::fake('local');
        $company = $this->company();
        $this->decide($company, 'return', ['authorization_proof' => ['reasons' => ['person_name']]]);
        $this->actingAs($company->fresh())->get(route('company.pending'))->assertSee('name="representative_name"', false)
            ->assertSee('name="authorization_proof"', false)->assertDontSee('name="company_name"', false);
        $this->post(route('application.resubmit'), ['representative_name' => 'Old Representative', 'mobile' => '09123456789'])
            ->assertSessionHasErrors(['application']);
        $this->post(route('application.resubmit'), ['representative_name' => 'Old Representative', 'mobile' => '09123456780'])
            ->assertSessionHasErrors(['authorization_proof']);
        $this->assertSame('returned', $company->fresh()->company_verification_status);
        $this->assertSame('09123456789', $company->fresh()->setup_answers['mobile']);
        $this->post(route('application.resubmit'), ['representative_name' => 'New Representative', 'mobile' => '09123456780'])
            ->assertSessionHasNoErrors();
        $this->assertSame($company->setup_answers['authorization_proof'], $company->fresh()->setup_answers['authorization_proof']);
        Storage::disk('local')->assertExists($company->setup_answers['authorization_proof']);
        $parts = EmployerApplication::parts($company->fresh());
        $this->assertSame('New Representative', $company->fresh()->name);
        $this->assertSame('changed', $parts['authorization_proof']['status']);
        foreach (['business_permit', 'sec_dti', 'bir', 'address'] as $key) {
            $this->assertSame('ok', $parts[$key]['status']);
        }
    }

    public function test_changed_company_details_recheck_the_documents_compared_with_them(): void
    {
        Storage::fake('local');
        $address = ['region' => '0300000000', 'area' => '0307700000', 'city' => '0307701000', 'barangay' => '0307701001', 'street' => 'New street'];
        $company = ['company_name' => 'New Company', 'industry' => 'retail'];
        foreach ([['address', $address, 'ok'], ['organization_name', $company, 'changed']] as [$reason, $changes, $authorization]) {
            $user = $this->company();
            $this->decide($user, 'return', ['bir' => ['reasons' => [$reason]]]);
            $this->actingAs($user->fresh())->post(route('application.resubmit'), $changes)->assertSessionHasNoErrors();
            $parts = EmployerApplication::parts($user->fresh());
            $this->assertSame($authorization, $parts['authorization_proof']['status']);
            foreach (['business_permit', 'sec_dti', 'bir'] as $document) {
                $this->assertSame('changed', $parts[$document]['status']);
            }
        }
    }

    public function test_new_file_alone_keeps_the_other_documents_verified(): void
    {
        Storage::fake('local');
        $company = $this->company();
        $this->decide($company, 'return', ['bir' => ['reasons' => ['unreadable']]]);
        $this->actingAs($company->fresh())->post(route('application.resubmit'), ['bir' => $this->pdf()])->assertSessionHasNoErrors();
        $this->assertSame(['authorization_proof' => 'ok', 'business_permit' => 'ok', 'sec_dti' => 'ok', 'bir' => 'changed'],
            array_map(fn ($part) => $part['status'], array_filter(EmployerApplication::parts($company->fresh()), fn ($part) => $part['document'])));
    }

    public function test_mismatched_document_can_be_replaced_without_changing_the_name(): void
    {
        Storage::fake('local');
        $company = $this->company();
        $this->decide($company, 'return', ['authorization_proof' => ['reasons' => ['person_name']]]);
        $this->actingAs($company->fresh())->post(route('application.resubmit'), ['representative_name' => 'Old Representative',
            'mobile' => '09123456789', 'authorization_proof' => $this->pdf()])->assertSessionHasNoErrors();
        $this->assertSame('pending', $company->fresh()->company_verification_status);
        $this->assertNotSame($company->setup_answers['authorization_proof'], $company->fresh()->setup_answers['authorization_proof']);
        $this->assertSame('ok', EmployerApplication::parts($company->fresh())['bir']['status']);
    }

    public function test_applicant_sees_the_same_order_and_only_their_own_documents(): void
    {
        Storage::fake('local');
        $company = $this->company();
        $permit = route('application.document', 'business_permit');
        $this->get($permit)->assertRedirect(route('login'));
        $this->decide($company, 'return', ['authorization_proof' => ['reasons' => ['person_name']]]);
        $this->actingAs($company->fresh())->get(route('company.pending'))->assertOk()
            ->assertSeeInOrder(['Company details', 'Sample Company', 'Address', 'Representative details', 'name="representative_name"',
                'Representative authorization', 'name="authorization_proof"', 'Company documents', 'src="'.$permit.'"', 'BIR registration'], false)
            ->assertSee('You don’t need to do both.');
        $this->get($permit)->assertOk()->assertHeader('Content-Type', 'application/pdf')->assertHeader('Content-Disposition', 'inline; filename=business_permit.pdf');
        $this->get(route('application.document', 'id_photo'))->assertNotFound();

        $other = User::factory()->create(['account_type' => 'company', 'company_verification_status' => 'pending',
            'setup_answers' => ['company_name' => 'Other Company', 'business_permit' => $company->setup_answers['business_permit']]]);
        $this->actingAs($other)->get($permit)->assertNotFound();
    }

    public function test_only_documents_have_review_choices(): void
    {
        Storage::fake('local');
        $company = $this->company();
        $this->actingAs(User::factory()->create(['is_admin' => true]))->get(route('admin.applications.show', $company))->assertOk()
            ->assertSeeInOrder(['Company details', 'Company name', 'Address', 'Representative details', 'Old Representative', 'Representative authorization', 'Company documents', 'Business permit', 'BIR registration'])
            ->assertSee('Representative name does not match the uploaded document')
            ->assertSee('items[bir][reasons][]', false)->assertDontSee('items[contact]', false)->assertDontSee('items[address]', false)
            ->assertDontSee('name="reason"', false);
    }

    public function test_job_seeker_can_track_and_correct_an_employer_application(): void
    {
        Storage::fake('local');
        $user = User::factory()->create(['name' => 'Seeker Name', 'account_type' => 'personal', 'employer_verification_status' => 'pending']);
        $path = "personal-verification/{$user->id}/id.png";
        Storage::disk('local')->put($path, 'photo');
        $user->forceFill(['setup_answers' => ['mode' => 'job_seeker', 'name' => 'Seeker Name', 'employer_name' => 'Seeker Name', 'mobile' => '09123456789',
            'owns_business' => 'no', 'industry' => null, 'region' => '1300000000', 'area' => '1381300000', 'barangay' => '1381300001',
            'id_photo' => $path, 'employer_submitted_at' => now()->toIso8601String()]])->save();
        $this->decide($user, 'return', ['id_photo' => ['reasons' => ['person_name', 'other'], 'other' => 'Use your full name.']])->assertSessionHasNoErrors();
        $this->actingAs($user->fresh())->get(route('jobseeker.dashboard'))->assertOk();
        $this->get(route('employer.setup'))->assertOk()->assertSee('Use your full name.')->assertSee('Back to Job Seeker');
        $this->post(route('application.resubmit'), ['name' => 'Seeker Name', 'mobile' => '09123456789'])->assertSessionHasErrors(['id_photo']);
        $review = $user->fresh()->application_review;
        $review['items']['id_photo'] = ['status' => 'ok', 'note' => null];
        $user->fresh()->forceFill(['application_review' => $review])->save();
        $this->actingAs($user->fresh())->post(route('application.resubmit'), ['name' => 'Seeker Name', 'mobile' => '09123456789', 'industry' => ''])
            ->assertSessionHasErrors(['application']);
        $this->assertSame('returned', $user->fresh()->employer_verification_status);
        $this->post(route('application.resubmit'), ['name' => 'Seeker Full Name', 'mobile' => '09123456789',
            'id_photo' => UploadedFile::fake()->image('id.png')])
            ->assertSessionHasNoErrors()->assertRedirect(route('employer.setup'));
        $this->assertSame('Seeker Full Name', $user->fresh()->employerNames()['name']);
        $this->assertSame('Seeker Name', $user->fresh()->name);
        $this->assertSame('pending', $user->fresh()->employer_verification_status);
        $this->actingAs(User::factory()->create(['account_type' => 'personal', 'setup_answers' => ['mode' => 'job_seeker']]))
            ->post(route('application.resubmit'))->assertForbidden();
    }
}
