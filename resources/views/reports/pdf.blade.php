<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Attendance Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111827; }
        h1 { font-size: 20px; margin-bottom: 4px; }
        .meta { color: #6b7280; margin-bottom: 16px; }
        .summary { margin-bottom: 16px; width: 100%; border-collapse: collapse; }
        .summary td { border: 1px solid #e5e7eb; padding: 8px; }
        table.report { width: 100%; border-collapse: collapse; }
        table.report th, table.report td { border: 1px solid #e5e7eb; padding: 6px; text-align: left; }
        table.report th { background: #f8fafc; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Attendance Report</h1>
    <div class="meta">Generated at {{ now()->format('d M Y H:i') }}</div>

    <table class="summary">
        <tr>
            <td>Total Employees: {{ $summary['total_employees'] }}</td>
            <td>Total Attendance: {{ $summary['total_attendance'] }}</td>
            <td>Present: {{ $summary['total_present'] }}</td>
            <td>Late: {{ $summary['total_late'] }}</td>
        </tr>
        <tr>
            <td>Leave: {{ $summary['total_leave'] }}</td>
            <td>Permission: {{ $summary['total_permission'] }}</td>
            <td>Absent: {{ $summary['total_absent'] }}</td>
            <td></td>
        </tr>
    </table>

    <table class="report">
        <thead>
            <tr>
                <th>Attendance Date</th>
                <th>Employee Code</th>
                <th>Employee Name</th>
                <th>Position</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Working Duration</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $record)
                <tr>
                    <td>{{ $record->attendance_date?->format('d M Y') }}</td>
                    <td>{{ $record->employee?->employee_code }}</td>
                    <td>{{ $record->employee?->full_name }}</td>
                    <td>{{ $record->employee?->position }}</td>
                    <td>{{ $record->check_in?->format('H:i') ?? '-' }}</td>
                    <td>{{ $record->check_out?->format('H:i') ?? '-' }}</td>
                    <td>{{ $record->work_duration ? $record->work_duration.' minutes' : '-' }}</td>
                    <td>{{ ucfirst($record->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No attendance records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
