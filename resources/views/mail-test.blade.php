<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mail &amp; Notification Test · {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, -apple-system, "Segoe UI", sans-serif; background: #f4f4f5; color: #18181b; }
        main { max-width: 720px; margin: 0 auto; padding: 40px 20px; }
        h1 { font-size: 1.6rem; margin: 0 0 4px; }
        h2 { font-size: 1.1rem; margin: 0 0 12px; }
        p.lead { color: #52525b; margin: 0 0 24px; }
        .card { background: #fff; border: 1px solid #e4e4e7; border-radius: 10px; padding: 20px; margin-bottom: 20px; }
        dl { display: grid; grid-template-columns: 140px 1fr; gap: 6px 12px; margin: 0; }
        dt { color: #71717a; }
        dd { margin: 0; font-family: ui-monospace, monospace; }
        label { display: block; font-weight: 600; margin: 14px 0 6px; }
        input[type=text], input[type=email], input[type=password] { width: 100%; padding: 10px 12px; border: 1px solid #d4d4d8; border-radius: 6px; font-size: 1rem; }
        .choices label { font-weight: 400; display: flex; gap: 8px; align-items: flex-start; margin: 8px 0; }
        .choices small { color: #71717a; display: block; }
        button { margin-top: 18px; background: #d97706; color: #fff; border: 0; border-radius: 6px; padding: 11px 20px; font-size: 1rem; font-weight: 600; cursor: pointer; }
        button:hover { background: #b45309; }
        .alert { padding: 12px 14px; border-radius: 8px; margin-bottom: 20px; }
        .alert.success { background: #dcfce7; color: #166534; }
        .alert.error { background: #fee2e2; color: #991b1b; word-break: break-word; }
        .field-error { color: #b91c1c; font-size: .9rem; margin-top: 4px; }
        .warn { color: #92400e; background: #fef3c7; padding: 8px 10px; border-radius: 6px; margin-top: 12px; font-size: .92rem; }
        table { width: 100%; border-collapse: collapse; font-size: .93rem; }
        th, td { text-align: left; padding: 8px 6px; border-bottom: 1px solid #f4f4f5; vertical-align: top; }
        th { color: #71717a; font-weight: 500; }
        .muted { color: #71717a; }
    </style>
</head>
<body>
<main>
    <h1>Mail &amp; Notification Test</h1>
    <p class="lead">Send a test email or a welcome notification to check that mail works on this deployment.</p>

    @if (session('status'))
        <div class="alert success">{{ session('status') }}</div>
    @endif

    @if (session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    <section class="card">
        <h2>Current mail settings</h2>
        <dl>
            <dt>Mailer</dt><dd>{{ $mailer }}</dd>
            <dt>From address</dt><dd>{{ $fromAddress }}</dd>
            <dt>From name</dt><dd>{{ $fromName }}</dd>
        </dl>
        @if ($mailer === 'log')
            <p class="warn">The mailer is <strong>log</strong>: emails are written to the log file and not really sent. Set <code>MAIL_MAILER=resend</code> to send real emails.</p>
        @endif
    </section>

    <section class="card">
        <h2>Send a test</h2>
        <form method="POST" action="{{ route('mail-test.store') }}">
            @csrf

            <label for="name">Recipient name</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="100">
            @error('name') <div class="field-error">{{ $message }}</div> @enderror

            <label for="email">Recipient email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required>
            @error('email') <div class="field-error">{{ $message }}</div> @enderror

            <label>What to send</label>
            <div class="choices">
                <label>
                    <input type="radio" name="type" value="notification" @checked(old('type', 'notification') === 'notification')>
                    <span>Welcome notification
                        <small>Creates the user if needed, emails them and saves the notification to the database.</small>
                    </span>
                </label>
                <label>
                    <input type="radio" name="type" value="mail" @checked(old('type') === 'mail')>
                    <span>Plain test email
                        <small>Sends one email to the address. No user is created.</small>
                    </span>
                </label>
            </div>
            @error('type') <div class="field-error">{{ $message }}</div> @enderror

            @if ($requiresKey)
                <label for="access_key">Access key</label>
                <input id="access_key" name="access_key" type="password" autocomplete="off" required>
            @endif

            <button type="submit">Send</button>
        </form>
    </section>

    <section class="card">
        <h2>Recent notifications (database)</h2>
        @if ($recentNotifications->isEmpty())
            <p class="muted">No notifications have been sent yet.</p>
        @else
            <table>
                <thead>
                    <tr><th>User</th><th>Message</th><th>Sent</th></tr>
                </thead>
                <tbody>
                    @foreach ($recentNotifications as $notification)
                        <tr>
                            <td>{{ $notification->notifiable?->name }}<br><span class="muted">{{ $notification->notifiable?->email }}</span></td>
                            <td>{{ $notification->data['message'] ?? '' }}</td>
                            <td class="muted">{{ $notification->created_at->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>
</main>
</body>
</html>
