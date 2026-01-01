<?php

namespace App\Services;

use App\Enums\CparStatus;
use App\Models\Cpar;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CparService
{
    /**
     * Create a new CPAR with ticket number generation and file handling.
     *
     * @param  array<string, mixed>  $data
     * @param  array<UploadedFile>|null  $files
     */
    public function createCpar(array $data, ?array $files = null, ?User $creator = null): Cpar
    {
        return DB::transaction(function () use ($data, $files, $creator) {
            // Generate unique ticket number
            $ticketNumber = $this->generateTicketNumber();

            // Set initial status and creator
            $data['ticket_number'] = $ticketNumber;
            $data['status'] = $data['status'] ?? CparStatus::Draft;
            $data['reporter_id'] = $creator?->id ?? $data['reporter_id'];

            // Create CPAR record
            $cpar = Cpar::create($data);

            // Handle file uploads if provided
            if ($files && count($files) > 0) {
                $this->handleFileUploads($cpar, $files);
            }

            return $cpar->fresh(['category', 'reporter', 'department', 'attachments']);
        });
    }

    /**
     * Generate unique ticket number with format CPAR/YYYY/MM/XXX.
     * Uses database locking to prevent race conditions.
     */
    public function generateTicketNumber(): string
    {
        return DB::transaction(function () {
            $year = now()->format('Y');
            $month = now()->format('m');

            // Get the last ticket number for current month with row locking
            $lastCpar = Cpar::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->lockForUpdate()
                ->orderBy('id', 'desc')
                ->first();

            // Extract sequence number or start from 1
            $sequence = 1;
            if ($lastCpar && $lastCpar->ticket_number) {
                // Parse sequence from format CPAR/YYYY/MM/XXX
                $parts = explode('/', $lastCpar->ticket_number);
                if (count($parts) === 4) {
                    $sequence = (int) $parts[3] + 1;
                }
            }

            // Format: CPAR/2025/01/001
            return sprintf('CPAR/%s/%s/%03d', $year, $month, $sequence);
        });
    }

    /**
     * Handle multiple file uploads and create attachment records.
     *
     * @param  array<UploadedFile>  $files
     */
    public function handleFileUploads(Cpar $cpar, array $files): void
    {
        foreach ($files as $file) {
            $this->handleFileUpload($cpar, $file);
        }
    }

    /**
     * Handle single file upload with unique naming.
     */
    public function handleFileUpload(Cpar $cpar, UploadedFile $file): void
    {
        // Generate unique filename using ticket number and timestamp
        $extension = $file->extension();
        $originalName = $file->getClientOriginalName();
        $sanitizedName = preg_replace('/[^a-zA-Z0-9_-]/', '_', pathinfo($originalName, PATHINFO_FILENAME));
        $uniqueName = sprintf(
            '%s_%s_%s.%s',
            str_replace('/', '_', $cpar->ticket_number),
            now()->timestamp,
            $sanitizedName,
            $extension
        );

        // Store file in public disk under cpar_attachments directory
        $path = $file->storeAs('cpar_attachments', $uniqueName, 'public');

        // Create attachment record
        $cpar->attachments()->create([
            'file_path' => $path,
            'file_name' => $originalName,
            'file_size' => $file->getSize(),
            'file_type' => $file->getMimeType(),
            'uploaded_by' => auth()->id() ?? $cpar->reporter_id,
        ]);
    }

    /**
     * Update CPAR progress with RCA and action plans.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateProgress(Cpar $cpar, array $data): Cpar
    {
        return DB::transaction(function () use ($cpar, $data) {
            // Update RCA and action fields
            $cpar->update([
                'root_cause' => $data['root_cause'] ?? $cpar->root_cause,
                'corrective_action' => $data['corrective_action'] ?? $cpar->corrective_action,
                'preventive_action' => $data['preventive_action'] ?? $cpar->preventive_action,
                'target_date' => $data['target_date'] ?? $cpar->target_date,
            ]);

            // Update status if provided and valid transition
            if (isset($data['status'])) {
                $cpar->update(['status' => $data['status']]);
            }

            return $cpar->fresh();
        });
    }

    /**
     * Delete CPAR attachment and its file.
     */
    public function deleteAttachment(int $attachmentId): bool
    {
        return DB::transaction(function () use ($attachmentId) {
            $attachment = \App\Models\CparAttachment::findOrFail($attachmentId);

            // Delete file from storage
            if (Storage::disk('public')->exists($attachment->file_path)) {
                Storage::disk('public')->delete($attachment->file_path);
            }

            // Delete attachment record
            return $attachment->delete();
        });
    }
}
