@php
    $system = system_details();
    $lang = $data['lang']; // 1: English, 2: Arabic, 3: French
@endphp
    <!DOCTYPE html>
<html lang="{{ $lang == '2' ? 'ar' : ($lang == '3' ? 'fr' : 'en') }}" dir="{{ $lang == '2' ? 'rtl' : 'ltr' }}" >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $lang == '2' ? 'الانتهاء من الدورة' : ($lang == '3' ? 'Fin du Cours' : 'Course Complete') }}</title>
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
        <img src="{{asset('storage/'.$system->logo)}}" alt="{{ $lang == '2' ? 'شعار الشركة' : ($lang == '3' ? 'Logo de l\'entreprise' : 'Company Logo') }}" class="logo">
        <h2>{{ $lang == '2' ? 'الانتهاء من الدورة' : ($lang == '3' ? 'Fin du Cours' : 'Course Complete') }}</h2>
    </div>

    <p>{{ $lang == '2' ? 'عزيزي الإدارة' : ($lang == '3' ? 'Chère Direction' : 'Dear Management') }}</p>

    <p>{{ $lang == '2' ? 'نأمل أن تصلك هذه الرسالة وأنت بخير.' : ($lang == '3' ? 'Nous espérons que cet email vous trouve bien.' : 'We hope this email finds you well.') }}</p>
    <ul>
        <li><strong>{{ $lang == '2' ? 'التفاصيل' : ($lang == '3' ? 'Détails' : 'Details') }}:</strong> {!! $data['message'] !!}</li>
    </ul>
    <p class="company-info">{{ $lang == '2' ? 'شكرًا لك' : ($lang == '3' ? 'Merci' : 'Thank you')}},<br>

        <a href="{{$system->domain}}" class="contact-link">{{$system->company_name}}</a><br>
        {{ $lang == '2' ? 'البريد الإلكتروني' : ($lang == '3' ? 'Email' : 'Email')}} : <a href="mailto:{{$system->email_info}}" class="contact-link">{{$system->email_info}}</a><br>
        {{ $lang == '2' ? 'الهاتف' : ($lang == '3' ? 'Téléphone' : 'Phone')}} : {{$system->phone}}<br>
        {{ $lang == '2' ? 'الواتساب' : ($lang == '3' ? 'WhatsApp' : 'WhatsApp')}} : {{$system->whatsapp}}</p>

    <div class="footer">
        <p>{{ $lang == '2' ? 'تابعنا على' : ($lang == '3' ? 'Suivez-nous sur' : 'Follow us on')}} <a href="{{$system->facebook_link}}" target="_blank">Facebook</a> | <a href="{{$system->twitter_link}}" target="_blank">Twitter</a></p>
        <p>&copy; {{date('Y')}} {{$system->company_name}}. {{ $lang == '2' ? 'جميع الحقوق محفوظة' : ($lang == '3' ? 'Tous droits réservés' : 'All rights reserved')}}</p>
    </div>
</div>
</body>
</html>
