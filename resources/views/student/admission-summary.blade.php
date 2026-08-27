<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admission Summary</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 850px;
            margin: 0 auto;
            background: white;
            padding: 35px;
            border-radius: 10px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        h2 {
            margin-top: 30px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }

        .row {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .label {
            width: 220px;
            font-weight: bold;
        }

        .value {
            flex: 1;
        }

        .buttons {
            display: flex;
            gap: 15px;
            margin-top: 35px;
        }

        button {
            padding: 12px 22px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        .edit {
            background: #ddd;
        }

        .confirm {
            background: #222;
            color: white;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Admission Summary</h1>

    <h2>Personal Information</h2>

    <div class="row">
        <div class="label">Date of Birth</div>
        <div class="value">
            {{ $validated['date_of_birth'] }}
        </div>
    </div>

    <div class="row">
        <div class="label">Gender</div>
        <div class="value">
            {{ $validated['gender'] }}
        </div>
    </div>

    <div class="row">
        <div class="label">Phone</div>
        <div class="value">
            {{ $validated['phone'] }}
        </div>
    </div>

    <div class="row">
        <div class="label">Address</div>
        <div class="value">
            {{ $validated['address'] }}
        </div>
    </div>

    <div class="row">
        <div class="label">City</div>
        <div class="value">
            {{ $validated['city'] }}
        </div>
    </div>

    <div class="row">
        <div class="label">State</div>
        <div class="value">
            {{ $validated['state'] }}
        </div>
    </div>

    <div class="row">
        <div class="label">Pincode</div>
        <div class="value">
            {{ $validated['pincode'] }}
        </div>
    </div>


    <h2>Parent / Guardian Information</h2>

    <div class="row">
        <div class="label">Parent Name</div>
        <div class="value">
            {{ $validated['parent_name'] }}
        </div>
    </div>

    <div class="row">
        <div class="label">Parent Phone</div>
        <div class="value">
            {{ $validated['parent_phone'] }}
        </div>
    </div>


    <h2>Academic Information</h2>

    <div class="row">
        <div class="label">10th Percentage</div>
        <div class="value">
            {{ $validated['tenth_percentage'] }}%
        </div>
    </div>

    <div class="row">
        <div class="label">12th Percentage</div>
        <div class="value">
            {{ $validated['twelfth_percentage'] }}%
        </div>
    </div>


    <h2>Course Information</h2>

    <div class="row">
        <div class="label">Course</div>
        <div class="value">
            {{ $course->name }}
        </div>
    </div>

    <div class="row">
        <div class="label">Course Code</div>
        <div class="value">
            {{ $course->code }}
        </div>
    </div>


    <div class="buttons">

        <button
            type="button"
            class="edit"
            onclick="history.back()">
            Edit Application
        </button>

        <form method="POST" action="/student/admission/submit">

        @csrf

        <input
            type="hidden"
            name="date_of_birth"
            value="{{ $validated['date_of_birth'] }}">

        <input
            type="hidden"
            name="gender"
            value="{{ $validated['gender'] }}">

        <input
            type="hidden"
            name="phone"
            value="{{ $validated['phone'] }}">

        <input
            type="hidden"
            name="address"
            value="{{ $validated['address'] }}">

        <input
            type="hidden"
            name="city"
            value="{{ $validated['city'] }}">

        <input
            type="hidden"
            name="state"
            value="{{ $validated['state'] }}">

        <input
            type="hidden"
            name="pincode"
            value="{{ $validated['pincode'] }}">

        <input
            type="hidden"
            name="parent_name"
            value="{{ $validated['parent_name'] }}">

        <input
            type="hidden"
            name="parent_phone"
            value="{{ $validated['parent_phone'] }}">

        <input
            type="hidden"
            name="tenth_percentage"
            value="{{ $validated['tenth_percentage'] }}">

        <input
            type="hidden"
            name="twelfth_percentage"
            value="{{ $validated['twelfth_percentage'] }}">

        <input
            type="hidden"
            name="course_id"
            value="{{ $validated['course_id'] }}">

        <form method="POST" action="/student/admission/submit">
    @csrf

    @foreach ($validated as $key => $value)
        <input
            type="hidden"
            name="{{ $key }}"
            value="{{ $value }}">
    @endforeach

    <button type="submit" class="confirm">
        Confirm & Submit
    </button>
</form>
    </form>


    </div>

</div>

</body>
</html>