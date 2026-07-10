<?php

namespace App\Http\Controllers;

use App\Http\Requests\Attendance\CheckInRequest;
use App\Http\Requests\Attendance\CheckOutRequest;
use App\Models\AttendanceRecord;
use App\Services\AttendanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function __construct(
        private readonly AttendanceService $attendanceService
    ) {
    }

    public function index(Request $request): View
    {
        return view('attendance.index', [
            'attendanceRecords' => $this->attendanceService->getMonitoring($request),
            'employees' => $this->attendanceService->getEmployeesForFilter(),
            'filters' => $request->only(['keyword', 'employee', 'status', 'start_date', 'end_date']),
        ]);
    }

    public function history(Request $request): View
    {
        return view('attendance.history', [
            'attendanceRecords' => $this->attendanceService->getHistory($request->user(), $request),
            'todayAttendance' => $this->attendanceService->getTodayAttendance($request->user()),
            'filters' => $request->only(['start_date', 'end_date']),
        ]);
    }

    public function show(AttendanceRecord $attendanceRecord): View
    {
        return view('attendance.show', [
            'attendanceRecord' => $this->attendanceService->getDetail($attendanceRecord),
        ]);
    }

    public function checkIn(CheckInRequest $request): RedirectResponse
    {
        $this->attendanceService->checkIn($request->user());

        return back()->with('success', 'Check In successful.');
    }

    public function checkOut(CheckOutRequest $request): RedirectResponse
    {
        $this->attendanceService->checkOut($request->user());

        return back()->with('success', 'Check Out successful.');
    }
}
