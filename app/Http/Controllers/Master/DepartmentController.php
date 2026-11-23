<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\DepartmentRequest;
use App\Models\Department;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Department::withCount(['users', 'assets'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
        }

        $departments = $query->paginate(10)->withQueryString();
        return view('master.departments.index', compact('departments'));
    }

    public function store(DepartmentRequest $request): RedirectResponse
    {
        $dept = Department::create($request->validated());
        AuditService::log('department_created', $dept, null, $dept->toArray());
        return back()->with('success', 'Departemen berhasil ditambahkan.');
    }

    public function update(DepartmentRequest $request, Department $department): RedirectResponse
    {
        $old = $department->toArray();
        $department->update($request->validated());
        AuditService::log('department_updated', $department, $old, $department->toArray());
        return back()->with('success', 'Departemen berhasil diperbarui.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        $old = $department->toArray();
        $department->delete();
        AuditService::log('department_deleted', $department, $old, null);
        return back()->with('success', 'Departemen berhasil dihapus.');
    }
}
