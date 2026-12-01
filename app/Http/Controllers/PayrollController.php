<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PayrollController extends Controller
{
    // Display payroll records according to the user's role
    public function index()
    {
        $user = auth()->user();

        $query = Payroll::with('employee')->latest();

        if ($user->role === 'Employee') {
            $employee = Employee::where('email', $user->email)->first();

            $payrolls = $employee
                ? $query->where('employee_id', $employee->id)->get()
                : collect();
        } else {
            $payrolls = $query->get();
        }

        return view('payroll.index', compact('payrolls'));
    }

    // Display the Add Payroll form
    public function create()
    {
        $employees = Employee::all();

        return view('payroll.create', compact('employees'));
    }

    // Save a new payroll record
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'payroll_month' => [
                'required',
                'regex:/^\d{4}-(0[1-9]|1[0-2])$/',
                Rule::unique('payrolls', 'payroll_month')
                    ->where('employee_id', $request->employee_id),
            ],
            'basic_salary' => 'required|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'payment_date' => 'nullable|date',
            'payment_status' => 'required|in:Pending,Paid',
            'notes' => 'nullable|string',
        ]);

        $validated['allowances'] = $validated['allowances'] ?? 0;
        $validated['bonus'] = $validated['bonus'] ?? 0;
        $validated['deductions'] = $validated['deductions'] ?? 0;

        $validated['net_salary'] =
            $validated['basic_salary']
            + $validated['allowances']
            + $validated['bonus']
            - $validated['deductions'];

        if ($validated['net_salary'] < 0) {
            return back()
                ->withErrors([
                    'deductions' => 'Deductions cannot exceed the total earnings.'
                ])
                ->withInput();
        }

        Payroll::create($validated);

        return redirect('/payroll')
            ->with('success', 'Payroll record added successfully!');
    }

    // Display the Edit Payroll form
    public function edit($id)
    {
        $payroll = Payroll::findOrFail($id);
        $employees = Employee::all();

        return view('payroll.edit', compact('payroll', 'employees'));
    }

    // Update an existing payroll record
    public function update(Request $request, $id)
    {
        $payroll = Payroll::findOrFail($id);

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'payroll_month' => [
                'required',
                'regex:/^\d{4}-(0[1-9]|1[0-2])$/',
                Rule::unique('payrolls', 'payroll_month')
                    ->where('employee_id', $request->employee_id)
                    ->ignore($payroll->id),
            ],
            'basic_salary' => 'required|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'payment_date' => 'nullable|date',
            'payment_status' => 'required|in:Pending,Paid',
            'notes' => 'nullable|string',
        ]);

        $validated['allowances'] = $validated['allowances'] ?? 0;
        $validated['bonus'] = $validated['bonus'] ?? 0;
        $validated['deductions'] = $validated['deductions'] ?? 0;

        $validated['net_salary'] =
            $validated['basic_salary']
            + $validated['allowances']
            + $validated['bonus']
            - $validated['deductions'];

        if ($validated['net_salary'] < 0) {
            return back()
                ->withErrors([
                    'deductions' => 'Deductions cannot exceed the total earnings.'
                ])
                ->withInput();
        }

        $payroll->update($validated);

        return redirect('/payroll')
            ->with('success', 'Payroll record updated successfully!');
    }

    // Delete an existing payroll record
    public function destroy($id)
    {
        $payroll = Payroll::findOrFail($id);

        $payroll->delete();

        return redirect('/payroll')
            ->with('success', 'Payroll record deleted successfully!');
    }
}
