<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Exam Result</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>

    <h2>Student Exam Result</h2>

    <p><strong>Student:</strong> {{ $exam_result->user->name }}</p>
    <p><strong>Grade:</strong> {{ $exam_result->grade->name }}</p>
    <p><strong>Exam:</strong> {{ $exam_result->exam_month }}/{{ $exam_result->exam_year }}</p>
    <p><strong>Total Marks:</strong> {{ $exam_result->total_marks }}</p>
    <p><strong>Remark:</strong> {{ $exam_result->remark }}</p>

    <h3>Subject Marks</h3>

    <table>
        <thead>
            <tr>
                <th>Subject</th>
                <th>Mark</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($exam_result->subjects as $subject)
                <tr>
                    <td>{{ $subject->course->subject->name }}</td>
                    <td>{{ $subject->mark }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
