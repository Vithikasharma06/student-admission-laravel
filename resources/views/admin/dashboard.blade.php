<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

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
            max-width: 1250px;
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

        /* =========================================
   SEARCH & FILTER SECTION
========================================= */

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


/* =========================================
   NO RESULTS
========================================= */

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


/* =========================================
   RESPONSIVE
========================================= */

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

        .message {
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat {
            background: white;
            padding: 23px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.06);
        }

        .stat p {
            color: #6b7280;
            font-size: 14px;
        }

        .stat h2 {
            margin-top: 8px;
            font-size: 28px;
        }

        .table-box {
            background: white;
            border-radius: 12px;
            padding: 25px;
            overflow-x: auto;
            box-shadow: 0 3px 15px rgba(0,0,0,.06);
        }

        .table-box h2 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        th {
            background: #f9fafb;
            color: #6b7280;
            text-align: left;
            font-size: 13px;
            padding: 14px;
        }

        td {
            padding: 15px 14px;
            border-top: 1px solid #eee;
            font-size: 14px;
        }

        .status {
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .approved {
            background: #dcfce7;
            color: #166534;
        }

        .rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        .action-form {
            margin-bottom: 7px;
        }

        .approve {
            background: #16a34a;
            color: white;
            border: none;
            padding: 7px 11px;
            border-radius: 5px;
            cursor: pointer;
        }

        .reject {
            background: #dc2626;
            color: white;
            border: none;
            padding: 7px 11px;
            border-radius: 5px;
            cursor: pointer;
        }

        .delete {
            background: #374151;
            color: white;
            border: none;
            padding: 7px 11px;
            border-radius: 5px;
            cursor: pointer;
        }

        .reason {
            padding: 7px;
            width: 180px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-right: 5px;
        }

        .navigation {
            margin-top: 25px;
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .navigation a {
            text-decoration: none;
            background: #111827;
            color: white;
            padding: 10px 16px;
            border-radius: 7px;
        }

        @media(max-width:800px) {

            .navbar {
                padding: 0 20px;
            }

            .stats {
                grid-template-columns: repeat(2,1fr);
            }

            .container {
                padding: 0 15px;
            }
        }

    </style>

</head>

<body>


<nav class="navbar">

    <div class="logo">
        🎓 Student Management
    </div>

    <div class="nav-right">

        <span>
            {{ $user->name }}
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
            Admin Dashboard
        </h1>

        <p>
            Manage student admission applications.
        </p>

    </div>


    @if(session('success'))

        <div class="message">
            {{ session('success') }}
        </div>

    @endif


    @if($errors->any())

        <div class="error">

            @foreach($errors->all() as $error)

                <p>{{ $error }}</p>

            @endforeach

        </div>

    @endif


    @php

        $total = $admissions->count();

        $pending = $admissions->where('status','pending')->count();

        $approved = $admissions->where('status','approved')->count();

        $rejected = $admissions->where('status','rejected')->count();

    @endphp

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
    </div>



<br>


    <div class="stats">

        <div class="stat">
            <p>Total Applications</p>
            <h2>{{ $total }}</h2>
        </div>

        <div class="stat">
            <p>Pending</p>
            <h2>{{ $pending }}</h2>
        </div>

        <div class="stat">
            <p>Approved</p>
            <h2>{{ $approved }}</h2>
        </div>

        <div class="stat">
            <p>Rejected</p>
            <h2>{{ $rejected }}</h2>
        </div>

    </div>


    <div class="table-box">

        <h2>
            All Admissions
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
                        <th>Actions</th>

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

                                <span class="status {{ $admission->status }}">

                                    {{ ucfirst($admission->status) }}

                                </span>

                            </td>

                            <td>


                                @if($admission->status !== 'approved')

                                    <form
                                        class="action-form"
                                        method="POST"
                                        action="/admin/admission/{{ $admission->id }}/approve"
                                    >

                                        @csrf

                                        <button class="approve">
                                            Approve
                                        </button>

                                    </form>

                                @endif


                                @if($admission->status !== 'rejected')

                                    <form
                                        class="action-form"
                                        method="POST"
                                        action="/admin/admission/{{ $admission->id }}/reject"
                                    >

                                        @csrf

                                        <input
                                            class="reason"
                                            type="text"
                                            name="rejected_reason"
                                            placeholder="Rejection reason"
                                            required
                                        >

                                        <button class="reject">
                                            Reject
                                        </button>

                                    </form>

                                @endif


                                <form
                                    method="POST"
                                    action="/admin/admission/{{ $admission->id }}"
                                >

                                    @csrf

                                    @method('DELETE')

                                    <button class="delete">
                                        Delete
                                    </button>

                                </form>


                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        @else

            <p>
                No admissions found.
            </p>

        @endif

    </div>


    <div class="navigation">

        <a href="/teacher/dashboard">
            Teacher Dashboard
        </a>

        @if($user->role === 'principal')

            <a href="/principal/dashboard">
                Principal Dashboard
            </a>

        @endif

    </div>


</main>

</body>

</html>