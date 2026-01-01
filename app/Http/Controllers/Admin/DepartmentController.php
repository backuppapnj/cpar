<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreDepartmentRequest;
use App\Http\Requests\Admin\UpdateDepartmentRequest;
use App\Models\Department;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class DepartmentController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        $this->authorize('viewAny', Department::class);

        $departments = Department::query()
            ->with('parent')
            ->withCount('users')
            ->when(request('search'), function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/Departments/Index', [
            'departments' => $departments,
            'filters' => request()->only(['search']),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        $this->authorize('create', Department::class);

        // Get all departments for parent selection
        $departments = Department::all(['id', 'name', 'parent_id']);

        return Inertia::render('Admin/Departments/Create', [
            'departments' => $departments,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDepartmentRequest $request): RedirectResponse
    {
        $department = Department::create([
            'name' => $request->name,
            'description' => $request->description,
            'parent_id' => $request->parent_id,
        ]);

        return redirect()
            ->route('admin.departments.index')
            ->with('success', "Departemen {$department->name} berhasil ditambahkan.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Department $department): Response
    {
        $this->authorize('view', $department);

        $department->load(['parent', 'children', 'users']);

        return Inertia::render('Admin/Departments/Show', [
            'department' => $department,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Department $department): Response
    {
        $this->authorize('update', $department);

        // Get all departments except current for parent selection
        $availableDepartments = Department::where('id', '!=', $department->id)
            ->get(['id', 'name', 'parent_id']);

        return Inertia::render('Admin/Departments/Edit', [
            'department' => $department,
            'departments' => $availableDepartments,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDepartmentRequest $request, Department $department): RedirectResponse
    {
        $department->update([
            'name' => $request->name,
            'description' => $request->description,
            'parent_id' => $request->parent_id,
        ]);

        return redirect()
            ->route('admin.departments.index')
            ->with('success', "Departemen {$department->name} berhasil diperbarui.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $department): RedirectResponse
    {
        $this->authorize('delete', $department);

        // Check if department has users
        if ($department->users()->count() > 0) {
            return redirect()
                ->route('admin.departments.index')
                ->with('error', "Departemen {$department->name} tidak dapat dihapus karena masih memiliki user.");
        }

        $name = $department->name;
        $department->delete();

        return redirect()
            ->route('admin.departments.index')
            ->with('success', "Departemen {$name} berhasil dihapus.");
    }
}
