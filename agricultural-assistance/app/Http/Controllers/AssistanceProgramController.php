<?php

namespace App\Http\Controllers;

use App\Models\AssistanceProgram;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AssistanceProgramController extends Controller
{
    public function index(Request $request)
    {
        $query = AssistanceProgram::with('creator');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('program_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $programs = $query
            ->orderByRaw("CASE WHEN status = 'published' THEN 0 ELSE 1 END")
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('programs.index', compact('programs'));
    }

    public function publicIndex()
    {
        $programs = AssistanceProgram::where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', now()->toDateString());
            })
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('programs.public', compact('programs'));
    }

    public function create()
    {
        return view('programs.create');
    }

    public function store(Request $request, ActivityLogger $activityLogger)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                'unique:assistance_programs,name',
            ],
            'description' => ['nullable', 'string'],
            'eligibility_requirements' => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
            'status' => [
                'required',
                Rule::in(['draft', 'published', 'closed']),
            ],
        ]);

        $program = new AssistanceProgram();

        $program->program_code = $this->generateProgramCode();
        $program->name = $validated['name'];
        $program->description = $validated['description'] ?? null;
        $program->eligibility_requirements =
            $validated['eligibility_requirements'] ?? null;
        $program->start_date = $validated['start_date'] ?? null;
        $program->end_date = $validated['end_date'] ?? null;
        $program->status = $validated['status'];
        $program->created_by = $request->user()->id;

        $program->save();

        $activityLogger->log(
            'created',
            'Agricultural Programs',
            "Created agricultural assistance program {$program->program_code}: {$program->name} with status {$program->status}.",
            $program
        );

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Agricultural assistance program created successfully.');
    }

    public function edit(AssistanceProgram $program)
    {
        return view('programs.edit', compact('program'));
    }

    public function update(Request $request, AssistanceProgram $program, ActivityLogger $activityLogger)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('assistance_programs', 'name')->ignore($program->id),
            ],
            'description' => ['nullable', 'string'],
            'eligibility_requirements' => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
            'status' => [
                'required',
                Rule::in(['draft', 'published', 'closed']),
            ],
        ]);

        $oldStatus = $program->status;

        $program->name = $validated['name'];
        $program->description = $validated['description'] ?? null;
        $program->eligibility_requirements =
            $validated['eligibility_requirements'] ?? null;
        $program->start_date = $validated['start_date'] ?? null;
        $program->end_date = $validated['end_date'] ?? null;
        $program->status = $validated['status'];

        $program->save();

        $activityLogger->log(
            'updated',
            'Agricultural Programs',
            "Updated agricultural assistance program {$program->program_code}: {$program->name}. Status changed from {$oldStatus} to {$program->status}.",
            $program
        );

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Agricultural assistance program updated successfully.');
    }

    private function indexRoute(): string
    {
        return match (auth()->user()->role) {
            'administrator' => 'admin.programs.index',
            'chief' => 'chief.programs.index',
            default => 'staff.programs.index',
        };
    }

    private function generateProgramCode(): string
    {
        do {
            $code = 'PRG-' . strtoupper(Str::random(8));
        } while (AssistanceProgram::where('program_code', $code)->exists());

        return $code;
    }
}
