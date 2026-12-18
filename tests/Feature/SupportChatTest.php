<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\TrainingProgram;
use App\Models\User;
use App\Services\Support\SupportChat;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SupportChatTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guest_receives_workflow_reply_from_gemini(): void
    {
        $this->fakeGemini('Create an account, then complete the 4-step enrollment wizard.');
        config(['services.gemini.api_key' => 'test-gemini-key']);

        $this->postJson(route('support.chat'), [
            'message' => 'How do I enroll?',
        ])
            ->assertOk()
            ->assertJsonPath('reply', 'Create an account, then complete the 4-step enrollment wizard.');

        Http::assertSent(function (Request $request): bool {
            return str_contains($request->url(), 'generativelanguage.googleapis.com')
                && str_contains($request->url(), 'gemini-2.0-flash:generateContent');
        });
    }

    public function test_applicant_receives_workflow_reply_from_gemini(): void
    {
        $this->fakeGemini('Your application is under review.');
        config(['services.gemini.api_key' => 'test-gemini-key']);
        $applicant = User::factory()->create();

        $this->actingAs($applicant)
            ->postJson(route('support.chat'), [
                'message' => 'What is my enrollment status?',
            ])
            ->assertOk()
            ->assertJsonPath('reply', 'Your application is under review.');

        Http::assertSentCount(1);
    }

    public function test_admin_receives_workflow_reply_from_gemini(): void
    {
        $this->fakeGemini('Open the enrollment and set the status to approved.');
        config(['services.gemini.api_key' => 'test-gemini-key']);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->postJson(route('support.chat'), [
                'message' => 'How do I approve an enrollment?',
            ])
            ->assertOk()
            ->assertJsonPath('reply', 'Open the enrollment and set the status to approved.');

        Http::assertSentCount(1);
    }

    public function test_empty_message_returns_422_with_required_message(): void
    {
        Http::preventStrayRequests();

        $this->postJson(route('support.chat'), [
            'message' => '',
        ])
            ->assertUnprocessable()
            ->assertInvalid([
                'message' => 'Please enter a question about the TechTalk system.',
            ]);

        Http::assertNothingSent();
    }

    public function test_too_long_message_returns_422_with_max_message(): void
    {
        Http::preventStrayRequests();

        $this->postJson(route('support.chat'), [
            'message' => str_repeat('a', 501),
        ])
            ->assertUnprocessable()
            ->assertInvalid([
                'message' => 'Please keep your question to 500 characters or less.',
            ]);

        Http::assertNothingSent();
    }

    public function test_off_topic_question_is_refused_without_calling_gemini(): void
    {
        Http::preventStrayRequests();
        config(['services.gemini.api_key' => 'test-gemini-key']);

        $response = $this->postJson(route('support.chat'), [
            'message' => 'ano ang capital ng France',
        ]);

        $response->assertOk();
        $this->assertSame(
            'Makakatulong lang ako sa public TechTalk website: home, training, how to enroll, tools, achievements, contact, branches, register, at login. Mag-login muna kung applicant o admin ka para sa dashboard questions. Hindi ako makakasagot sa off-topic na tanong.',
            $response->json('reply'),
        );

        Http::assertNothingSent();
    }

    public function test_missing_api_key_returns_fallback_reply_without_calling_gemini(): void
    {
        Http::preventStrayRequests();
        config(['services.gemini.api_key' => '']);

        $response = $this->postJson(route('support.chat'), [
            'message' => 'How do I enroll?',
        ]);

        $response->assertOk();
        $this->assertSame(
            'Enrollment on the public website works like this: create an account, complete the 4-step wizard (personal info, training info, GCash payment, review), then wait for verification. The full guide is on the How to Enroll page.',
            $response->json('reply'),
        );

        Http::assertNothingSent();
    }

    public function test_gemini_failure_returns_user_friendly_reply(): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response(['error' => 'unavailable'], 500),
        ]);
        config(['services.gemini.api_key' => 'test-gemini-key']);

        $response = $this->postJson(route('support.chat'), [
            'message' => 'How does GCash payment work?',
        ]);

        $response->assertOk();
        $this->assertSame(
            'AI support is unavailable right now. Please try again later, or check the How to Enroll and Contact pages for help.',
            $response->json('reply'),
        );
    }

    public function test_applicant_prompt_includes_own_status_and_omits_other_applicants(): void
    {
        $this->fakeGemini('Wait for admin review.');
        config(['services.gemini.api_key' => 'test-gemini-key']);

        $applicant = User::factory()->create();
        $ownProgram = TrainingProgram::factory()->create(['title' => 'Own Applicant Program']);
        Enrollment::factory()->underReview()->for($applicant)->create([
            'training_program_id' => $ownProgram->id,
        ]);

        $otherApplicant = User::factory()->create();
        $otherProgram = TrainingProgram::factory()->create(['title' => 'Secret Other Program XYZ']);
        Enrollment::factory()->approved()->for($otherApplicant)->create([
            'training_program_id' => $otherProgram->id,
        ]);

        $this->actingAs($applicant)
            ->postJson(route('support.chat'), [
                'message' => 'What is my next step?',
            ])
            ->assertOk();

        Http::assertSent(function (Request $request): bool {
            $payload = json_encode($request->data());

            return is_string($payload)
                && str_contains($payload, 'under_review')
                && str_contains($payload, 'Own Applicant Program')
                && ! str_contains($payload, 'Secret Other Program XYZ')
                && ! str_contains($payload, 'Payment Verification: verify or reject a pending payment');
        });
    }

    public function test_public_layout_includes_support_chat_widget(): void
    {
        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('data-support-chat', false)
            ->assertSee('TechTalk Support', false)
            ->assertSee('Public website only', false)
            ->assertSee('Where are the TechTalk branches?', false)
            ->assertDontSee('How do I approve an enrollment?', false);
    }

    public function test_auth_layout_includes_support_chat_widget(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('data-support-chat', false)
            ->assertSee('TechTalk Support', false)
            ->assertSee('Public website only', false);
    }

    public function test_applicant_portal_includes_support_chat_widget(): void
    {
        $applicant = User::factory()->create();

        $this->actingAs($applicant)
            ->get(route('applicant.dashboard'))
            ->assertOk()
            ->assertSee('data-support-chat', false)
            ->assertSee('TechTalk Support', false)
            ->assertSee('Website and applicant portal', false)
            ->assertSee('What is my next step?', false)
            ->assertDontSee('How do I approve an enrollment?', false);
    }

    public function test_admin_console_includes_support_chat_widget(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('data-support-chat', false)
            ->assertSee('TechTalk Support', false)
            ->assertSee('Website and admin console', false)
            ->assertSee('How do I approve an enrollment?', false);
    }

    public function test_successful_reply_is_stored_in_the_session(): void
    {
        $this->fakeGemini('Complete the 4-step enrollment wizard.');
        config(['services.gemini.api_key' => 'test-gemini-key']);

        $this->postJson(route('support.chat'), [
            'message' => 'How do I enroll?',
        ])->assertOk();

        $this->assertSame([
            ['role' => 'user', 'content' => 'How do I enroll?'],
            ['role' => 'assistant', 'content' => 'Complete the 4-step enrollment wizard.'],
        ], session(SupportChat::SESSION_KEY.':guest'));
    }

    public function test_guest_admin_question_is_refused_without_calling_gemini(): void
    {
        Http::preventStrayRequests();
        config(['services.gemini.api_key' => 'test-gemini-key']);

        $response = $this->postJson(route('support.chat'), [
            'message' => 'How do I approve an enrollment?',
        ]);

        $response->assertOk();
        $this->assertSame(
            'I can only help with the public TechTalk website: home, training, how to enroll, tools, achievements, contact, branches, registration, and login. Sign in if you need applicant or admin dashboard help. I cannot answer off-topic questions.',
            $response->json('reply'),
        );

        Http::assertNothingSent();
    }

    public function test_guest_applicant_portal_question_is_refused_without_calling_gemini(): void
    {
        Http::preventStrayRequests();
        config(['services.gemini.api_key' => 'test-gemini-key']);

        $response = $this->postJson(route('support.chat'), [
            'message' => 'When can I download my certificate?',
        ]);

        $response->assertOk();
        $this->assertSame(
            'I can only help with the public TechTalk website: home, training, how to enroll, tools, achievements, contact, branches, registration, and login. Sign in if you need applicant or admin dashboard help. I cannot answer off-topic questions.',
            $response->json('reply'),
        );

        Http::assertNothingSent();
    }

    public function test_applicant_admin_question_is_refused_without_calling_gemini(): void
    {
        Http::preventStrayRequests();
        config(['services.gemini.api_key' => 'test-gemini-key']);
        $applicant = User::factory()->create();

        $response = $this->actingAs($applicant)
            ->postJson(route('support.chat'), [
                'message' => 'How do I approve an enrollment?',
            ]);

        $response->assertOk();
        $this->assertSame(
            'I can only help with the public TechTalk website and your applicant portal: enrollment, GCash payment, status, schedule, certificates, and account. Admin console steps are outside your account. Try asking for your next application step.',
            $response->json('reply'),
        );

        Http::assertNothingSent();
    }

    public function test_applicant_can_ask_public_and_portal_questions(): void
    {
        $this->fakeGemini('Submit the remaining GCash balance from Payments.');
        config(['services.gemini.api_key' => 'test-gemini-key']);
        $applicant = User::factory()->create();

        $this->actingAs($applicant)
            ->postJson(route('support.chat'), [
                'message' => 'How do I enroll?',
            ])
            ->assertOk()
            ->assertJsonPath('reply', 'Submit the remaining GCash balance from Payments.');

        Http::assertSentCount(1);
    }

    public function test_admin_can_ask_public_website_question(): void
    {
        $this->fakeGemini('Create an account, then complete the 4-step enrollment wizard.');
        config(['services.gemini.api_key' => 'test-gemini-key']);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->postJson(route('support.chat'), [
                'message' => 'How do I enroll?',
            ])
            ->assertOk()
            ->assertJsonPath('reply', 'Create an account, then complete the 4-step enrollment wizard.');

        Http::assertSentCount(1);
    }

    public function test_guest_prompt_excludes_applicant_and_admin_knowledge(): void
    {
        $this->fakeGemini('Create an account first.');
        config(['services.gemini.api_key' => 'test-gemini-key']);

        $this->postJson(route('support.chat'), [
            'message' => 'How do I enroll?',
        ])->assertOk();

        Http::assertSent(function (Request $request): bool {
            $payload = json_encode($request->data());

            return is_string($payload)
                && str_contains($payload, 'How to Enroll')
                && ! str_contains($payload, 'wizard_steps')
                && ! str_contains($payload, 'Payment Verification: verify or reject a pending payment');
        });
    }

    public function test_admin_prompt_includes_admin_console_knowledge(): void
    {
        $this->fakeGemini('Open Payment Verification.');
        config(['services.gemini.api_key' => 'test-gemini-key']);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->postJson(route('support.chat'), [
                'message' => 'How do I verify a GCash payment?',
            ])
            ->assertOk();

        Http::assertSent(function (Request $request): bool {
            $payload = json_encode($request->data());

            return is_string($payload)
                && str_contains($payload, 'Payment Verification: verify or reject a pending payment')
                && str_contains($payload, 'How to Enroll');
        });
    }

    public function test_guest_is_rate_limited_after_eight_chat_requests(): void
    {
        Http::preventStrayRequests();
        config(['services.gemini.api_key' => '']);

        for ($attempt = 1; $attempt <= 8; $attempt++) {
            $this->postJson(route('support.chat'), [
                'message' => 'How do I enroll?',
            ])->assertOk();
        }

        $this->postJson(route('support.chat'), [
            'message' => 'How do I enroll?',
        ])->assertTooManyRequests();
    }

    private function fakeGemini(string $reply): void
    {
        Http::preventStrayRequests();
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => $reply],
                            ],
                        ],
                    ],
                ],
            ]),
        ]);
    }
}
