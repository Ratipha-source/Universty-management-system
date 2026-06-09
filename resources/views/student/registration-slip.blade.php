<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Registration Slip - {{ $student->student_number }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #1D4ED8; padding-bottom: 20px; }
        .header h1 { color: #1D4ED8; font-size: 24px; margin: 0; }
        .header h2 { color: #333; font-size: 16px; margin: 5px 0; font-weight: normal; }
        .header p { color: #666; font-size: 12px; margin: 2px 0; }
        .student-info { margin-bottom: 20px; padding: 15px; background: #f8fafc; border-radius: 8px; }
        .student-info table { width: 100%; }
        .student-info td { padding: 4px 10px; font-size: 12px; }
        .student-info .label { color: #666; width: 150px; }
        .student-info .value { color: #333; font-weight: bold; }
        table.courses { width: 100%; border-collapse: collapse; margin: 20px 0; }
        table.courses th { background: #1D4ED8; color: white; padding: 10px; text-align: left; font-size: 12px; }
        table.courses td { padding: 8px 10px; border-bottom: 1px solid #e2e8f0; font-size: 11px; }
        table.courses tr:nth-child(even) { background: #f8fafc; }
        .footer { margin-top: 30px; text-align: center; color: #666; font-size: 10px; border-top: 1px solid #e2e8f0; padding-top: 15px; }
        .total { text-align: right; font-weight: bold; margin-top: 10px; font-size: 13px; }
        .stamp { margin-top: 30px; }
        .stamp td { padding: 5px 20px; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>HUYE UNIVERSITY</h1>
        <h2>Huye District, Rwanda</h2>
        <p>Course Registration Slip</p>
        @if($currentYear)
        <p>Academic Year: {{ $currentYear->year_name }}</p>
        @endif
    </div>

    <div class="student-info">
        <table>
            <tr><td class="label">Student Name:</td><td class="value">{{ $student->full_name }}</td></tr>
            <tr><td class="label">Student Number:</td><td class="value">{{ $student->student_number }}</td></tr>
            <tr><td class="label">Program:</td><td class="value">{{ $student->program->program_name ?? 'N/A' }}</td></tr>
            <tr><td class="label">Department:</td><td class="value">{{ $student->program->department->name ?? 'N/A' }}</td></tr>
            <tr><td class="label">Academic Year:</td><td class="value">{{ $student->academic_year }}</td></tr>
        </table>
    </div>

    <h3 style="color: #1D4ED8; font-size: 14px;">Registered Courses</h3>
    <table class="courses">
        <thead>
            <tr>
                <th>#</th>
                <th>Course Code</th>
                <th>Course Name</th>
                <th>Credits</th>
                <th>Semester</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registrations as $index => $reg)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $reg->course->course_code }}</td>
                <td>{{ $reg->course->course_name }}</td>
                <td>{{ $reg->course->credits }}</td>
                <td>{{ $reg->semester }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total">
        Total Credits: {{ $registrations->sum(fn($r) => $r->course->credits) }}
    </div>

    <table class="stamp" width="100%">
        <tr>
            <td align="left">
                <br><br>
                _________________________<br>
                Student Signature
            </td>
            <td align="right">
                <br><br>
                _________________________<br>
                Registrar Signature
            </td>
        </tr>
    </table>

    <div class="footer">
        <p>Generated on: {{ now()->format('F d, Y') }} | Huye University Course Registration System</p>
        <p>This is a computer-generated document. No signature required.</p>
    </div>
</body>
</html>
