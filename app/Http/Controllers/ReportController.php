<?php

namespace App\Http\Controllers;

use App\Exports\AttendanceExport;
use App\Http\Requests\Report\AttendanceReportRequest;
use App\Http\Requests\Report\DailyReportRequest;
use App\Http\Requests\Report\EmployeeReportRequest;
use App\Http\Requests\Report\MonthlyReportRequest;
use App\Models\Employee;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportService $reportService
    ) {
    }

    /**
     * Redirect /reports to the attendance report.
     */
    public function index(): \Illuminate\Http\RedirectResponse
    {
        return redirect()->route('reports.attendance');
    }

    /**
     * Display the attendance report with search, filter, summary, and pagination.
     */
    public function attendance(AttendanceReportRequest $request): View
    {
        Log::info('Generate Attendance Report', [
            'filters' => $request->validated(),
            'user_id' => $request->user()?->id,
        ]);

        return view('reports.index', [
            'attendanceRecords' => $this->reportService->getAttendanceReport($request),
            'summary'           => $this->reportService->getSummary($request),
            'employees'         => $this->reportService->getEmployeesForFilter(),
            'filters'           => $request->only(['keyword', 'employee', 'status', 'start_date', 'end_date']),
        ]);
    }

    /**
     * Display the daily report for a given date.
     */
    public function daily(DailyReportRequest $request): View
    {
        $date = $request->string('date', now()->toDateString())->toString();

        Log::info('Generate Daily Report', [
            'date' => $date,
            'user_id' => $request->user()?->id,
        ]);

        return view('reports.daily', [
            'report'  => $this->reportService->getDailyReport($date),
            'filters' => ['date' => $date],
        ]);
    }

    /**
     * Display the monthly report for a given year and month.
     */
    public function monthly(MonthlyReportRequest $request): View
    {
        $year  = $request->integer('year', (int) now()->format('Y'));
        $month = $request->integer('month', (int) now()->format('n'));

        Log::info('Generate Monthly Report', [
            'year' => $year,
            'month' => $month,
            'user_id' => $request->user()?->id,
        ]);

        return view('reports.monthly', [
            'report'  => $this->reportService->getMonthlyReport($year, $month),
            'filters' => ['year' => $year, 'month' => $month],
        ]);
    }

    /**
     * Display the attendance history report for a specific employee.
     */
    public function employee(Employee $employee, EmployeeReportRequest $request): View
    {
        return view('reports.employee', [
            'employee'          => $employee,
            'attendanceRecords' => $this->reportService->getEmployeeReport($employee, $request),
            'employees'         => $this->reportService->getEmployeesForFilter(),
            'filters'           => $request->only(['start_date', 'end_date']),
        ]);
    }

    /**
     * Export the filtered attendance report as a PDF download.
     */
    public function exportPdf(AttendanceReportRequest $request): Response
    {
        $records = $this->reportService->getExportData($request);
        $summary = $this->reportService->getSummary($request);
        $filters = $request->only(['keyword', 'employee', 'status', 'start_date', 'end_date']);

        Log::info('Export PDF', [
            'filters' => $request->validated(),
            'user_id' => $request->user()?->id,
        ]);

        $pdf = Pdf::loadView('reports.pdf', compact('records', 'summary', 'filters'))
            ->setPaper('a4', 'landscape');

        $filename = 'attendance-report-' . now()->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Export the filtered attendance report as an Excel download.
     */
    public function exportExcel(AttendanceReportRequest $request): BinaryFileResponse
    {
        $records  = $this->reportService->getExportData($request);
        $filename = 'attendance-report-' . now()->format('Y-m-d') . '.xlsx';

        Log::info('Export Excel', [
            'filters' => $request->validated(),
            'user_id' => $request->user()?->id,
        ]);

        return Excel::download(new AttendanceExport($records), $filename);
    }
}
