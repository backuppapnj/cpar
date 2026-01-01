<?php

use App\Enums\CparStatus;
use App\Enums\UrgencyLevel;
use App\Models\Category;
use App\Models\Cpar;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    Storage::fake('public');
    $this->user = User::factory()->create();
    $this->category = Category::factory()->create();
    $this->department = Department::factory()->create();
});

describe('index', function () {
    it('displays paginated list of cpars', function () {
        Cpar::factory()->count(20)->create();

        $response = actingAs($this->user)->get(route('cpar.index'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Cpar/Index')
            ->has('cpars.data', 15) // First page of pagination
        );
    });

    it('filters cpars by search term', function () {
        $cpar = Cpar::factory()->create([
            'ticket_number' => 'CPAR-2026-0001',
            'description' => 'Specific problem description',
        ]);
        Cpar::factory()->count(5)->create();

        $response = actingAs($this->user)->get(route('cpar.index', ['search' => 'CPAR-2026-0001']));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->has('cpars.data', 1)
            ->where('cpars.data.0.ticket_number', 'CPAR-2026-0001')
        );
    });

    it('filters cpars by status', function () {
        Cpar::factory()->create(['status' => CparStatus::Draft]);
        Cpar::factory()->count(3)->create(['status' => CparStatus::Submitted]);

        $response = actingAs($this->user)->get(route('cpar.index', ['status' => CparStatus::Submitted->value]));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page->has('cpars.data', 3));
    });

    it('filters cpars by category', function () {
        $category = Category::factory()->create();
        Cpar::factory()->count(2)->create(['category_id' => $category->id]);
        Cpar::factory()->count(3)->create();

        $response = actingAs($this->user)->get(route('cpar.index', ['category_id' => $category->id]));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page->has('cpars.data', 2));
    });

    it('shows only user created cpars when my_cpars filter is true', function () {
        Cpar::factory()->count(2)->create(['reporter_id' => $this->user->id]);
        Cpar::factory()->count(3)->create();

        $response = actingAs($this->user)->get(route('cpar.index', ['my_cpars' => true]));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page->has('cpars.data', 2));
    });
});

describe('create', function () {
    it('displays create cpar form', function () {
        $response = actingAs($this->user)->get(route('cpar.create'));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page->component('Cpar/Create'));
    });

    it('requires authentication', function () {
        $response = $this->get(route('cpar.create'));

        $response->assertRedirect(route('login'));
    });
});

describe('store', function () {
    it('creates a new cpar with valid data', function () {
        $data = [
            'category_id' => $this->category->id,
            'description' => 'This is a valid problem description that is long enough.',
            'urgency_level' => UrgencyLevel::High->value,
            'detected_at' => now()->subDays(1)->format('Y-m-d'),
        ];

        $response = actingAs($this->user)->post(route('cpar.store'), $data);

        $response->assertRedirect();
        $this->assertDatabaseHas('cpars', [
            'category_id' => $data['category_id'],
            'description' => $data['description'],
            'urgency_level' => $data['urgency_level'],
            'reporter_id' => $this->user->id,
        ]);
    });

    it('generates ticket number automatically', function () {
        $data = [
            'category_id' => $this->category->id,
            'description' => 'Problem description for ticket generation.',
            'urgency_level' => UrgencyLevel::Medium->value,
            'detected_at' => now()->format('Y-m-d'),
        ];

        actingAs($this->user)->post(route('cpar.store'), $data);

        $cpar = Cpar::first();
        expect($cpar->ticket_number)->toStartWith('CPAR-2026-');
    });

    it('handles file attachments', function () {
        $file = UploadedFile::fake()->create('document.pdf', 100);

        $data = [
            'category_id' => $this->category->id,
            'description' => 'Problem with attachment.',
            'urgency_level' => UrgencyLevel::Low->value,
            'detected_at' => now()->format('Y-m-d'),
            'attachments' => [$file],
        ];

        $response = actingAs($this->user)->post(route('cpar.store'), $data);

        $response->assertRedirect();
        $cpar = Cpar::first();
        expect($cpar->attachments)->toHaveCount(1);
        Storage::disk('public')->assertExists($cpar->attachments->first()->file_path);
    });

    it('validates required fields', function () {
        $response = actingAs($this->user)->post(route('cpar.store'), []);

        $response->assertSessionHasErrors(['category_id', 'description', 'urgency_level', 'detected_at']);
    });

    it('validates problem description minimum length', function () {
        $data = [
            'category_id' => $this->category->id,
            'description' => 'Short',
            'urgency_level' => UrgencyLevel::High->value,
            'detected_at' => now()->format('Y-m-d'),
        ];

        $response = actingAs($this->user)->post(route('cpar.store'), $data);

        $response->assertSessionHasErrors('description');
    });

    it('validates detected_at cannot be future date', function () {
        $data = [
            'category_id' => $this->category->id,
            'description' => 'Valid description that is long enough.',
            'urgency_level' => UrgencyLevel::High->value,
            'detected_at' => now()->addDays(1)->format('Y-m-d'),
        ];

        $response = actingAs($this->user)->post(route('cpar.store'), $data);

        $response->assertSessionHasErrors('detected_at');
    });

    it('validates maximum 5 attachments', function () {
        $files = collect()->times(6, fn () => UploadedFile::fake()->create('doc.pdf', 100));

        $data = [
            'category_id' => $this->category->id,
            'description' => 'Problem with too many attachments.',
            'urgency_level' => UrgencyLevel::Medium->value,
            'detected_at' => now()->format('Y-m-d'),
            'attachments' => $files->toArray(),
        ];

        $response = actingAs($this->user)->post(route('cpar.store'), $data);

        $response->assertSessionHasErrors('attachments');
    });

    it('requires authentication', function () {
        $response = $this->post(route('cpar.store'), []);

        $response->assertRedirect(route('login'));
    });
});

