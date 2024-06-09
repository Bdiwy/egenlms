@php
    $system = system_details();
    $lang = $emailData['lang']; // 1: English, 2: Arabic, 3: French
@endphp
    <!DOCTYPE html>
<html lang="{{ $lang == '2' ? 'ar' : ($lang == '3' ? 'fr' : 'en') }}" dir="{{ $lang == '2' ? 'rtl' : 'ltr' }}" ><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $lang == '2' ? 'الكورسات' : ($lang == '3' ? 'Les Cours' : 'The Courses') }}</title>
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
            <img src="{{ asset('storage/'.$system->logo) }}" alt="Company Logo" class="logo">
            <h2>{{ $lang == '2' ? 'معلومات الكورسات' : ($lang == '3' ? 'Informations sur le cours' : 'Course Information') }}</h2>
        </div>

        <p>{{ $lang == '2' ? 'عزيزي' : ($lang == '3' ? 'Cher' : 'Dear') }} {{ $emailData['parentName'] }},</p>

        <p>{{ $lang == '2' ? 'نأمل أن تجد هذا البريد الإلكتروني وأنت بخير. هذه معلومات حول الدورة مع المعلم' : ($lang == '3' ? 'Nous espérons que cet email vous trouve bien. Voici des informations sur le cours avec l\'enseignant' : 'We hope this email finds you well. This is information about the course with teacher') }} {{ $emailData['teacherName'] }} {{ $lang == '2' ? 'في' : ($lang == '3' ? 'à' : 'at') }} <a href="https://{{ strtolower(str_replace(' ', '', $system->company_name)) }}.com">{{ $system->company_name }}</a>.</p>
        <ul>
            <li><strong>{{ $lang == '2' ? 'اسم الأب:' : ($lang == '3' ? 'Nom du parent:' : 'Parent name:') }}</strong> {{ $emailData['parentName'] }}</li>
            <li><strong>{{ $lang == '2' ? 'اسم الطالب:' : ($lang == '3' ? 'Nom de l\'élève:' : 'Student name:') }}</strong> {{ $emailData['studentName'] }}</li>
            <li><strong>{{ $lang == '2' ? 'تفاصيل:' : ($lang == '3' ? 'Détails:' : 'Details:') }}</strong> {!! $emailData['message'] !!}</li>
            <li><strong>{{ $lang == '2' ? 'اسم المعلم:' : ($lang == '3' ? 'Nom de l\'enseignant:' : 'Teacher name:') }}</strong> {!! $emailData['teacherName'] !!} </li>
            <li><strong>{{ $lang == '2' ? 'الجدول:' : ($lang == '3' ? 'Horaire:' : 'Schedual:') }}</strong> {!!  $emailData['schedual']  !!}</li>
        </ul>

        <p>{{ $lang == '2' ? 'إذا كان لديك أي أسئلة أو استفسارات، فلا تتردد في' : ($lang == '3' ? 'Si vous avez des questions ou des préoccupations, n\'hésitez pas à' : 'If you have any questions or concerns, please feel free to') }} <a href="https://web.whatsapp.com/send/?phone={{ $system->whatsapp }}" class="contact-link">{{ $lang == '2' ? 'الاتصال بنا' : ($lang == '3' ? 'nous contacter' : 'contact us') }}</a>.</p>

        <p>{{ $lang == '2' ? 'نتطلع إلى حضورك في الصف. تعلم سعيد!' : ($lang == '3' ? 'Nous avons hâte de vous voir en classe. Bon apprentissage!' : 'We look forward to having you in the class. Happy learning!') }}</p>

        <p class="company-info">{{ $lang == '2' ? 'شكرًا لك,' : ($lang == '3' ? 'Merci,' : 'Thank you,') }}<br>
            <a href="{{ $system->domain }}" class="contact-link">{{ $system->company_name }}</a><br>
            {{ $lang == '2' ? 'البريد الإلكتروني:' : ($lang == '3' ? 'Email:' : 'Email:') }} <a href="mailto:{{ $system->email_info }}" class="contact-link">{{ $system->email_info }}</a><br>
            {{ $lang == '2' ? 'هاتف:' : ($lang == '3' ? 'Téléphone:' : 'Phone:') }} {{ $system->phone }}<br>
            {{ $lang == '2' ? 'واتساب:' : ($lang == '3' ? 'WhatsApp:' : 'WhatsApp:') }} {{ $system->whatsapp }}
        </p>

        <div class="footer">
            <p>{{ $lang == '2' ? 'تابعنا على' : ($lang == '3' ? 'Suivez-nous sur' : 'Follow us on') }} <a href="{{ $system->facebook_link }}" target="_blank">Facebook</a> | <a href="{{ $system->twitter_link }}" target="_blank">Twitter</a></p>
            <p>&copy; {{ date('Y') }} {{ $system->company_name }}. {{ $lang == '2' ? 'جميع الحقوق محفوظة.' : ($lang == '3' ? 'Tous droits réservés.' : 'All rights reserved.') }}</p>
        </div>
    </div>
    </body>
</html>
