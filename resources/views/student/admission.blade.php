<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Admission Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        h2 {
            margin-top: 30px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea {
            height: 100px;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            background: #222;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
        }

        button:hover {
            background: #444;
        }
    </style>

</head>
<body>
    <div class="container">
        <h1> Student Admission Form</h1>
        <form method="POST" action="/student/admission/review">
            @csrf

            <h2> Personal Information </h2>
            <div class="form-group">
                <label>Date of Birth: </label>
                <input type="date" name="date_of_birth" required>
            </div>

            <div class="form-group">
            <label>Gender</label>

            <select name="gender">
                <option value="">Select Gender</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
            </select>
        </div>

        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone">
        </div>

        <div class="form-group">
            <label>Address</label>
            <textarea name="address"></textarea>
        </div>

        <div class="form-group">
            <label>City</label>
            <input type="text" name="city">
        </div>

        <div class="form-group">
            <label>State</label>
            <input type="text" name="state">
        </div>

        <div class="form-group">
            <label>Pincode</label>
            <input type="text" name="pincode">
        </div>


        <h2>Parent / Guardian Information</h2>

        <div class="form-group">
            <label>Parent / Guardian Name</label>
            <input type="text" name="parent_name">
        </div>

        <div class="form-group">
            <label>Parent / Guardian Phone</label>
            <input type="text" name="parent_phone">
        </div>


        <h2>Academic Information</h2>

        <div class="form-group">
            <label>10th Percentage</label>
            <input type="number" name="tenth_percentage"
                   step="0.01" min="0" max="100">
        </div>

        <div class="form-group">
            <label>12th Percentage</label>
            <input type="number" name="twelfth_percentage"
                   step="0.01" min="0" max="100">
        </div>


        <h2>Course</h2>

        <div class="form-group">
            <label>Select Course</label>

            <select name="course_id">

                <option value="">Select Course</option>

                @foreach($courses as $course)

                    <option value="{{ $course->id }}">
                        {{ $course->name }}
                    </option>

                @endforeach

            </select>
        </div>


        <button type="submit">
            Review Application
        </button>

    </form>

</div>

</body>
</html>