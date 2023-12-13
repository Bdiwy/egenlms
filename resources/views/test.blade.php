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
      background-color: #4caf50;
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
      <img src="{{asset('storage/'.system_details()->logo)}}" alt="Company Logo" class="logo">
      <h2>Invoice Payment Request</h2>
    </div>

    <p>Dear Dahlia,</p>

    <p>We hope this message finds you well. This is a friendly reminder regarding your upcoming payment for services provided by QuranSheikh.com.</p>

    <h3>Billing Details:</h3>
    <ul>
      <li><strong>Month:</strong> September 2022</li>
      <li><strong>Amount:</strong> $60</li>
      <li><strong>Due Date:</strong> November 1st, 2022</li>
    </ul>

    <a href="#" class="button">PAY NOW</a>

    <p>If the payment link encounters any issues, please <a href="mailto:accounts@quransheikh.com" class="contact-link">contact us</a>.</p>

    <p>Please settle your invoice on or before the due date. If you're unable to make the payment by then, let us know at <a href="mailto:accounts@quransheikh.com" class="contact-link">accounts@quransheikh.com</a>. This will ensure uninterrupted access to your classes.</p>

    <p>We appreciate your continued trust in QuranSheikh.com as your online Quran Learning Institute.</p>

    <p class="note">Note: This is an automated message. If you have already paid your invoice, please disregard this email.</p>

    <p class="company-info">Thank you,<br>
    <strong>Quran Sheikh</strong><br>
    Accounts Team<br>
    QuranSheikh.com<br>
    <a href="https://www.quransheikh.com" target="_blank" class="contact-link">www.quransheikh.com</a><br>
    Email: <a href="mailto:accounts@quransheikh.com" class="contact-link">accounts@quransheikh.com</a><br>
    Admin Skype: Quransheikh<br>
    Phone:<br>
    - USA: *[Your USA Phone]*<br>
    - UK: +44 20 8133 6060<br>
    - WhatsApp: +201067146166</p>

    <div class="footer">
      <p>Follow us on <a href="your_social_media_link" target="_blank">Facebook</a> | <a href="your_social_media_link" target="_blank">Twitter</a></p>
      <p>&copy; 2023 QuranSheikh.com. All rights reserved.</p>
    </div>
  </div>
</body>
</html>
