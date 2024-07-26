<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Automated Email</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            color: #333;
        }
        p {
            margin-bottom: 20px;
        }
        .button {
            display: inline-block;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
<div class="container">
    <img src="{{ asset('logo.png') }}" alt="">
    <p>Hey {{$mail_data['email'] }},</p>
    <p>We wanted to personally welcome you to Asia International University! As part of the support team at Asia International University.I'm here to make getting started a little easier.</p>
    <p>Your data is being processed, please bare with us , &amp; we will contact you as soon as possible</p>
    <p>If you have any questions or concerns, feel free to contact us at <a href="#"><b>hr@oxu.uz</b></a></p>
    <p>Best regards,</p>
    <p>Asia International University support</p>
    <!-- Add unsubscribe link if applicable -->
</div>
</body>
</html>
