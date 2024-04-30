@php
    $system = system_details();
@endphp
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Reminder</title>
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

        ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        li {
            margin-bottom: 10px;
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
        <h2>Class Update</h2>
    </div>

    <p>Dear</p>

    <p>We hope this email finds you well. This is a friendly reminder for your upcoming class with <a
            href="https://{{strtolower(str_replace(' ', '', $system->company_name))}}.com">{{$system->company_name}}</a>.
    </p>

    <ul>

        <li>{!! $emailData['message']!!}</li>
        <li><strong>Parent Name:</strong> {{$emailData['parentName']}}</li>
        <li><strong>Student Name:</strong> {{$emailData['studentName']}}</li>
        <li><strong>Teacher Name:</strong> {{$emailData['teacherName']}}</li>
    </ul>
    <a href="{{env('APP_URL')}}/teacher/signin" class="login">Login</a>
    <p>If you have any questions or concerns, please feel free to <a
            href="https://web.whatsapp.com/send/?phone={{$system->whatsapp}}" class="contact-link">contact us</a>.</p>
    <p class="company-info">Thank you,<br>

        <a href="https://{{strtolower(str_replace(' ', '', $system->company_name))}}.com"
           class="contact-link">{{$system->company_name}}.com</a><br>
        Email: <a href="mailto:{{$system->email_info}}" class="contact-link">{{$system->email_info}}</a><br>
        Phone: +{{$system->phone}}<br>
        WhatsApp: +{{$system->whatsapp}}</p>

    <div class="footer">
        <p>Follow us on <a href="{{$system->facebook_link}}" target="_blank">Facebook</a> | <a
                href="{{$system->twitter_link}}" target="_blank">Twitter</a></p>
        <p>&copy; {{date('Y')}} {{$system->company_name}}. All rights reserved.</p>
    </div>
</div>
</body>
</html>
