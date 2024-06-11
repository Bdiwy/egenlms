@php
    $system = system_details();
    $lang = $data['lang']; // 1: English, 2: Arabic, 3: French
@endphp
    <!DOCTYPE html>
<html lang="{{ $lang == '2' ? 'ar' : ($lang == '3' ? 'fr' : 'en') }}" dir="{{ $lang == '2' ? 'rtl' : 'ltr' }}" >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $lang == '2' ? 'تفاصيل الراتب للمعلم' : ($lang == '3' ? 'Détails de Salaire pour Enseignant' : 'Salary Teacher') }}</title>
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
        <h2>{{ $lang == '2' ? 'تفاصيل الراتب للمعلم' : ($lang == '3' ? 'Détails de Salaire pour Enseignant' : 'Salary Teacher') }}</h2>
    </div>

    <p>{{ $lang == '2' ? 'عزيزي' : ($lang == '3' ? 'Cher' : 'Dear') }}</p>

    <p>{{ $lang == '2' ? 'نأمل أن تصلك هذه الرسالة وأنت بخير. هذا تذكير ودي لصفك القادم مع' : ($lang == '3' ? 'Nous espérons que cet email vous trouve bien. Ceci est un rappel amical pour votre prochain cours avec' : 'We hope this email finds you well. This is a friendly reminder for your upcoming class with') }} <a href="https://{{strtolower(str_replace(' ', '', $system->company_name))}}.com">{{$system->company_name}}</a>.</p>

    <h3>{{ $lang == '2' ? 'تفاصيل الراتب' : ($lang == '3' ? 'Détails de Salaire' : 'Salary Details') }}:</h3>
    <ul>
        <li><strong>{{ $lang == '2' ? 'التفاصيل' : ($lang == '3' ? 'Détails' : 'Details') }}:</strong> {!! $data['message'] !!}</li>
    </ul>

    <p>{{ $lang == '2' ? 'إذا كان لديك أي أسئلة أو استفسارات، فلا تتردد في' : ($lang == '3' ? 'Si vous avez des questions ou des préoccupations, n\'hésitez pas à' : 'If you have any questions or concerns, please feel free to') }} <a href="https://web.whatsapp.com/send/?phone={{$system->whatsapp}}" class="contact-link">{{ $lang == '2' ? 'الاتصال بنا' : ($lang == '3' ? 'nous contacter' : 'contact us')}}</a>.</p>

    <p>{{ $lang == '2' ? 'نتطلع إلى حضورك في الصف. نتمنى لك تعلمًا سعيدًا!' : ($lang == '3' ? 'Nous avons hâte de vous voir en classe. Bon apprentissage !' : 'We look forward to having you in the class. Happy learning!') }}</p>

    <p class="company-info">{{ $lang == '2' ? 'شكرًا لك' : ($lang == '3' ? 'Merci' : 'Thank you')}},<br>

        <a href="{{$system->domain}}" class="contact-link">{{$system->company_name}}</a><br>
        Email: <a href="mailto:{{$system->email_info}}" class="contact-link">{{$system->email_info}}</a><br>
        Phone: {{$system->phone}}<br>
        WhatsApp: {{$system->whatsapp}}</p>

    <div class="footer">
        <p>
            @if ($lang == '2')
                تابعنا على
                <a href="{{$system->facebook_link}}" target="_blank">فيسبوك</a> |
                <a href="{{$system->twitter_link}}" target="_blank">تويتر</a>
            @elseif ($lang == '3')
                Suivez-nous sur
                <a href="{{$system->facebook_link}}" target="_blank">Facebook</a> |
                <a href="{{$system->twitter_link}}" target="_blank">Twitter</a>
            @else
                Follow us on
                <a href="{{$system->facebook_link}}" target="_blank">Facebook</a> |
                <a href="{{$system->twitter_link}}" target="_blank">Twitter</a>
            @endif
        </p>
        <p>
            @if ($lang == '2')
                &copy; {{date('Y')}} {{$system->company_name}}. جميع الحقوق محفوظة.
            @elseif ($lang == '3')
                &copy; {{date('Y')}} {{$system->company_name}}. Tous droits réservés.
            @else
                &copy; {{date('Y')}} {{$system->company_name}}. All rights reserved.
            @endif
        </p>
    </div>
</div>
</body>
</html>
