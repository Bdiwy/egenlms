@php
    $system = system_details();
    $lang = $data['lang']; // 1: English, 2: Arabic, 3: French
@endphp
    <!DOCTYPE html>
<html lang="{{ $lang == '2' ? 'ar' : ($lang == '3' ? 'fr' : 'en') }}" dir="{{ $lang == '2' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $lang == '2' ? 'تذكير بالصف' : ($lang == '3' ? 'Rappel de cours' : 'Class Reminder') }}</title>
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
        <img src="{{ asset('storage/' . $system->logo) }}" alt="Company Logo" class="logo">
        <h2>{{ $lang == '2' ? 'تذكير بالصف' : ($lang == '3' ? 'Rappel de cours' : 'Class Reminder') }}</h2>
    </div>

    @if($lang == '2')
        <p>عزيزي/عزيزتي {{$data['parentName']}},</p>
        <p>نأمل أن تكون بخير. هذه رسالة تذكيرية لإخبارك بأن لديك صف بعد ساعتين مع <a href="https://{{ strtolower(str_replace(' ', '', $system->company_name)) }}.com">{{ $system->company_name }}</a>.</p>

        <h3>تفاصيل الصف:</h3>
        <ul>
            <li><strong>الطالب:</strong> {{ $data['studentName'] }}</li>
            <li><strong>الوقت:</strong> {{ $data['time'] }}</li>
            <li><strong>اسم الدورة:</strong> {{ $data['coursename'] }}</li>
            <li><strong>المعلم:</strong> {{ $data['teacherName'] }}</li>
        </ul>

        <p>إذا كان لديك أي أسئلة أو استفسارات، يرجى <a href="https://web.whatsapp.com/send/?phone={{ $system->whatsapp }}" class="contact-link">الاتصال بنا</a>.</p>

        <p>نتطلع إلى وجودك في الصف. تعلم سعيد!</p>

        <p class="company-info">شكراً لك،<br>
            <a href="{{ $system->domain }}" class="contact-link">{{ $system->company_name }}</a><br>
            البريد الإلكتروني: <a href="mailto:{{ $system->email_info }}" class="contact-link">{{ $system->email_info }}</a><br>
            الهاتف: {{ $system->phone }}<br>
            الواتساب: {{ $system->whatsapp }}</p>

    @elseif($lang == '3')
        <p>Cher/Chère {{$data['parentName']}},</p>
        <p>Nous espérons que vous allez bien. Ceci est un message de rappel pour vous informer que vous avez un cours dans deux heures avec <a href="https://{{ strtolower(str_replace(' ', '', $system->company_name)) }}.com">{{ $system->company_name }}</a>.</p>

        <h3>Détails du cours:</h3>
        <ul>
            <li><strong>Étudiant:</strong> {{ $data['studentName'] }}</li>
            <li><strong>Heure:</strong> {{ $data['time'] }}</li>
            <li><strong>Nom du cours:</strong> {{ $data['coursename'] }}</li>
            <li><strong>Enseignant:</strong> {{ $data['teacherName'] }}</li>
        </ul>

        <p>Si vous avez des questions ou des préoccupations, n'hésitez pas à <a href="https://web.whatsapp.com/send/?phone={{ $system->whatsapp }}" class="contact-link">nous contacter</a>.</p>

        <p>Nous avons hâte de vous voir en classe. Bon apprentissage!</p>

        <p class="company-info">Merci,<br>
            <a href="{{ $system->domain }}" class="contact-link">{{ $system->company_name }}</a><br>
            Email: <a href="mailto:{{ $system->email_info }}" class="contact-link">{{ $system->email_info }}</a><br>
            Téléphone: {{ $system->phone }}<br>
            WhatsApp: {{ $system->whatsapp }}</p>

    @else
        <p>Dear {{$data['parentName']}},</p>
        <p>We hope this email finds you well. This is a reminder message to tell you that you have a class in two hours with <a href="https://{{ strtolower(str_replace(' ', '', $system->company_name)) }}.com">{{ $system->company_name }}</a>.</p>

        <h3>Class Details:</h3>
        <ul>
            <li><strong>Student:</strong> {{ $data['studentName'] }}</li>
            <li><strong>Time:</strong> {{ $data['time'] }}</li>
            <li><strong>Course name:</strong> {{ $data['coursename'] }}</li>
            <li><strong>Teacher:</strong> {{ $data['teacherName'] }}</li>
        </ul>

        <p>If you have any questions or concerns, please feel free to <a href="https://web.whatsapp.com/send/?phone={{ $system->whatsapp }}" class="contact-link">contact us</a>.</p>

        <p>We look forward to having you in the class. Happy learning!</p>

        <p class="company-info">Thank you,<br>
            <a href="{{ $system->domain }}" class="contact-link">{{ $system->company_name }}</a><br>
            Email: <a href="mailto:{{ $system->email_info }}" class="contact-link">{{ $system->email_info }}</a><br>
            Phone: {{ $system->phone }}<br>
            WhatsApp: {{ $system->whatsapp }}</p>
    @endif

    <div class="footer">
        <p>{{ $lang == '2' ? 'تابعنا على' : ($lang == '3' ? 'Suivez-nous sur' : 'Follow us on') }} <a href="{{ $system->facebook_link }}" target="_blank">Facebook</a> | <a href="{{ $system->twitter_link }}" target="_blank">Twitter</a></p>
        <p>&copy; {{ date('Y') }} {{ $system->company_name }}. {{ $lang == '2' ? 'كل الحقوق محفوظة.' : ($lang == '3' ? 'Tous droits réservés.' : 'All rights reserved.') }}</p>
    </div>
</div>
</body>
</html>
