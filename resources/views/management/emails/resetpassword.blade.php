@php
    $system = system_details();
    $companyName = $system->company_name;
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $companyName }} | Password Reset</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .header {
            text-align: center;
        }

        .logo {
            max-width: 100px;
            margin-bottom: 20px;
        }

        .reset-container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #ffffff;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        h2 {
            color: #333;
        }

        p {
            color: #555;
            margin-bottom: 20px;
        }

        a {
            background-color: #4caf50;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }

        a:hover {
            background-color: #45a049;
        }
    </style>
</head>

<body>
    <div class="reset-container">
        <div class="header">
            <img src="{{ asset('storage/' . $system->logo) }}" alt="Company Logo" class="logo">
        </div>
        <h3>
            <span>Hi </span>{{ $data['name'] }},
        </h3>
        <p>You recently requested to reset the password for your {{ $companyName }} account. Click the button
            below to proceed.</p>
        <br>
        <div style="text-align: center;"><a href="{{ $data['link'] }}" target="_blank">Reset
                Password</a></div>
        <br>
        <p>
            If you did not request a password reset, please ignore this email or reply to let us know. This password
            reset link is only valid for the next 5 minutes.
            <br><br>Thanks, {{ $companyName }}'s support team
        </p>

        <p>&copy; {{ date('Y') }} {{ $system->company_name }}. All rights reserved.</p>
    </div>

</body>

</html>
