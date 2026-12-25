<!-- resources/views/emails/patient-form.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .btn { background: #4CAF50; color: white; padding: 12px 24px; text-decoration: none; display: inline-block; border-radius: 4px; }
        .footer { margin-top: 30px; color: #666; font-size: 12px; }
        .header { background: #667eea; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { padding: 20px; border: 1px solid #e0e0e0; border-top: none; border-radius: 0 0 8px 8px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Health Assessment Form</h2>
        </div>
        <div class="content">
            <p>Dear {{ $patient->name }},</p>
            <p>Please fill out your health assessment form using the link below:</p>
            <p style="text-align: center;">
                <a href="{{ $link }}" class="btn">Fill Form</a>
            </p>
            <p><strong>Link:</strong> <a href="{{ $link }}">{{ $link }}</a></p>
            <p>This link will expire in <strong>7 days</strong>.</p>
            <p>If you have any questions, please contact your healthcare provider.</p>
            <hr>
            <p><strong>Sent by:</strong> {{ $user->name }}</p>
            <p><strong>Date:</strong> {{ now()->format('F d, Y') }}</p>
        </div>
        <div class="footer">
            <p>{{ config('app.name') }}</p>
            <p>This is an automated message, please do not reply.</p>
        </div>
    </div>
</body>
</html>