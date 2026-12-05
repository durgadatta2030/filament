<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendMailTestRequest;
use App\Mail\TestMail;
use App\Models\User;
use App\Notifications\WelcomeToServiceNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class MailTestController extends Controller
{
    /**
     * Show the mail test form, the current mail settings and recent notifications.
     */
    public function index(): View
    {
        return view('mail-test', [
            'mailer' => config('mail.default'),
            'fromAddress' => config('mail.from.address'),
            'fromName' => config('mail.from.name'),
            'requiresKey' => filled(config('services.mail_test.key')),
            'recentNotifications' => DatabaseNotification::query()
                ->with('notifiable')
                ->latest()
                ->limit(10)
                ->get(),
        ]);
    }

    /**
     * Send either a plain test email or the welcome notification to a user.
     */
    public function store(SendMailTestRequest $request): RedirectResponse
    {
        $name = $request->string('name')->toString();
        $email = $request->string('email')->toString();

        try {
            if ($request->input('type') === 'notification') {
                $user = User::firstOrCreate(
                    ['email' => $email],
                    ['name' => $name, 'password' => Str::random(40)],
                );

                $user->notify(new WelcomeToServiceNotification);

                $status = "Notification sent to {$email} (by mail and saved to the database).";
            } else {
                Mail::to($email)->send(new TestMail($name));

                $status = "Test email sent to {$email}.";
            }
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput($request->except('access_key'))
                ->with('error', 'Sending failed: '.$exception->getMessage());
        }

        return back()->with('status', $status.' Mailer used: '.config('mail.default').'.');
    }
}
