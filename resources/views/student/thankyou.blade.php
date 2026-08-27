<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Application Submitted</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #f5f7fb;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 30px;
        }

        .card {
            width: 100%;
            max-width: 650px;

            background: white;

            padding: 50px 40px;

            border-radius: 20px;

            text-align: center;

            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
        }

        .check {
            width: 80px;
            height: 80px;

            margin: 0 auto 25px;

            border-radius: 50%;

            background: #e8f7ee;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 40px;

            color: #198754;
        }

        h1 {
            margin-bottom: 12px;

            font-size: 32px;

            color: #111827;
        }

        .message {
            color: #6b7280;

            font-size: 16px;

            line-height: 1.6;

            margin-bottom: 30px;
        }

        .application-box {
            background: #f8fafc;

            border: 1px solid #e5e7eb;

            border-radius: 12px;

            padding: 20px;

            margin-bottom: 30px;
        }

        .application-label {
            font-size: 13px;

            color: #6b7280;

            margin-bottom: 8px;
        }

        .application-number {
            font-size: 22px;

            font-weight: bold;

            color: #111827;

            letter-spacing: 1px;
        }

        .status {
            display: inline-block;

            margin-top: 12px;

            padding: 7px 15px;

            border-radius: 20px;

            background: #fff3cd;

            color: #856404;

            font-size: 13px;

            font-weight: bold;

            text-transform: uppercase;
        }

        .buttons {
            display: flex;

            gap: 12px;

            justify-content: center;

            flex-wrap: wrap;
        }

        .btn {
            text-decoration: none;

            padding: 13px 25px;

            border-radius: 8px;

            font-size: 15px;

            font-weight: bold;
        }

        .track {
            background: #111827;

            color: white;
        }

        .home {
            background: #e5e7eb;

            color: #111827;
        }

        .course {
            margin-top: 25px;

            color: #6b7280;

            font-size: 14px;
        }

    </style>

</head>

<body>

<div class="card">

    <div class="check">
        ✓
    </div>

    <h1>
        Thank You!
    </h1>

    <p class="message">
        Your admission application has been successfully submitted.
        Please keep your application number safe for tracking.
    </p>

    <div class="application-box">

        <div class="application-label">
            APPLICATION NUMBER
        </div>

        <div class="application-number">
            {{ $admission->application_number }}
        </div>

        <span class="status">
            {{ ucfirst($admission->status) }}
        </span>

    </div>

    <div class="buttons">

        <a href="/student/dashboard" class="btn track">
            Track Application
        </a>

        <a href="/" class="btn home">
            Back to Home
        </a>

    </div>

    <div class="course">

        Course:
        <strong>
            {{ $admission->course->name }}
        </strong>

    </div>

</div>

</body>

</html>