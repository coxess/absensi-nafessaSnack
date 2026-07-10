<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeaveRequest\ApproveLeaveRequest;
use App\Http\Requests\LeaveRequest\RejectLeaveRequest;
use App\Http\Requests\LeaveRequest\StoreLeaveRequest;
use App\Models\LeaveRequest;
use App\Services\LeaveRequestService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaveRequestController extends Controller
{
    public function __construct(
        private readonly LeaveRequestService $leaveRequestService
    ) {
    }

    /**
     * Display a listing of the resource for admin (monitoring).
     */
    public function index(Request $request): View
    {
        return view('leave.index', [
            'leaveRequests' => $this->leaveRequestService->getMonitoringList($request),
            'filters' => $request->only(['keyword', 'status', 'start_date', 'end_date']),
        ]);
    }

    /**
     * Display employee's own leave request history.
     */
    public function my(Request $request): View
    {
        return view('leave.index', [
            'leaveRequests' => $this->leaveRequestService->getEmployeeHistory($request->user(), $request),
            'filters' => $request->only(['status', 'start_date', 'end_date']),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('leave.create', [
            'leaveRequest' => new LeaveRequest(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLeaveRequest $request): RedirectResponse
    {
        $this->leaveRequestService->create($request->user(), $request->validated());

        return redirect()
            ->route('leave-requests.my')
            ->with('success', 'Leave request submitted successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id, Request $request): View
    {
        return view('leave.show', [
            'leaveRequest' => $this->leaveRequestService->getDetail($id, $request->user()),
        ]);
    }

    /**
     * Approve the specified leave request.
     */
    public function approve(int $id, ApproveLeaveRequest $request): RedirectResponse
    {
        $this->leaveRequestService->approve($id, $request->validated());

        return redirect()
            ->back()
            ->with('success', 'Leave request updated successfully.');
    }

    /**
     * Reject the specified leave request.
     */
    public function reject(int $id, RejectLeaveRequest $request): RedirectResponse
    {
        $this->leaveRequestService->reject($id, $request->validated());

        return redirect()
            ->back()
            ->with('success', 'Leave request updated successfully.');
    }

    /**
     * Cancel/Remove the specified leave request.
     */
    public function destroy(int $id, Request $request): RedirectResponse
    {
        $this->leaveRequestService->cancel($id, $request->user());

        return redirect()
            ->route('leave-requests.my')
            ->with('success', 'Leave request cancelled successfully.');
    }
}
