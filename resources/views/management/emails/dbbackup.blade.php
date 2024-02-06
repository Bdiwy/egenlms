@php
    $system = system_details();
@endphp
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Database Backup</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: #ffffff;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .header {
            text-align: center;
        }

        .logo {
            max-width: 100px;
            margin-bottom: 20px;
        }

        h2 {
            color: #007BFF;
        }

        p {
            color: #333333;
            line-height: 1.6;
        }

        .button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007BFF;
            color: #ffffff;
            text-decoration: none;
            text-align: center;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .button:hover {
            background-color: #0056b3;
        }

        .contact-link {
            color: #007BFF;
            text-decoration: none;
        }

        .note {
            margin-top: 20px;
            font-style: italic;
            color: #888888;
        }

        .company-info {
            color: #333333;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            color: #888888;
        }

        .footer a {
            color: #007BFF;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <img src="{{asset('storage/'.$system->logo)}}" alt="Company Logo" class="logo">
        <h2>New Database Backup</h2>
    </div>

    <p>Dear Admins,</p>

    <p>We are pleased to inform you that a new database backup has been created successfully. This backup ensures the safety and security of our data.</p>

    <p>You can download the backup file by clicking the attachment file:</p>

    <p>Thank you for your attention to this matter.</p>

    <p class="company-info">Thank you,<br>
        <strong>Egensolve Team</strong><br>

        <a href="https://egensolve.com" target="_blank" class="contact-link">egensolve.com</a><br>
        Phone: <a href="https://web.whatsapp.com/send/?phone=201153198183" class="contact-link">+201153198183</a></p>

    <div class="footer">
        <p>&copy; {{date('Y')}} {{$system->company_name}}. All rights reserved.</p>
    </div>
</div>
</body>
</html>
