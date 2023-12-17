@php
    $system = system_details();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Invoice Payment Request</title>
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
      <img src="{{asset('storage/'.$system->logo)}}" alt="Company Logo" class="logo">
      <h2>Invoice Payment Request</h2>
    </div>

    <p>Dear {{$data['parent_name']}}</p>

    <p>We hope this message finds you well. This is a friendly reminder regarding your upcoming payment for services provided by <a href="https://{{strtolower(str_replace(' ', '', $system->company_name))}}.com">{{$system->company_name}}</a></p>

    <h3>Billing Details:</h3>
    <ul>
      <li><strong>Amount:</strong> {{$data['price']}}</li>
      <li><strong>Fees:</strong> {{$data['feesR']}}</li>
      <li><strong>Additional:</strong> {{$data['additional']}}</li>
      <li><strong>Total:</strong> {{$data['total']}}</li>
      <li><strong>Due Date:</strong> {{$data['dueDate']}}</li>
    </ul>

    <a href="{{$data['link']}}" class="button">PAY NOW</a>

    <p>If the payment link encounters any issues, please contact us <a href="https://web.whatsapp.com/send/?phone={{$system->whatsapp}}" class="contact-link">{{$system->whatsapp}}</a>.</p>

    <p>Please settle your invoice on or before the due date. If you're unable to make the payment by then, let us know at <a href="https://web.whatsapp.com/send/?phone={{$system->whatsapp}}" class="contact-link">{{$system->whatsapp}}</a>. This will ensure uninterrupted access to your classes.</p>

    <p>We appreciate your continued trust in <a class="contact-link" href="https://{{strtolower(str_replace(' ', '', $system->company_name))}}.com">{{$system->company_name}}</a> as your online Quran Learning Institute.</p>

    <p class="note">Note: This is an automated message. If you have already paid your invoice, please disregard this email.</p>

    <p class="company-info">Thank you,<br>
    <strong>{{$system->company_name}}</strong> Accounts Team<br>
    
    <a href="https://{{strtolower(str_replace(' ', '', $system->company_name))}}.com" class="contact-link">{{$system->company_name}}</a><br>
    Email: <a href="mailto:{{$system->email_info}}" class="contact-link">{{$system->email_info}}</a><br>
    Phone: +{{$system->phone}}<br>
    WhatsApp: +{{$system->whatsapp}}</p>

    <div class="footer">
      <p>Follow us on <a href="{{$system->facebook_link}}" target="_blank">Facebook</a> | <a href="{{$system->twitter_link}}" target="_blank">Twitter</a></p>
      <p>&copy; 2023 {{$system->company_name}}. All rights reserved.</p>
    </div>
  </div>
</body>
</html>
