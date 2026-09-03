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

    .text-danger {
        display: block;
        color: red;
        margin-top: 5px;
        font-size: 14px;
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

<h1>Student Admission Form</h1>

<form method="POST" action="/student/admission/review">

    @csrf

    <h2>Personal Information</h2>

    <!-- Date of Birth -->
    <div class="form-group">

        <label>Date of Birth:</label>

        <input
            type="date"
            name="date_of_birth"
            value="{{ old('date_of_birth') }}"
        >

        @error('date_of_birth')
            <span class="text-danger">{{ $message }}</span>
        @enderror

    </div>


    <!-- Gender -->
    <div class="form-group">

        <label>Gender</label>

        <select name="gender">

            <option value="">Select Gender</option>

            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>
                Male
            </option>

            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>
                Female
            </option>

            <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>
                Other
            </option>

        </select>

        @error('gender')
            <span class="text-danger">{{ $message }}</span>
        @enderror

    </div>


    <!-- Phone -->
    <div class="form-group">

        <label>Phone Number</label>

        <input
            type="text"
            name="phone"
            value="{{ old('phone') }}"
        >

        @error('phone')
            <span class="text-danger">{{ $message }}</span>
        @enderror

    </div>


    <!-- Address -->
    <div class="form-group">

        <label>Address</label>

        <textarea name="address">{{ old('address') }}</textarea>

        @error('address')
            <span class="text-danger">{{ $message }}</span>
        @enderror

    </div>


    <!-- City -->
    <div class="form-group">

        <label>City</label>

        <input
            type="text"
            name="city"
            value="{{ old('city') }}"
        >

        @error('city')
            <span class="text-danger">{{ $message }}</span>
        @enderror

    </div>


    <!-- State -->
    <div class="form-group">

        <label>State</label>

        <input
            type="text"
            name="state"
            value="{{ old('state') }}"
        >

        @error('state')
            <span class="text-danger">{{ $message }}</span>
        @enderror

    </div>


    <!-- Pincode -->
    <div class="form-group">

        <label>Pincode</label>

        <input
            type="text"
            name="pincode"
            value="{{ old('pincode') }}"
        >

        @error('pincode')
            <span class="text-danger">{{ $message }}</span>
        @enderror

    </div>


    <h2>Parent / Guardian Information</h2>


    <!-- Parent Name -->
    <div class="form-group">

        <label>Parent / Guardian Name</label>

        <input
            type="text"
            name="parent_name"
            value="{{ old('parent_name') }}"
        >

        @error('parent_name')
            <span class="text-danger">{{ $message }}</span>
        @enderror

    </div>


    <!-- Parent Phone -->
    <div class="form-group">

        <label>Parent / Guardian Phone</label>

        <input
            type="text"
            name="parent_phone"
            value="{{ old('parent_phone') }}"
        >

        @error('parent_phone')
            <span class="text-danger">{{ $message }}</span>
        @enderror

    </div>


    <h2>Academic Information</h2>


    <!-- 10th Percentage -->
    <div class="form-group">

        <label>10th Percentage</label>

        <input
            type="number"
            name="tenth_percentage"
            value="{{ old('tenth_percentage') }}"
            step="0.01"
            min="0"
            max="100"
        >

        @error('tenth_percentage')
            <span class="text-danger">{{ $message }}</span>
        @enderror

    </div>


    <!-- 12th Percentage -->
    <div class="form-group">

        <label>12th Percentage</label>

        <input
            type="number"
            name="twelfth_percentage"
            value="{{ old('twelfth_percentage') }}"
            step="0.01"
            min="0"
            max="100"
        >

        @error('twelfth_percentage')
            <span class="text-danger">{{ $message }}</span>
        @enderror

    </div>


    <h2>Course</h2>


    <!-- Course -->
    <div class="form-group">

        <label>Select Course</label>

        <select name="course_id">

            <option value="">Select Course</option>

            @foreach($courses as $course)

                <option
                    value="{{ $course->id }}"
                    {{ old('course_id') == $course->id ? 'selected' : '' }}
                >
                    {{ $course->name }}
                </option>

            @endforeach

        </select>

        @error('course_id')
            <span class="text-danger">{{ $message }}</span>
        @enderror

    </div>


    <button type="submit">
        Review Application
    </button>

</form>
```

</div>

</body>
</html>
