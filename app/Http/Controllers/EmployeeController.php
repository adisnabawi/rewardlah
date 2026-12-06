<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $employees = User::with('department')
            ->withSum('sender', 'points')
            ->withSum('receiver', 'points')
            ->where('company_id', $request->user()->company_id)
            ->where('level', User::LEVEL_EMPLOYEE)
            ->orderBy('name')
            ->paginate(10);

        return view('employee.index', compact('employees'));
    }

    public function create(Request $request): View
    {
        $departments = Department::where('company_id', $request->user()->company_id)
            ->orderBy('name')
            ->get();

        return view('employee.create', compact('departments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $companyId = $request->user()->company_id;

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'department_id' => [
                'required', 'integer',
                Rule::exists('departments', 'id')->where('company_id', $companyId),
            ],
            'password' => ['required', Password::defaults()],
        ]);

        try {
            $employee = new User($data);
            $employee->forceFill([
                'level' => User::LEVEL_EMPLOYEE,
                'points' => 0,
                'company_id' => $companyId,
            ])->save();
        } catch (\Throwable $th) {
            Log::error('Create employee error: '.$th->getMessage());

            return redirect()->route('dashboard.employee.create')
                ->withInput($request->except('password'))
                ->with('error', 'Something went wrong. Please try again later.');
        }

        return redirect()->route('dashboard.employee')->with('success', 'Employee created successfully');
    }
}
