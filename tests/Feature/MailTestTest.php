<?php

use App\Mail\TestMail;
use App\Models\User;
use App\Notifications\WelcomeToServiceNotification;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

test('the mail test page loads', function () {
    $this->get(route('mail-test.index'))
        ->assertOk()
        ->assertSee('Mail &amp; Notification Test', false);
});

test('a welcome notification is sent to a new user', function () {
    Notification::fake();

    $this->post(route('mail-test.store'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'type' => 'notification',
    ])->assertRedirect()->assertSessionHas('status');

    $user = User::where('email', 'test@example.com')->firstOrFail();

    Notification::assertSentTo($user, WelcomeToServiceNotification::class, function ($notification, array $channels) {
        return $channels === ['mail', 'database'];
    });
});

test('the welcome notification is saved to the database', function () {
    Mail::fake();

    $this->post(route('mail-test.store'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'type' => 'notification',
    ]);

    $user = User::where('email', 'test@example.com')->firstOrFail();

    expect($user->notifications)->toHaveCount(1)
        ->and($user->notifications->first()->data['title'])->toContain('Welcome');
});

test('a plain test email is sent without creating a user', function () {
    Mail::fake();

    $this->post(route('mail-test.store'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'type' => 'mail',
    ])->assertRedirect()->assertSessionHas('status');

    Mail::assertSent(TestMail::class, fn (TestMail $mail) => $mail->hasTo('test@example.com'));
    expect(User::count())->toBe(0);
});

test('sending requires the access key when one is set', function () {
    Mail::fake();
    config(['services.mail_test.key' => 'secret-key']);

    $this->post(route('mail-test.store'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'type' => 'mail',
        'access_key' => 'wrong-key',
    ])->assertForbidden();

    $this->post(route('mail-test.store'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'type' => 'mail',
        'access_key' => 'secret-key',
    ])->assertRedirect();

    Mail::assertSent(TestMail::class, 1);
});

test('sending is blocked in production when no access key is set', function () {
    Mail::fake();
    config(['services.mail_test.key' => null]);
    app()->detectEnvironment(fn () => 'production');
    $this->withoutMiddleware(PreventRequestForgery::class);

    $this->post(route('mail-test.store'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'type' => 'mail',
    ])->assertForbidden();

    Mail::assertNothingSent();
});
