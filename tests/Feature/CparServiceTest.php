<?php

use App\Enums\CparStatus;
use App\Enums\UrgencyLevel;
use App\Models\Category;
use App\Models\Cpar;
use App\Models\Department;
use App\Models\User;
use App\Services\CparService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->service = new CparService;
    Storage::fake('public');
});

it('can instantiate CparService', function () {
    expect($this->service)->toBeInstanceOf(CparService::class);
});

it('generates unique ticket number with correct format', function () {
    $ticketNumber = $this->service->generateTicketNumber();

    // Format: CPAR/YYYY/MM/XXX
    expect($ticketNumber)
        ->toMatch('/^CPAR\/\d{4}\/\d{2}\/\d{3}$/')
        ->toContain(now()->format('Y'))
        ->toContain(now()->format('m'));
});

it('generates sequential ticket numbers', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $department = Department::factory()->create();

    // Create first CPAR to establish sequence
    $cpar1 = Cpar::factory()->create([
        'ticket_number' => $this->service->generateTicketNumber(),
        'reporter_id' => $user->id,
        'category_id' => $category->id,
        'department_id' => $department->id,
    ]);

    // Generate second ticket
    $ticket2 = $this->service->generateTicketNumber();

    expect($cpar1->ticket_number)->not->toBe($ticket2);

    // Extract sequence numbers
    $seq1 = (int) substr($cpar1->ticket_number, -3);
    $seq2 = (int) substr($ticket2, -3);

    expect($seq2)->toBe($seq1 + 1);
});

it('generates ticket number starting from 001', function () {
    $ticketNumber = $this->service->generateTicketNumber();

    expect($ticketNumber)->toEndWith('/001');
});

it('increments ticket number when CPAR exists in same month', function () {
    // Create existing CPAR with ticket
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $department = Department::factory()->create();

    Cpar::factory()->create([
        'ticket_number' => sprintf('CPAR/%s/%s/005', now()->format('Y'), now()->format('m')),
        'reporter_id' => $user->id,
        'category_id' => $category->id,
        'department_id' => $department->id,
    ]);

    $ticketNumber = $this->service->generateTicketNumber();

    expect($ticketNumber)->toEndWith('/006');
});

it('can create CPAR with valid data', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $department = Department::factory()->create();

    $data = [
        'title' => 'Test CPAR',
        'description' => 'Test description',
        'category_id' => $category->id,
        'department_id' => $department->id,
        'urgency' => UrgencyLevel::High,
    ];

    $cpar = $this->service->createCpar($data, null, $user);

    expect($cpar)->toBeInstanceOf(Cpar::class)
        ->and($cpar->ticket_number)->toMatch('/^CPAR\/\d{4}\/\d{2}\/\d{3}$/')
        ->and($cpar->status)->toBe(CparStatus::Draft)
        ->and($cpar->reporter_id)->toBe($user->id)
        ->and($cpar->title)->toBe('Test CPAR');
});

it('can handle file uploads when creating CPAR', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $department = Department::factory()->create();

    $data = [
        'title' => 'Test CPAR with File',
        'description' => 'Test description',
        'category_id' => $category->id,
        'department_id' => $department->id,
        'urgency' => UrgencyLevel::Medium,
    ];

    $file = UploadedFile::fake()->create('document.pdf', 100);
    $files = [$file];

    $cpar = $this->service->createCpar($data, $files, $user);

    expect($cpar->attachments)->toHaveCount(1)
        ->and($cpar->attachments->first()->file_name)->toBe('document.pdf')
        ->and($cpar->attachments->first()->uploaded_by)->toBe($user->id);

    // Verify file was stored
    Storage::disk('public')->assertExists($cpar->attachments->first()->file_path);
});

it('can handle multiple file uploads', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $department = Department::factory()->create();

    $data = [
        'title' => 'Test CPAR',
        'description' => 'Test description',
        'category_id' => $category->id,
        'department_id' => $department->id,
        'urgency' => UrgencyLevel::Low,
    ];

    $files = [
        UploadedFile::fake()->create('doc1.pdf', 100),
        UploadedFile::fake()->image('image.jpg', 100, 100),
        UploadedFile::fake()->create('report.docx', 200),
    ];

    $cpar = $this->service->createCpar($data, $files, $user);

    expect($cpar->attachments)->toHaveCount(3);

    foreach ($cpar->attachments as $attachment) {
        Storage::disk('public')->assertExists($attachment->file_path);
    }
});

it('can update CPAR progress with RCA data', function () {
    $user = User::factory()->create();
    $cpar = Cpar::factory()->create([
        'reporter_id' => $user->id,
        'status' => CparStatus::Reviewing,
    ]);

    $updateData = [
        'root_cause' => 'Identified root cause using 5 Why analysis',
        'corrective_action' => 'Implement corrective measures',
        'preventive_action' => 'Establish preventive protocols',
        'target_date' => now()->addDays(30),
    ];

    $updatedCpar = $this->service->updateProgress($cpar, $updateData);

    expect($updatedCpar->root_cause)->toBe($updateData['root_cause'])
        ->and($updatedCpar->corrective_action)->toBe($updateData['corrective_action'])
        ->and($updatedCpar->preventive_action)->toBe($updateData['preventive_action'])
        ->and($updatedCpar->target_date->format('Y-m-d'))->toBe($updateData['target_date']->format('Y-m-d'));
});

it('can update CPAR status through updateProgress', function () {
    $user = User::factory()->create();
    $cpar = Cpar::factory()->create([
        'reporter_id' => $user->id,
        'status' => CparStatus::Reviewing,
    ]);

    $updateData = [
        'status' => CparStatus::Investigating,
        'root_cause' => 'Initial analysis complete',
    ];

    $updatedCpar = $this->service->updateProgress($cpar, $updateData);

    expect($updatedCpar->status)->toBe(CparStatus::Investigating);
});

it('wraps CPAR creation in database transaction', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    // Use invalid department_id to trigger failure
    $data = [
        'title' => 'Test CPAR',
        'description' => 'Test description',
        'category_id' => $category->id,
        'department_id' => 99999, // Non-existent
        'urgency' => UrgencyLevel::High,
    ];

    try {
        $this->service->createCpar($data, null, $user);
    } catch (\Exception $e) {
        // Expected to fail
    }

    // No CPAR should be created due to transaction rollback
    expect(Cpar::count())->toBe(0);
});

it('can delete attachment and its file', function () {
    $user = User::factory()->create();
    $cpar = Cpar::factory()->create(['reporter_id' => $user->id]);

    // Create attachment with fake file
    $file = UploadedFile::fake()->create('test.pdf', 100);
    $path = $file->storeAs('cpar_attachments', 'test_file.pdf', 'public');

    $attachment = $cpar->attachments()->create([
        'file_path' => $path,
        'file_name' => 'test.pdf',
        'file_size' => 100,
        'file_type' => 'application/pdf',
        'uploaded_by' => $user->id,
    ]);

    Storage::disk('public')->assertExists($path);

    // Delete attachment
    $result = $this->service->deleteAttachment($attachment->id);

    expect($result)->toBeTrue();
    Storage::disk('public')->assertMissing($path);
    expect($cpar->attachments()->count())->toBe(0);
});
