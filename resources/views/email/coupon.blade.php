<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Your Exclusive Coupon</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7fafc;
            padding: 20px;
            color: #2d3748;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background-color: #ffffff;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
        }

        .header {
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 20px;
        }

        .coupon-code {
            font-size: 24px;
            font-weight: bold;
            background-color: #edf2f7;
            padding: 10px 20px;
            display: inline-block;
            border-radius: 5px;
            color: #2b6cb0;
            letter-spacing: 2px;
        }

        .button {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 20px;
            background-color: #3182ce;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .footer {
            font-size: 12px;
            color: #718096;
            margin-top: 30px;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h2>🎉 Your Coupon is Here!</h2>
        </div>
        <p>Hello,</p>
        <p>Thank you for subscribing! As promised, here is your exclusive coupon code:</p>

        <div style="text-align: center; margin: 20px 0;">
            <span class="coupon-code">{{ $coupon->code }}</span>
        </div>

        <p><strong>{{ $coupon->title }}</strong></p>
        <p>{{ $coupon->description }}</p>

        @if ($coupon->btn_text && $coupon->btn_link)
            <div style="text-align: center;">
                <a href="{{ $coupon->btn_link }}" class="button" style="color: #fff">{{ $coupon->btn_text }}</a>
            </div>
        @endif

        <p style="margin-top: 20px;">Use this coupon during checkout to enjoy your discount.</p>

        <div class="footer">
            &copy; {{ date('Y') }} Trekarius. All rights reserved.
        </div>
    </div>
</body>

</html>
