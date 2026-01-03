<?php

namespace App\Http\Controllers\Api;

use App\Models\Employee;
use App\Models\Payroll;
use App\Services\PayrollService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PayrollController extends ApiController
{
    public function __construct(private PayrollService $service)
    {
    }

    public function generate(Request $request, Employee $employee)
    {
        $this->authorize('generate', [Payroll::class, $employee]);

        $month = $request->input('month');
        $year = $request->input('year');

        $payroll = $this->service->generate($employee, $month, $year, Auth::id());

        return $this->createdResponse($payroll->load('items'));
    }
}
