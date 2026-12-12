<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HICU Homework Registration</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body{
            background:#f5f6fa;
        }
        .register-card{
            max-width:550px;
            margin:50px auto;
            background:#fff;
            padding:25px;
            border-radius:12px;
            box-shadow:0 2px 10px rgba(0,0,0,0.08);
        }
        .title{
            text-align:center;
            font-weight:700;
            margin-bottom:5px;
        }
        .subtitle{
            text-align:center;
            color:#777;
            font-size:13px;
            margin-bottom:20px;
        }
    </style>
</head>

<body>

<div class="register-card">

    <h3 class="title">HICU Homework Registration</h3>
    <p class="subtitle">Register as a student to access homework system</p>

    <form action="{{ route('hicu_homework_registration_store') }}" method="POST">
        @csrf

        <input type="text" class="form-control mt-2" name="student_name"
            placeholder="Enter student name" required>

        <input type="email" class="form-control mt-2" name="email"
            placeholder="Enter student email">

        @error('email')
            <span class="text-danger">{{ $message }}</span>
        @enderror

        <input type="text" class="form-control mt-2" name="phone_number"
            placeholder="Enter phone number">

        @error('phone_number')
            <span class="text-danger">{{ $message }}</span>
        @enderror
         <input type="password" class="form-control mt-2" name="password"
            placeholder="Enter your password" required>

        @error('password')
            <span class="text-danger">{{ $message }}</span>
        @enderror

        <select class="form-select mt-2" name="batch_name" required>
            <option value="">Select Student Batch</option>
            @foreach ($student_batch as $item)
                <option value="{{ $item->id }}">{{ $item->name }}</option>
            @endforeach
        </select>

        <select class="form-select mt-2" name="type_name" required>
            <option value="">Select Type</option>
            @foreach ($module_type as $item)
                <option value="{{ $item->name }}">{{ $item->name }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-primary w-100 mt-3">
            Register Student
        </button>

    </form>

</div>

</body>
</html>