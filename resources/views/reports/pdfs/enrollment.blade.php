<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Enrollment Report</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; }
        h1 { color: #1D4ED8; font-size: 18px; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th { background: #1D4ED8; color: white; padding: 6px; text-align: left; font-size: 9px; }
        td { padding: 5px 6px; border-bottom: 1px solid #e2e8f0; font-size: 9px; }
        .footer { text-align: center; color: #666; font-size: 8px; margin-top: 20px; }
    </style>
</head>
<body>
    <h1>Enrollment Summary Report</h1>
    <p style="text-align:center;font-size:10px;color:#666;">Huye University, Huye District, Rwanda</p>
    <table>
        <thead>
            <tr>
                <th>Course Code</th>
                <th>Course Name</th>
                <th>Enrolled Students</th>
            </tr>
        </thead>
        <tbody>
            @foreach($totalByCourse as $course)
            <tr>
                <td>{{ $course->course_code }}</td>
                <td>{{ $course->course_name }}</td>
                <td>{{ $course->registrations_count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">Generated on {{ now()->format('F d, Y') }}</div>
</body>
</html>
