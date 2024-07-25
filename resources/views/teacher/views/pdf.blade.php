// resources/views/pdf/report.blade.php
<!DOCTYPE html>
<html>
<head>
    <title>Student Report</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
        }
        .container {
            width: 100%;
            margin: 0 auto;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            font-weight: bold;
            display: block;
        }
        .form-group div {
            margin-top: 5px;
        }
        .form-group input[type="radio"],
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Student Report</h2>
    <div class="form-group">
        <label>Family Member ID:</label>
        <div>{{ $family_member_id }}</div>
    </div>
    <div class="form-group">
        <label>Teacher ID:</label>
        <div>{{ $teacher_id }}</div>
    </div>
    <div class="form-group">
        <label>Course Name:</label>
        <div>{{ $course_name }}</div>
    </div>
    <div class="form-group">
        <label>Month:</label>
        <div>{{ $month }}</div>
    </div>
    <div class="form-group">
        <label>Achievements:</label>
        <div>{{ $achievements }}</div>
    </div>
    <div class="form-group">
        <label>Learning Progress:</label>
        <div>{{ $learning_progress }}</div>
    </div>
    <div class="form-group">
        <label>Focus:</label>
        <div>{{ $focus }}</div>
    </div>
    <div class="form-group">
        <label>Homework Completion:</label>
        <div>{{ $homework_completion }}</div>
    </div>
    <div class="form-group">
        <label>Punctuality:</label>
        <div>{{ $punctuality }}</div>
    </div>
    <div class="form-group">
        <label>Rescheduled Sessions:</label>
        <div>{{ $rescheduled_sessions }}</div>
    </div>
    <div class="form-group">
        <label>Additional Support:</label>
        <div>{{ $additional_support }}</div>
    </div>
    <div class="form-group">
        <label>Learning Objectives:</label>
        <div>{{ $learning_objectives }}</div>
    </div>
</div>
</body>
</html>