describe('show', function () {
    it('displays cpar details', function () {
        $cpar = Cpar::factory()->create();

        $response = actingAs($this->user)->get(route('cpar.show', $cpar));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Cpar/Show')
            ->has('cpar')
            ->where('cpar.id', $cpar->id)
        );
    });

    it('loads all necessary relationships', function () {
        $cpar = Cpar::factory()->create();

        $response = actingAs($this->user)->get(route('cpar.show', $cpar));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->has('cpar.reporter')
            ->has('cpar.category')
            ->has('cpar.department')
        );
    });

    it('requires authentication', function () {
        $cpar = Cpar::factory()->create();

        $response = $this->get(route('cpar.show', $cpar));

        $response->assertRedirect(route('login'));
    });
});

describe('edit', function () {
    it('displays edit form for draft cpar', function () {
        $cpar = Cpar::factory()->create([
            'status' => CparStatus::Draft,
            'reporter_id' => $this->user->id,
        ]);

        $response = actingAs($this->user)->get(route('cpar.edit', $cpar));

        $response->assertSuccessful();
        $response->assertInertia(fn ($page) => $page
            ->component('Cpar/Edit')
            ->has('cpar')
        );
    });

    it('forbids editing non-draft cpar', function () {
        $cpar = Cpar::factory()->create(['status' => CparStatus::Submitted]);

        $response = actingAs($this->user)->get(route('cpar.edit', $cpar));

        $response->assertForbidden();
    });

    it('requires authentication', function () {
        $cpar = Cpar::factory()->create(['status' => CparStatus::Draft]);

        $response = $this->get(route('cpar.edit', $cpar));

        $response->assertRedirect(route('login'));
    });
});

