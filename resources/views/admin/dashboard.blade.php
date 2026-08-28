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

    <form method="GET" action="/admin/dashboard">

    <input
        type="text"
        name="search"
        placeholder="Search student by name..."
        value="{{ request('search') }}"
    >

    <button type="submit">
        Search
    </button>

    @if(request('search'))
        <a href="/admin/dashboard">
            Clear
        </a>
    @endif

</form>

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