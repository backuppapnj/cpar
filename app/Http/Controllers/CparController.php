<?php

namespace App\Http\Controllers;

use App\Enums\CparStatus;
use App\Http\Requests\StoreCparRequest;
use App\Http\Requests\UpdateCparRequest;
use App\Models\Category;
use App\Models\Cpar;
use App\Models\Department;
use App\Services\CparService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CparController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        private readonly CparService $cparService
    ) {}

    /**
     * Display a listing of CPARs with search and filter capabilities.
     */
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Cpar::class);

        $query = Cpar::query()
            ->with(['reporter', 'category', 'department', 'assignedUser'])
            ->orderBy('created_at', 'desc');

        // Search by ticket number or description
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // Filter by category
        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        // Filter by department
        if ($departmentId = $request->input('department_id')) {
            $query->where('department_id', $departmentId);
        }

        // Filter by urgency level
        if ($urgencyLevel = $request->input('urgency_level')) {
            $query->where('urgency_level', $urgencyLevel);
        }

        // Filter by creator (for My CPARs view)
        if ($request->boolean('my_cpars')) {
            $query->where('reporter_id', $request->user()->id);
        }

        // Filter by assigned user (for Assigned to Me view)
        if ($request->boolean('assigned_to_me')) {
            $query->where('assigned_to', $request->user()->id);
        }

        $cpars = $query->paginate(15)->withQueryString();

        return Inertia::render('Cpar/Index', [
            'cpars' => $cpars,
            'filters' => $request->only([
                'search',
                'status',
                'category_id',
                'department_id',
                'urgency_level',
                'my_cpars',
                'assigned_to_me',
            ]),
        ]);
    }

    /**
     * Show the form for creating a new CPAR.
     */
    public function create(): Response
    {
        $this->authorize('create', Cpar::class);

        return Inertia::render('Cpar/Create', [
            'categories' => Category::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created CPAR in storage.
     */
    public function store(StoreCparRequest $request): RedirectResponse
    {
        $this->authorize('create', Cpar::class);

        $cpar = $this->cparService->createCpar(
            $request->validated(),
            $request->file('attachments', []),
            $request->user()
        );

        return redirect()
            ->route('cpar.show', $cpar)
            ->with('success', 'CPAR berhasil dibuat dengan nomor tiket: '.$cpar->ticket_number);
    }

    /**
     * Display the specified CPAR.
     */
    public function show(Cpar $cpar): Response
    {
        $this->authorize('view', $cpar);

        $cpar->load([
            'reporter',
            'category',
            'department',
            'assignedUser',
            'approvals.user',
            'comments.user',
            'attachments',
        ]);

        return Inertia::render('Cpar/Show', [
            'cpar' => $cpar,
        ]);
    }

    /**
     * Show the form for editing the specified CPAR.
     */
    public function edit(Cpar $cpar): Response
    {
        // Only allow editing if CPAR is in draft status
        if ($cpar->status !== CparStatus::Draft) {
            abort(403, 'Hanya CPAR berstatus Draft yang dapat diedit.');
        }

        $this->authorize('update', $cpar);

        $cpar->load(['category', 'department', 'reporter', 'attachments']);

        return Inertia::render('Cpar/Edit', [
            'cpar' => $cpar,
        ]);
    }

    /**
     * Update the specified CPAR in storage.
     */
    public function update(UpdateCparRequest $request, Cpar $cpar): RedirectResponse
    {
        $this->authorize('update', $cpar);

        // Only allow updating if CPAR is in draft status
        if ($cpar->status !== CparStatus::Draft) {
            return back()->with('error', 'Hanya CPAR berstatus Draft yang dapat diedit.');
        }

        $data = $request->validated();

        // Handle new attachments if provided
        if ($request->hasFile('attachments')) {
            $attachments = $request->file('attachments');
            foreach ($attachments as $file) {
                $this->cparService->uploadAttachment($cpar, $file);
            }
        }

        // Update basic fields
        $cpar->update(array_filter($data, fn ($key) => $key !== 'attachments', ARRAY_FILTER_USE_KEY));

        return redirect()
            ->route('cpar.show', $cpar)
            ->with('success', 'CPAR berhasil diperbarui.');
    }

    /**
     * Update progress (RCA, corrective action, preventive action) for the CPAR.
     */
    public function updateProgress(UpdateCparRequest $request, Cpar $cpar): RedirectResponse
    {
        $this->authorize('update', $cpar);

        // Validate that CPAR is in appropriate status for progress updates
        $allowedStatuses = [
            CparStatus::Investigating,
            CparStatus::Verifying,
        ];

        if (! in_array($cpar->status, $allowedStatuses)) {
            return back()->with('error', 'Status CPAR tidak sesuai untuk update progress.');
        }

        $data = $request->validated();

        // Update RCA and action fields
        $updateData = array_filter([
            'root_cause_analysis' => $data['root_cause_analysis'] ?? null,
            'corrective_action' => $data['corrective_action'] ?? null,
            'preventive_action' => $data['preventive_action'] ?? null,
        ]);

        $cpar->update($updateData);

        // Handle new attachments if provided
        if ($request->hasFile('attachments')) {
            $attachments = $request->file('attachments');
            foreach ($attachments as $file) {
                $this->cparService->uploadAttachment($cpar, $file);
            }
        }

        return redirect()
            ->route('cpar.show', $cpar)
            ->with('success', 'Progress CPAR berhasil diperbarui.');
    }

    /**
     * Remove the specified CPAR from storage.
     */
    public function destroy(Cpar $cpar): RedirectResponse
    {
        $this->authorize('delete', $cpar);

        // Only allow deletion if CPAR is in draft status
        if ($cpar->status !== CparStatus::Draft) {
            return back()->with('error', 'Hanya CPAR berstatus Draft yang dapat dihapus.');
        }

        $ticketNumber = $cpar->ticket_number;
        $cpar->delete();

        return redirect()
            ->route('cpar.index')
            ->with('success', "CPAR {$ticketNumber} berhasil dihapus.");
    }
}