describe('update', function () {
    it('updates draft cpar with valid data', function () {
        $cpar = Cpar::factory()->create([
            'status' => CparStatus::Draft,
            'reporter_id' => $this->user->id,
            'description' => 'Original description',
        ]);

        $newData = [
            'description' => 'Updated problem description that is long enough.',
            'urgency_level' => UrgencyLevel::Low->value,
        ];

        $response = actingAs($this->user)->put(route('cpar.update', $cpar), $newData);

        $response->assertRedirect(route('cpar.show', $cpar));
        $cpar->refresh();
        expect($cpar->description)->toBe($newData['description']);
    });

    it('prevents updating non-draft cpar', function () {
        $cpar = Cpar::factory()->create([
            'status' => CparStatus::Submitted,
            'reporter_id' => $this->user->id,
        ]);

        $response = actingAs($this->user)->put(route('cpar.update', $cpar), [
            'description' => 'Trying to update submitted CPAR.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
    });

    it('handles new attachments on update', function () {
        $cpar = Cpar::factory()->create([
            'status' => CparStatus::Draft,
            'reporter_id' => $this->user->id,
        ]);

        $file = UploadedFile::fake()->create('new-document.pdf', 100);

        $response = actingAs($this->user)->put(route('cpar.update', $cpar), [
            'attachments' => [$file],
        ]);

        $response->assertRedirect();
        $cpar->refresh();
        expect($cpar->attachments)->toHaveCount(1);
    });

    it('requires authentication', function () {
        $cpar = Cpar::factory()->create(['status' => CparStatus::Draft]);

        $response = $this->put(route('cpar.update', $cpar), []);

        $response->assertRedirect(route('login'));
    });
});

describe('updateProgress', function () {
    it('updates rca and actions for investigating cpar', function () {
        $cpar = Cpar::factory()->create([
            'status' => CparStatus::Investigating,
            'reporter_id' => $this->user->id,
        ]);

        $data = [
            'root_cause_analysis' => 'Detailed root cause analysis of the problem.',
            'corrective_action' => 'Corrective actions to be taken.',
            'preventive_action' => 'Preventive measures for future.',
        ];

        $response = actingAs($this->user)->post(route('cpar.progress', $cpar), $data);

        $response->assertRedirect(route('cpar.show', $cpar));
        $cpar->refresh();
        expect($cpar->root_cause_analysis)->toBe($data['root_cause_analysis']);
        expect($cpar->corrective_action)->toBe($data['corrective_action']);
        expect($cpar->preventive_action)->toBe($data['preventive_action']);
    });

    it('allows progress update for verifying status', function () {
        $cpar = Cpar::factory()->create([
            'status' => CparStatus::Verifying,
            'reporter_id' => $this->user->id,
        ]);

        $response = actingAs($this->user)->post(route('cpar.progress', $cpar), [
            'preventive_action' => 'Updated preventive action.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
    });

    it('prevents progress update for draft status', function () {
        $cpar = Cpar::factory()->create([
            'status' => CparStatus::Draft,
            'reporter_id' => $this->user->id,
        ]);

        $response = actingAs($this->user)->post(route('cpar.progress', $cpar), [
            'root_cause_analysis' => 'Trying to add RCA to draft.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
    });

    it('prevents progress update for closed status', function () {
        $cpar = Cpar::factory()->create([
            'status' => CparStatus::Closed,
            'reporter_id' => $this->user->id,
        ]);

        $response = actingAs($this->user)->post(route('cpar.progress', $cpar), [
            'root_cause_analysis' => 'Trying to add RCA to closed CPAR.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
    });

    it('handles attachments in progress update', function () {
        $cpar = Cpar::factory()->create([
            'status' => CparStatus::Investigating,
            'reporter_id' => $this->user->id,
        ]);

        $file = UploadedFile::fake()->create('evidence.pdf', 100);

        $response = actingAs($this->user)->post(route('cpar.progress', $cpar), [
            'root_cause_analysis' => 'RCA with evidence attachment.',
            'attachments' => [$file],
        ]);

        $response->assertRedirect();
        $cpar->refresh();
        expect($cpar->attachments)->toHaveCount(1);
    });

    it('requires authentication', function () {
        $cpar = Cpar::factory()->create(['status' => CparStatus::Investigating]);

        $response = $this->post(route('cpar.progress', $cpar), []);

        $response->assertRedirect(route('login'));
    });
});

describe('destroy', function () {
    it('deletes draft cpar', function () {
        $cpar = Cpar::factory()->create([
            'status' => CparStatus::Draft,
            'reporter_id' => $this->user->id,
        ]);

        $response = actingAs($this->user)->delete(route('cpar.destroy', $cpar));

        $response->assertRedirect(route('cpar.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('cpars', ['id' => $cpar->id]);
    });

    it('prevents deletion of non-draft cpar', function () {
        $cpar = Cpar::factory()->create([
            'status' => CparStatus::Submitted,
            'reporter_id' => $this->user->id,
        ]);

        $response = actingAs($this->user)->delete(route('cpar.destroy', $cpar));

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('cpars', ['id' => $cpar->id]);
    });

    it('requires authentication', function () {
        $cpar = Cpar::factory()->create(['status' => CparStatus::Draft]);

        $response = $this->delete(route('cpar.destroy', $cpar));

        $response->assertRedirect(route('login'));
    });
});
