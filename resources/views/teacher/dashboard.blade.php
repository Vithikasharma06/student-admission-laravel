<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Teacher Dashboard</title>

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f7fb;
            color: #1f2937;
        }

        .navbar {
            height: 70px;
            background: #111827;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 40px;
        }

        .logo {
            font-size: 21px;
            font-weight: bold;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logout {
            background: #ef4444;
            color: white;
            border: none;
            padding: 9px 16px;
            border-radius: 7px;
            cursor: pointer;
        }

        .container {
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 25px;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            font-size: 30px;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #6b7280;
        }

        .filter {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 3px 15px rgba(0,0,0,.06);
        }

        .filter label {
            font-weight: bold;
            margin-right: 10px;
        }

        .filter select {
            padding: 9px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        .filter button {
            padding: 9px 15px;
            margin-left: 7px;
            background: #111827;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .table-box {
            background: white;
            border-radius: 12px;
            padding: 25px;
            overflow-x: auto;
            box-shadow: 0 3px 15px rgba(0,0,0,.06);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #f9fafb;
            text-align: left;
            color: #6b7280;
            font-size: 13px;
            padding: 14px;
        }

        td {
            padding: 15px 14px;
            border-top: 1px solid #eee;
        }

        .status {
            background: #dcfce7;
            color: #166534;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #6b7280;
        }

    </style>

</head>

<body>


<nav class="navbar">

    <div class="logo">
        👨‍🏫 Teacher Portal
    </div>

    <div class="nav-right">

        <span>
            Teacher
        </span>

        <form method="POST" action="/logout">

            @csrf

            <button class="logout">
                Logout
            </button>

        </form>

    </div>

</nav>


<main class="container">


    <div class="welcome">

        <h1>
            Teacher Dashboard
        </h1>

        <p>
            View students whose applications have been approved.
        </p>

    </div>

    <form method="GET" action="/teacher/dashboard">

    <input
        type="text"
        name="search"
        placeholder="Search student by name..."
        value="{{ request('search') }}"
    >

    <button type="submit">
        Search
    </button>

    @if ($admissions->count() > 0)

    {{-- Student table --}}

@else

    <div class="empty-state">
        <h3>No students found</h3>

        @if (request('search') && request('course_id'))
            <p>
                No student named
                <strong>{{ request('search') }}</strong>
                is enrolled in the selected course.
            </p>

        @elseif (request('search'))
            <p>
                No student found with that name.
            </p>

        @elseif (request('course_id'))
            <p>
                No students are enrolled in the selected course.
            </p>

        @else
            <p>
                No admissions found.
            </p>
        @endif
    </div>

@endif

    @if(request('search'))
        <a href="/teacher/dashboard">
            Clear
        </a>
    @endif

    </form>


    <div class="filter">

        <form method="GET" action="/teacher/dashboard">

            <label>
                Filter by Course:
            </label>

            <select name="course_id">

                <option value="">
                    All Courses
                </option>

                @foreach($courses as $course)

                    <option
                        value="{{ $course->id }}"
                        {{ request('course_id') == $course->id ? 'selected' : '' }}
                    >

                        {{ $course->name }}

                    </option>

                @endforeach

            </select>

            <button type="submit">
                Filter
            </button>

        </form>

    </div>


    <div class="table-box">

        <h2 style="margin-bottom:20px;">
            Approved Students
        </h2>


        @if($admissions->count() > 0)

            <table>

                <thead>

                    <tr>

                        <th>Application</th>
                        <th>Student</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Phone</th>
                        <th>10th %</th>
                        <th>12th %</th>
                        <th>Status</th>

                    </tr>

                </thead>


                <tbody>

                    @foreach($admissions as $admission)

                        <tr>

                            <td>
                                {{ $admission->application_number }}
                            </td>

                            <td>
                                {{ $admission->user->name }}
                            </td>

                            <td>
                                {{ $admission->user->email }}
                            </td>

                            <td>
                                {{ $admission->course->name }}
                            </td>

                            <td>
                                {{ $admission->phone }}
                            </td>

                            <td>
                                {{ $admission->tenth_percentage }}%
                            </td>

                            <td>
                                {{ $admission->twelfth_percentage }}%
                            </td>

                            <td>

                                <span class="status">
                                    Approved
                                </span>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        @else

            <div class="empty">

                No approved students found.

            </div>

        @endif

    </div>


</main>

</body>

</html>