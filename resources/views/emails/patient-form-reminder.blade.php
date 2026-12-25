<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Patient Form Reminder</title>
</head>
<body>
    <h2>Health Form Reminder</h2>

    <p>Dear {{ $patient->name }},</p>

    <p>This is a reminder to complete your health assessment form.
       Please click the button below to access the form:</p>

    <p>
        <a href="{{ $link }}" class="btn">Complete Your Form</a>
    </p>

    <p>Thank you,<br>
    {{ config('app.name') }}</p>
</body>
</html>
