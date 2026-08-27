<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f8;
            color: #222;
            min-height: 100vh;
        }

        /* =========================
           NAVBAR
        ========================= */

        .navbar {
            background: #111827;
            color: white;
            padding: 18px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .student-name {
            font-size: 14px;
            color: #d1d5db;
        }

        .logout-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 9px 16px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 14px;
        }

        .logout-btn:hover {
            background: #dc2626;
        }


        /* =========================
           MAIN CONTAINER
        ========================= */

        .container {
            max-width: 1150px;
            margin: 40px auto;
            padding: 0 25px;
        }


        /* =========================
           HEADER
        ========================= */

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            font-size: 32px;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #6b7280;
            font-size: 15px;
        }


        /* =========================
           ALERT
        ========================= */

        .success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 25px;
        }


        /* =========================
           INFO CARDS
        ========================= */

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        }

        .card-title {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .card-value {
            font-size: 23px;
            font-weight: bold;
        }


        /* =========================
           APPLICATION SECTION
        ========================= */

        .section {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        }

        .section h2 {
            font-size: 22px;
            margin-bottom: 22px;
        }


        /* =========================
           APPLICATION CARD
        ========================= */

        .application {
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 18px;
        }

        .application:last-child {
            margin-bottom: 0;
        }

        .application-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .application-number {
            font-size: 18px;
            font-weight: bold;
        }


        /* =========================
           STATUS BADGES
        ========================= */

        .status {
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .status.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status.approved {
            background: #dcfce7;
            color: #166534;
        }

        .status.rejected {
            background: #fee2e2;
            color: #991b1b;
        }


        /* =========================
           APPLICATION DETAILS
        ========================= */

        .details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .detail {
            background: #f9fafb;
            padding: 14px;
            border-radius: 8px;
        }

        .detail-label {
            display: block;
            color: #6b7280;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .detail-value {
            font-size: 15px;
            font-weight: 600;
        }


        /* =========================
           REJECTION MESSAGE
        ========================= */

        .rejection {
            margin-top: 18px;
            background: #fff1f2;
            border: 1px solid #fecdd3;
            padding: 15px;
            border-radius: 8px;
            color: #9f1239;
        }

        .rejection strong {
            display: block;
            margin-bottom: 5px;
        }


        /* =========================
           EMPTY STATE
        ========================= */

        .empty {
            text-align: center;
            padding: 50px 20px;
            color: #6b7280;
        }

        .empty-icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .empty h3 {
            color: #374151;
            margin-bottom: 8px;
        }


        /* =========================
           NEW APPLICATION BUTTON
        ========================= */

        .new-application {
            display: inline-block;
            background: #111827;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            margin-top: 18px;
            font-size: 14px;
        }

        .new-application:hover {
            background: #1f2937;
        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 800px) {

            .navbar {
                padding: 15px 20px;
            }

            .container {
                margin-top: 25px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .details {
                grid-template-columns: 1fr;
            }

            .application-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
        }
    </style>
</head>


<body>


    <!-- =========================
         NAVBAR
    ========================== -->

    <nav class="navbar">

        <div class="brand">
            Student Management
        </div>

        <div class="nav-right">

            <span class="student-name">
                {{ $user->name }}
            </span>

            <form method="POST" action="/logout">

                @csrf

                <button class="logout-btn" type="submit">
                    Logout
                </button>

            </form>

        </div>

    </nav>



    <!-- =========================
         MAIN CONTENT
    ========================== -->

    <div class="container">


        <!-- WELCOME -->

        <div class="welcome">

            <h1>
                Welcome, {{ $user->name }} 👋
            </h1>

            <p>
                Track your admission applications and their current status.
            </p>

        </div>



        <!-- SUCCESS MESSAGE -->

        @if (session('success'))

            <div class="success">
                {{ session('success') }}
            </div>

        @endif



        <!-- =========================
             SUMMARY CARDS
        ========================== -->

        <div class="cards">


            <div class="card">

                <div class="card-title">
                    Total Applications
                </div>

                <div class="card-value">
                    {{ $admissions->count() }}
                </div>

            </div>


            <div class="card">

                <div class="card-title">
                    Approved Applications
                </div>

                <div class="card-value">

                    {{ $admissions->where('status', 'approved')->count() }}

                </div>

            </div>


            <div class="card">

                <div class="card-title">
                    Pending Applications
                </div>

                <div class="card-value">

                    {{ $admissions->where('status', 'pending')->count() }}

                </div>

            </div>


        </div>



        <!-- =========================
             APPLICATIONS
        ========================== -->

        <div class="section">

            <h2>
                My Applications
            </h2>


            @if ($admissions->count() > 0)


                @foreach ($admissions as $admission)


                    <div class="application">


                        <!-- APPLICATION HEADER -->

                        <div class="application-header">


                            <div class="application-number">

                                Application #{{ $admission->application_number }}

                            </div>


                            <div>

                                @if ($admission->status === 'approved')

                                    <span class="status approved">
                                        ✓ Approved
                                    </span>

                                @elseif ($admission->status === 'rejected')

                                    <span class="status rejected">
                                        ✕ Rejected
                                    </span>

                                @else

                                    <span class="status pending">
                                        ⏳ Pending
                                    </span>

                                @endif

                            </div>


                        </div>



                        <!-- APPLICATION DETAILS -->

                        <div class="details">


                            <div class="detail">

                                <span class="detail-label">
                                    Course
                                </span>

                                <span class="detail-value">

                                    {{ $admission->course->name }}

                                </span>

                            </div>


                            <div class="detail">

                                <span class="detail-label">
                                    Course Code
                                </span>

                                <span class="detail-value">

                                    {{ $admission->course->code }}

                                </span>

                            </div>


                            <div class="detail">

                                <span class="detail-label">
                                    Submitted On
                                </span>

                                <span class="detail-value">

                                    {{ $admission->submitted_at
                                        ? $admission->submitted_at->format('d M Y, h:i A')
                                        : 'Not submitted'
                                    }}

                                </span>

                            </div>


                            <div class="detail">

                                <span class="detail-label">
                                    Application Status
                                </span>

                                <span class="detail-value">

                                    {{ ucfirst($admission->status) }}

                                </span>

                            </div>


                        </div>



                        <!-- REJECTION REASON -->

                        @if ($admission->status === 'rejected' && $admission->rejected_reason)

                            <div class="rejection">

                                <strong>
                                    Reason for Rejection
                                </strong>

                                {{ $admission->rejected_reason }}

                            </div>

                        @endif


                    </div>


                @endforeach


            @else


                <!-- EMPTY STATE -->

                <div class="empty">

                    <div class="empty-icon">
                        📄
                    </div>

                    <h3>
                        No Applications Yet
                    </h3>

                    <p>
                        You haven't submitted an admission application yet.
                    </p>

                    <a
                        href="/student/admission"
                        class="new-application"
                    >
                        Start Application
                    </a>

                </div>


            @endif


        </div>


    </div>


</body>

</html>