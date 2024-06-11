@php
    $system = system_details();
    $lang = $data['lang']; // تأكد من تمرير هذا المتغير من وحدة التحكم
@endphp

    <!DOCTYPE html>
<html lang="{{ $lang == '2' ? 'ar' : ($lang == '3' ? 'fr' : 'en') }}" dir="{{ $lang == '2' ? 'rtl' : 'ltr' }}" >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @if ($lang == '2')
            حالة العائلة
        @elseif ($lang == '3')
            Statut de la famille
        @else
            Family Status
        @endif
    </title>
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
        <h2>
            @if ($lang == '2')
                حالة العائلة
            @elseif ($lang == '3')
                Statut de la famille
            @else
                Family Status
            @endif
        </h2>
    </div>

    <p>
        @if ($lang == '2')
            عزيزي
        @elseif ($lang == '3')
            Cher
        @else
            Dear
        @endif
    </p>

    <p>
        @if ($lang == '2')
            نأمل أن تكون هذه الرسالة الإلكترونية قد وصلتك وأنت بخير. هذا تذكير ودّي لفصلك القادم مع
            <a href="https://{{strtolower(str_replace(' ', '', $system->company_name))}}.com">{{$system->company_name}}</a>.
        @elseif ($lang == '3')
            Nous espérons que cet e-mail vous trouve bien. Ceci est un rappel amical pour votre prochain cours avec
            <a href="https://{{strtolower(str_replace(' ', '', $system->company_name))}}.com">{{$system->company_name}}</a>.
        @else
            We hope this email finds you well. This is a friendly reminder for your upcoming class with
            <a href="https://{{strtolower(str_replace(' ', '', $system->company_name))}}.com">{{$system->company_name}}</a>.
        @endif
    </p>

    <h3>
        @if ($lang == '2')
            حالة العائلة:
        @elseif ($lang == '3')
            Statut de la famille:
        @else
            Family Status:
        @endif
    </h3>
    <ul>
        <li>
            @if ($lang == '2')
                <strong>اسم الوالد:</strong> {{$data['parentName']}}
            @elseif ($lang == '3')
                <strong>Nom du parent:</strong> {{$data['parentName']}}
            @else
                <strong>Parent Name:</strong> {{$data['parentName']}}
            @endif
        </li>
        <li>
            @if ($lang == '2')
                <strong>التفاصيل:</strong> {{$data['message']}}
            @elseif ($lang == '3')
                <strong>Détails:</strong> {{$data['message']}}
            @else
                <strong>Details:</strong> {{$data['message']}}
            @endif
        </li>
    </ul>

    <p>
        @if ($lang == '2')
            إذا كانت لديك أي أسئلة أو استفسارات، يرجى
            <a href="https://web.whatsapp.com/send/?phone={{$system->whatsapp}}" class="contact-link">الاتصال بنا</a>.
        @elseif ($lang == '3')
            Si vous avez des questions ou des préoccupations, n'hésitez pas à
            <a href="https://web.whatsapp.com/send/?phone={{$system->whatsapp}}" class="contact-link">nous contacter</a>.
        @else
            If you have any questions or concerns, please feel free to
            <a href="https://web.whatsapp.com/send/?phone={{$system->whatsapp}}" class="contact-link">contact us</a>.
        @endif
    </p>

    <p>
        @if ($lang == '2')
            نتطلع إلى حضورك في الفصل. نتمنى لك تعلمًا سعيدًا!
        @elseif ($lang == '3')
            Nous avons hâte de vous voir en classe. Bon apprentissage!
        @else
            We look forward to having you in the class. Happy learning!
        @endif
    </p>

    <p class="company-info">
        @if ($lang == '2')
        <p class="company-info">شكراً لك،<br>
            <a href="{{ $system->domain }}" class="contact-link">{{ $system->company_name }}</a><br>
            البريد الإلكتروني: <a href="mailto:{{ $system->email_info }}" class="contact-link">{{ $system->email_info }}</a><br>
            الهاتف: {{ $system->phone }}<br>
            الواتساب: {{ $system->whatsapp }}</p>
        @elseif ($lang == '3')
        <p class="company-info">Merci,<br>
            <a href="{{ $system->domain }}" class="contact-link">{{ $system->company_name }}</a><br>
            Email: <a href="mailto:{{ $system->email_info }}" class="contact-link">{{ $system->email_info }}</a><br>
            Téléphone: {{ $system->phone }}<br>
            WhatsApp: {{ $system->whatsapp }}</p>
        @else

        <p class="company-info">Thank you,<br>
            <a href="{{ $system->domain }}" class="contact-link">{{ $system->company_name }}</a><br>
            Email: <a href="mailto:{{ $system->email_info }}" class="contact-link">{{ $system->email_info }}</a><br>
            Phone: {{ $system->phone }}<br>
            WhatsApp: {{ $system->whatsapp }}</p>
        @endif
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
