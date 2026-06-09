<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Transcript - {{ $student->student_number }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; }
        .header { text-align: center; margin-bottom: 25px; border-bottom: 3px solid #1D4ED8; padding-bottom: 15px; }
        .header h1 { color: #1D4ED8; font-size: 22px; margin: 0; }
        .header p { color: #666; margin: 3px 0; font-size: 11px; }
        .info { margin: 15px 0; padding: 10px; background: #f8fafc; }
        .info td { padding: 3px 8px; font-size: 11px; }
        .info .label { color: #666; width: 140px; }
        .info .value { font-weight: bold; color: #333; }
        table.records { width: 100%; border-collapse: collapse; margin: 15px 0; }
        table.records th { background: #1D4ED8; color: white; padding: 8px; text-align: left; font-size: 10px; }
        table.records td { padding: 6px 8px; border-bottom: 1px solid #e2e8f0; font-size: 10px; }
        table.records tr:nth-child(even) { background: #f8fafc; }
        .summary { margin-top: 15px; text-align: right; padding: 10px; border-top: 1px solid #e2e8f0; }
        .summary p { margin: 3px 0; font-size: 12px; }
        .footer { margin-top: 25px; text-align: center; color: #666; font-size: 9px; border-top: 1px solid #e2e8f0; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>HUYE UNIVERSITY</h1>
        <p>Huye District, Rwanda</p>
        <p><strong>Academic Transcript</strong></p>
    </div>

    <table class="info" width="100%">
        <tr><td class="label">Student Name:</td><td class="value">{{ $student->full_name }}</td></tr>
        <tr><td class="label">Student Number:</td><td class="value">{{ $student->student_number }}</td></tr>
        <tr><td class="label">Program:</td><td class="value">{{ $student->program->program_name ?? 'N/A' }}</td></tr>
        <tr><td class="label">Department:</td><td class="value">{{ $student->program->department->name ?? 'N/A' }}</td></tr>
    </table>

    <table class="records">
        <thead>
            <tr>
                <th>Code</th>
                <th>Course Name</th>
                <th>Credits</th>
                <th>Marks</th>
                <th>Grade</th>
                <th>GP</th>
            </tr>
        </thead>
        <tbody>
            @foreach($records as $record)
            <tr>
                <td>{{ $record->course->course_code }}</td>
                <td>{{ $record->course->course_name }}</td>
                <td>{{ $record->course->credits }}</td>
                <td>{{ $record->marks }}</td>
                <td>{{ $record->grade }}</td>
                <td>{{ number_format($record->grade_point, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <p><strong>Total Credits Attempted:</strong> {{ $totalCredits }}</p>
        <p><strong>Cumulative GPA:</strong> {{ number_format($gpa, 2) }}</p>
    </div>

    <div class="footer">
        <p>Generated on: {{ now()->format('F d, Y') }} | Huye University Course Registration System</p>
        <p>This is a computer-generated official document.</p>
    </div>
</body>
</html>
