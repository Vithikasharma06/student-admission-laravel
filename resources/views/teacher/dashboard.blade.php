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

/* 
   SEARCH & FILTER SECTIONorj98dfh98eyfgug87e5qbithikabshamendiusrtw

.filter-section {
    background: #ffffff;
    padding: 24px;
    border-radius: 16px;
    margin: 25px 0;
    border: 1px solid #e5e7eb;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
}

.filter-form {
    display: flex;
    align-items: flex-end;
    gap: 18px;
    flex-wrap: wrap;
}

.filter-group {
    flex: 1;
    min-width: 240px;
}

.filter-group label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #374151;
    margin-bottom: 8px;
}

.input-wrapper {
    position: relative;
}

.search-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 16px;
    pointer-events: none;
}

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
    box-sizing: border-box;
}

.filter-group input {
    padding-left: 42px;
}

.filter-group input:focus,
.filter-group select:focus {
    border-color: #4f46e5;
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
}

.filter-group input::placeholder {
    color: #9ca3af;
}


/* Buttons */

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


/* Search */

.search-btn {
    border: none;
    background: #4f46e5;
    color: white;
}

.search-btn:hover {
    background: #4338ca;
    transform: translateY(-1px);
}


/* Clear */

.clear-btn {
    background: #f3f4f6;
    color: #374151;
    border: 1px solid #d1d5db;
}

.clear-btn:hover {
    background: #e5e7eb;
}


/* 
   NO RESULTS
 */

.no-results {
    text-align: center;
    padding: 50px 20px;
    margin: 25px 0;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
}

.no-results-icon {
    font-size: 42px;
    margin-bottom: 12px;
}

.no-results h3 {
    margin: 0 0 8px;
    font-size: 20px;
    color: #111827;
}

.no-results p {
    margin: 0;
    color: #6b7280;
    font-size: 14px;
}


/* 
   RESPONSIVE
 */

@media (max-width: 768px) {

    .filter-form {
        flex-direction: column;
        align-items: stretch;
    }

    .filter-group {
        width: 100%;
    }

    .filter-button-group {
        width: 100%;
    }

    .search-btn,
    .clear-btn {
        flex: 1;
    }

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

    <!-- Search & Filter Section -->
<div class="filter-section">

    <form method="GET" action="{{ url('/teacher/dashboard') }}" class="filter-form">

        <!-- Search Student -->
        <div class="filter-group">
            <label for="search">Search Student</label>

            <div class="input-wrapper">
                <span class="search-icon">🔍</span>

                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Enter student name..."
                >
            </div>
        </div>


        <!-- Course Filter -->
        <div class="filter-group">
            <label for="course_id">Course</label>

            <select id="course_id" name="course_id">
                <option value="">All Courses</option>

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


        <!-- Search Button -->
        <div class="filter-button-group">

            <button type="submit" class="search-btn">
                🔍 Search
            </button>

            <a href="{{ url('/teacher/dashboard') }}" class="clear-btn">
                Clear
            </a>

        </div>

    </form>

</div>


<!-- No Student Found Message -->
@if ($admissions->count() === 0)

    <div class="no-results">

        <div class="no-results-icon">
            🔎
        </div>

        <h3>No Student Found</h3>

        <p>
            No student matches the selected search or course filter.
        </p>

    </div>

@endif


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