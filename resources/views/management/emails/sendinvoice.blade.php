@php
    $system = system_details();
    $lang = $data['lang']; // 1: English, 2: Arabic, 3: French
@endphp
<!DOCTYPE html>
<html lang="{{ $lang == '2' ? 'ar' : ($lang == '3' ? 'fr' : 'en') }}" dir="{{ $lang == '2' ? 'rtl' : 'ltr' }}" >
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $data['title'] }}</title>
    <style>
        /* CSS Styles for Arabic */
        @lang('ar')
        body {
            font-family: 'Arial', sans-serif;
            direction: rtl;
        }

        /* CSS Styles for French */
        @lang('fr')
        body {
            font-family: 'Arial', sans-serif;
        }

        /* Common CSS Styles */
        body {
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
            color: #333333;
        }

        p {
            color: #555555;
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
            background-color: #45a049;
        }

        .contact-link {
            color: #007BFF;
            text-decoration: none;
        }

        .note {
            margin-top: 20px;
            font-style: italic;
            color: #903030;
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
        <h2>{{ $data['title'] }}</h2>
    </div>

    <p>
        @if($lang == '2')
            عزيزي {{ $data['parent_name'] }}
        @elseif($lang == '3')
            Cher {{ $data['parent_name'] }}
        @else
            Dear {{ $data['parent_name'] }}
        @endif
    </p>

    <p>
        @if($lang == '2')
            نأمل أن تجد هذه الرسالة تجدك في صحة جيدة. هذا تذكير ودي بما يتعلق بدفعتك القادمة للخدمات المقدمة من قبل <a href="https://{{ strtolower(str_replace(' ', '', $system->company_name)) }}.com">{{ $system->company_name }}</a>
        @elseif($lang == '3')
            Nous espérons que ce message vous trouve en bonne santé. Ceci est un rappel amical concernant votre paiement à venir pour les services fournis par <a href="https://{{ strtolower(str_replace(' ', '', $system->company_name)) }}.com">{{ $system->company_name }}</a>
        @else
            We hope this message finds you well. This is a friendly reminder regarding your upcoming payment for services provided by <a href="https://{{ strtolower(str_replace(' ', '', $system->company_name)) }}.com">{{ $system->company_name }}</a>
        @endif
    </p>

    <h3>
        @if($lang == '2')
            تفاصيل الفاتورة:
        @elseif($lang == '3')
            Détails de la facturation:
        @else
            Billing Details:
        @endif
    </h3>
    <ul>
        <li><strong>
                @if($lang == '2')
                    المبلغ:
                @elseif($lang == '3')
                    Montant:
                @else
                    Amount:
                @endif
            </strong> {!! $data['price'] !!}
        </li>
        <li><strong>
                @if($lang == '2')
                    الرسوم:
                @elseif($lang == '3')
                    Frais:
                @else
                    Fees:
                @endif
            </strong> {!! $data['feesR']  !!}
        </li>
        <li><strong>
                @if($lang == '2')
                    إضافي:
                @elseif($lang == '3')
                    Supplémentaire:
                @else
                    Additional:
                @endif
            </strong> {!!  $data['additional'] !!}
        </li>
        <li><strong>
                @if($lang == '2')
                    الإجمالي:
                @elseif($lang == '3')
                    Total:
                @else
                    Total:
                @endif
            </strong> {!! $data['total'] !!}
        </li>
        <li><strong>
                @if($lang == '2')
                    تاريخ الاستحقاق:
                @elseif($lang == '3')
                    Date d'échéance:
                @else
                    Due Date:
                @endif
            </strong> {!! $data['dueDate'] !!}
        </li>
    </ul>

    <a href="{!!$data['link'] !!}" class="button">
        @if($lang == '2')
            ادفع الآن
        @elseif($lang == '3')
            Payer maintenant
        @else
            PAY NOW
        @endif
    </a>

    <p>
        @if($lang == '2')
            إذا واجهت الرابط مشاكل، يرجى الاتصال بنا على
        @elseif($lang == '3')
            Si le lien rencontre des problèmes, veuillez nous contacter au
        @else
            If the payment link encounters any issues, please contact us at
        @endif
        <a href="https://web.whatsapp.com/send/?phone={{ $system->whatsapp }}" class="contact-link">{{ $system->whatsapp }}</a>.
    </p>

    <p>
        @if($lang == '2')
            يرجى تسوية الفاتورة في أو قبل تاريخ الاستحقاق. إذا كنت غير قادر على القيام بالدفع بحلول ذلك الوقت، فاسمح لنا أن نعرف
        @elseif($lang == '3')
            Veuillez régler votre facture à la date d'échéance ou avant. Si vous ne pouvez pas effectuer le paiement d'ici là, faites-le nous savoir
        @else
            Please settle your invoice on or before the due date. If you're unable to make the payment by then, let us know
        @endif
        <a href="https://web.whatsapp.com/send/?phone={{ $system->whatsapp }}" class="contact-link">{{ $system->whatsapp }}</a>.
        @if($lang == '2')
            هذا سيضمن استمرار وصولك إلى دروسك بدون انقطاع.
        @elseif($lang == '3')
            Cela assurera un accès continu à vos cours sans interruption.
        @else
            This will ensure uninterrupted access to your classes.
        @endif
    </p>
    <p>
        @if($lang == '2')
            نقدر ثقتك المستمرة في <a class="contact-link" href="https://{{ strtolower(str_replace(' ', '', $system->company_name)) }}.com">{{ $system->company_name }}</a> كمعهد لتعلم القرآن عبر الإنترنت.
        @elseif($lang == '3')
            Nous apprécions votre confiance continue en <a class="contact-link" href="https://{{ strtolower(str_replace(' ', '', $system->company_name)) }}.com">{{ $system->company_name }}</a> en tant qu'institut d'apprentissage du Coran en ligne.
        @else
            We appreciate your continued trust in <a class="contact-link" href="https://{{ strtolower(str_replace(' ', '', $system->company_name)) }}.com">{{ $system->company_name }}</a> as your online Quran Learning Institute.
        @endif
    </p>

    <p class="note">
        @if($lang == '2')
            ملاحظة: هذه رسالة آلية. إذا قمت بدفع الفاتورة بالفعل، يرجى تجاهل هذا البريد الإلكتروني.
        @elseif($lang == '3')
            Remarque: Ceci est un message automatisé. Si vous avez déjà payé votre facture, veuillez ignorer cet e-mail.
        @else
            Note: This is an automated message. If you have already paid your invoice, please disregard this email.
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
            @if($lang == '2')
                تابعنا على <a href="{{ $system->facebook_link }}" target="_blank">Facebook</a> | <a href="{{ $system->twitter_link }}" target="_blank">Twitter</a>
            @elseif($lang == '3')
                Suivez-nous sur <a href="{{ $system->facebook_link }}" target="_blank">Facebook</a> | <a href="{{ $system->twitter_link }}" target="_blank">Twitter</a>
            @else
                Follow us on <a href="{{ $system->facebook_link }}" target="_blank">Facebook</a> | <a href="{{ $system->twitter_link }}" target="_blank">Twitter</a>
            @endif
        </p>
        <p>&copy; {{date('Y')}} {{$system->company_name}}. {{ $lang == '2' ? 'جميع الحقوق محفوظة' : ($lang == '3' ? 'Tous droits réservés' : 'All rights reserved')}}</p>
    </div>
</div>
</body>
</html>
