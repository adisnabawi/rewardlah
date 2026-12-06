<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(Request $request): View
    {
        $departments = Department::where('company_id', $request->user()->company_id)
            ->withCount('users')
            ->withSum('users', 'points')
            ->orderBy('name')
            ->paginate(10);

        return view('department.index', compact('departments'));
    }

    public function create(): View
    {
        return view('department.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $companyId = $request->user()->company_id;

        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('departments', 'name')->where('company_id', $companyId),
            ],
            // Strict hex colour: the value is rendered inside a style attribute.
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ], [
            'name.unique' => 'Department already exist',
        ]);

        Department::create($data + ['company_id' => $companyId]);

        return redirect()->route('dashboard.department')->with('success', 'Department created');
    }
}
