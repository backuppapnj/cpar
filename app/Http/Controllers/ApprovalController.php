<?php

namespace App\Http\Controllers;

use App\Models\Cpar;
use App\Services\ApprovalService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApprovalController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        private readonly ApprovalService $approvalService
    ) {}

    /**
     * Process an approval decision for a CPAR.
     */
    public function approve(Request $request, Cpar $cpar): RedirectResponse
    {
        $this->authorize('approve', $cpar);

        $validated = $request->validate([
            'decision' => ['required', Rule::in(['approve', 'reject', 'revise'])],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $this->approvalService->processApproval(
                $cpar,
                $request->user(),
                $validated['decision'],
                $validated['comment'] ?? null
            );

            $messages = [
                'approve' => 'CPAR berhasil disetujui.',
                'reject' => 'CPAR berhasil ditolak.',
                'revise' => 'CPAR dikembalikan untuk revisi.',
            ];

            return redirect()->back()->with('success', $messages[$validated['decision']]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memproses approval: '.$e->getMessage());
        }
    }
}
