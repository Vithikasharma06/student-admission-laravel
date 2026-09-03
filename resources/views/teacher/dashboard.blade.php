<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Teacher Dashboard</title>


    <style>

        /* ================================
           RESET
        ================================= */

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }


        /* ================================
           BODY
        ================================= */

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f7fb;
            color: #1f2937;
        }


        /* ================================
           NAVBAR
        ================================= */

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

            font-size: 14px;
            font-weight: 600;

            transition: 0.2s;
        }


        .logout:hover {
            background: #dc2626;
        }


        /* ================================
           MAIN CONTAINER
        ================================= */

        .container {
            max-width: 1200px;

            margin: 35px auto;

            padding: 0 25px;
        }


        /* ================================
           WELCOME SECTION
        ================================= */

        .welcome {
            margin-bottom: 30px;
        }


        .welcome h1 {
            font-size: 30px;
            margin-bottom: 8px;
            color: #111827;
        }


        .welcome p {
            color: #6b7280;
            font-size: 15px;
        }


        /* ================================
           SEARCH & FILTER SECTION
        ================================= */

        .filter-section {

            background: #ffffff;

            padding: 26px;

            border-radius: 18px;

            margin: 25px 0;

            border: 1px solid #e5e7eb;

            box-shadow:
                0 8px 25px rgba(0, 0, 0, 0.06);
        }


        /* Filter heading */

        .filter-heading {

            display: flex;

            align-items: center;

            gap: 14px;

            margin-bottom: 24px;
        }


        .filter-heading-icon {

            width: 46px;
            height: 46px;

            display: flex;

            align-items: center;
            justify-content: center;

            background: #eeeeff;

            border-radius: 12px;

            font-size: 20px;
        }


        .filter-heading h2 {

            font-size: 20px;

            color: #111827;

            margin-bottom: 4px;
        }


        .filter-heading p {

            font-size: 13px;

            color: #6b7280;
        }


        /* Filter form */

        .filter-form {

            display: flex;

            align-items: flex-end;

            gap: 16px;

            flex-wrap: wrap;
        }


        /* Filter group */

        .filter-group {

            flex: 1;

            min-width: 240px;
        }


        .filter-group label {

            display: block;

            margin-bottom: 8px;

            font-size: 13px;

            font-weight: 600;

            color: #374151;
        }


        /* Input wrapper */

        .input-wrapper {

            position: relative;
        }


        /* Search icon */

        .search-icon {

            position: absolute;

            left: 14px;

            top: 50%;

            transform: translateY(-50%);

            font-size: 15px;

            pointer-events: none;
        }


        /* Input and select */

        .filter-group input,
        .filter-group select {

            width: 100%;

            height: 46px;

            padding: 0 14px;

            border: 1px solid #d1d5db;

            border-radius: 10px;

            background: #f9fafb;

            font-size: 14px;

            color: #111827;

            outline: none;

            transition: all 0.2s ease;
        }


        /* Input needs space for search icon */

        .filter-group input {

            padding-left: 42px;
        }


        /* Focus */

        .filter-group input:focus,
        .filter-group select:focus {

            border-color: #4f46e5;

            background: #ffffff;

            box-shadow:
                0 0 0 3px rgba(79, 70, 229, 0.12);
        }


        /* Placeholder */

        .filter-group input::placeholder {

            color: #9ca3af;
        }


        /* ================================
           BUTTONS
        ================================= */

        .filter-button-group {

            display: flex;

            gap: 10px;
        }


        .search-btn,
        .clear-btn {

            height: 46px;

            padding: 0 22px;

            border-radius: 10px;

            font-size: 14px;

            font-weight: 600;

            cursor: pointer;

            text-decoration: none;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            transition: all 0.2s ease;
        }


        /* Search button */

        .search-btn {

            border: none;

            background: #4f46e5;

            color: white;
        }


        .search-btn:hover {

            background: #4338ca;

            transform: translateY(-1px);

            box-shadow:
                0 6px 14px rgba(79, 70, 229, 0.22);
        }


        /* Clear button */

        .clear-btn {

            background: #f9fafb;

            color: #374151;

            border: 1px solid #d1d5db;
        }


        .clear-btn:hover {

            background: #f3f4f6;

            border-color: #9ca3af;
        }


        /* ================================
           NO RESULTS
        ================================= */

        .no-results {

            text-align: center;

            padding: 50px 20px;

            margin: 25px 0;

            background: #ffffff;

            border: 1px solid #e5e7eb;

            border-radius: 16px;

            box-shadow:
                0 5px 20px rgba(0, 0, 0, 0.04);
        }


        .no-results-icon {

            font-size: 42px;

            margin-bottom: 12px;
        }


        .no-results h3 {

            margin-bottom: 8px;

            font-size: 20px;

            color: #111827;
        }


        .no-results p {

            color: #6b7280;

            font-size: 14px;
        }


        /* ================================
           TABLE
        ================================= */

        .table-box {

            background: white;

            border-radius: 16px;

            padding: 25px;

            overflow-x: auto;

            box-shadow:
                0 5px 20px rgba(0, 0, 0, 0.06);

            border: 1px solid #e5e7eb;
        }


        .table-title {

            margin-bottom: 20px;

            font-size: 22px;

            color: #111827;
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

            font-weight: 600;
        }


        td {

            padding: 15px 14px;

            border-top: 1px solid #eee;

            font-size: 14px;

            color: #374151;
        }


        tbody tr {

            transition: background 0.2s ease;
        }


        tbody tr:hover {

            background: #f9fafb;
        }


        /* ================================
           STATUS
        ================================= */

        .status {

            background: #dcfce7;

            color: #166534;

            padding: 6px 10px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: bold;

            display: inline-block;
        }


        /* ================================
           EMPTY TABLE
        ================================= */

        .empty {

            text-align: center;

            padding: 40px;

            color: #6b7280;
        }


        /* ================================
           RESPONSIVE
        ================================= */

        @media (max-width: 768px) {

            .navbar {

                padding: 0 20px;
            }


            .container {

                padding: 0 15px;

                margin-top: 25px;
            }


            .welcome h1 {

                font-size: 25px;
            }


            .filter-form {

                flex-direction: column;

                align-items: stretch;
            }


            .filter-group {

                width: 100%;

                min-width: 0;
            }


            .filter-button-group {

                width: 100%;
            }


            .search-btn,
            .clear-btn {

                flex: 1;
            }


            .filter-section {

                padding: 20px;
            }


            .table-box {

                padding: 18px;
            }
        }

    </style>

