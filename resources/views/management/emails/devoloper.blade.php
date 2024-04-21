{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error Notification</title>
</head>
<body>
    <h1>Error Notification</h1>

    <p>An error occurred in the application. Details are provided below:</p>

    <ul>
        <li><strong>Error Message:</strong> {{ $exception->getMessage() }}</li>
        <li><strong>Error Code:</strong> {{ $exception->getCode() }}</li>
        <!-- Add more details if needed -->
    </ul>

    <p>Please take appropriate action to resolve the issue.</p>

    <p>Thank you,<br>
    Your Application Team</p>
</body>
</html>@php
    $system = system_details();
@endphp --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Devoloper Error</title>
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
      <img src="your_company_logo.png" alt="Company Logo" class="logo">
      <h2>Error Notification</h2>
    </div>
    <p>An error occurred in the application. Details are provided below:</p>

    <ul>
       <h1>An error occurred:</h1>
    <p>{{ $error['messag'] }}</p>
    <p>File: {{ $error['file'] }}</p>
    <p>Line: {{ $error['line'] }}</p>
    </ul>
  </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error Notification</title>
</head>
