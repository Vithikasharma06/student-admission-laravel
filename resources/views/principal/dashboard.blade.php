<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Principal Dashboard</title>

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
        }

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

        .user-name {
            color: #d1d5db;
            font-size: 14px;
        }

        .logout-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 9px 16px;
            border-radius: 7px;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: #dc2626;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 25px;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            font-size: 32px;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #6b7280;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        .stat-title {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .stat-number {
            font-size: 32px;
            font-weight: bold;
        }

        .section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        .section h2 {
            margin-bottom: 22px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            background: #f9fafb;
            font-size: 14px;
        }

        td {
            font-size: 14px;
        }

        .navigation {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .nav-button {
            text-decoration: none;
            background: #111827;
            color: white;
            padding: 12px 18px;
            border-radius: 7px;
            font-size: 14px;
        }

        .nav-button:hover {
            background: #1f2937;
        }

        @media (max-width: 850px) {

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .navbar {
                padding: 15px 20px;
            }
        }

        @media (max-width: 550px) {

            .stats {
                grid-template-columns: 1fr;
            }

            .container {
                margin-top: 25px;
            }

            table {
                font-size: 12px;
            }

            th,
            td {
                padding: 10px;
            }
        }

    </style>

</head>


<body>


    <nav class="navbar">

        <div class="brand">
            Student Management
        </div>

        <div class="nav-right">

            <span class="user-name">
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


    <div class="container">


        <div class="welcome">

            <h1>
                Principal Dashboard 👋
            </h1>

            <p>
                Overview of student admissions and application statistics.
            </p>

        </div>


        <div class="stats">


            <div class="stat-card">

                <div class="stat-title">
                    Total Applications
                </div>

                <div class="stat-number">
                    {{ $totalStudents }}
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-title">
                    Approved
                </div>

                <div class="stat-number">
                    {{ $approved }}
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-title">
                    Pending
                </div>

                <div class="stat-number">
                    {{ $pending }}
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-title">
                    Rejected
                </div>

                <div class="stat-number">
                    {{ $rejected }}
                </div>

            </div>


        </div>


        <div class="section">

            <h2>
                Course-wise Students
            </h2>


            @if ($courseStats->count() > 0)

                <table>

                    <thead>

                        <tr>

                            <th>
                                Course
                            </th>

                            <th>
                                Course Code
                            </th>

                            <th>
                                Total Students
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach ($courseStats as $course)

                            <tr>

                                <td>
                                    {{ $course->name }}
                                </td>

                                <td>
                                    {{ $course->code }}
                                </td>

                                <td>
                                    {{ $course->total_students }}
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            @else

                <p>
                    No course data available.
                </p>

            @endif

        </div>


        <div class="section">

            <h2>
                Dashboard Access
            </h2>

            <div class="navigation">

                <a
                    href="/admin/dashboard"
                    class="nav-button"
                >
                    Admin Dashboard
                </a>

                <a
                    href="/teacher/dashboard"
                    class="nav-button"
                >
                    Teacher Dashboard
                </a>

            </div>

        </div>


    </div>


</body>

</html>