</head>


<body>


    <!-- ================================
         NAVBAR
    ================================= -->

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

                <button class="logout" type="submit">
                    Logout
                </button>

            </form>

        </div>

    </nav>



    <!-- ================================
         MAIN CONTENT
    ================================= -->

    <main class="container">


        <!-- Welcome -->

        <div class="welcome">

            <h1>
                Teacher Dashboard
            </h1>

            <p>
                View students whose applications have been approved.
            </p>

        </div>



        <!-- ================================
             SEARCH & FILTER
        ================================= -->

        <div class="filter-section">


            <!-- Filter Heading -->

            <div class="filter-heading">

                <div class="filter-heading-icon">
                    🔎
                </div>


                <div>

                    <h2>
                        Find Students
                    </h2>

                    <p>
                        Search and filter approved students
                    </p>

                </div>

            </div>



            <!-- Search Form -->

            <form
                method="GET"
                action="{{ url('/teacher/dashboard') }}"
                class="filter-form"
            >


                <!-- Search Student -->

                <div class="filter-group">

                    <label for="search">
                        Search Student
                    </label>


                    <div class="input-wrapper">

                        <span class="search-icon">
                            🔍
                        </span>


                        <input
                            type="text"
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Enter student name..."
                        >

                    </div>

                </div>



                <!-- Course -->

                <div class="filter-group">

                    <label for="course_id">
                        Course
                    </label>


                    <select
                        id="course_id"
                        name="course_id"
                    >

                        <option value="">
                            All Courses
                        </option>


                        @foreach ($courses as $course)

                            <option
                                value="{{ $course->id }}"
                                {{ request('course_id') == $course->id ? 'selected' : '' }}
                            >
                                {{ $course->name }}
                            </option>

                        @endforeach

                    </select>

                </div>



                <!-- Buttons -->

                <div class="filter-button-group">

                    <button
                        type="submit"
                        class="search-btn"
                    >
                        🔍 Search
                    </button>


                    <a
                        href="{{ url('/teacher/dashboard') }}"
                        class="clear-btn"
                    >
                        Clear
                    </a>

                </div>

            </form>

        </div>



        <!-- ================================
             NO STUDENT FOUND
        ================================= -->

        @if ($admissions->count() === 0)

            <div class="no-results">

                <div class="no-results-icon">
                    🔎
                </div>


                <h3>
                    No Student Found
                </h3>


                <p>
                    No student matches the selected search or course filter.
                </p>

            </div>

        @endif



        <!-- ================================
             APPROVED STUDENTS TABLE
        ================================= -->

        <div class="table-box">


            <h2 class="table-title">
                Approved Students
            </h2>


            @if($admissions->count() > 0)

                <table>

                    <thead>

                        <tr>

                            <th>
                                Application
                            </th>

                            <th>
                                Student
                            </th>

                            <th>
                                Email
                            </th>

                            <th>
                                Course
                            </th>

                            <th>
                                Phone
                            </th>

                            <th>
                                10th %
                            </th>

                            <th>
                                12th %
                            </th>

                            <th>
                                Status
                            </th>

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