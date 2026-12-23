<?php

namespace App\Http\Controllers;

use App\Models\TimetableEntry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TimetableEntryController extends Controller
{
    public function index()
    {
        $entries = TimetableEntry::query()
            ->orderBy('day')
            ->orderBy('period')
            ->get();

        return view('entries.index', compact('entries'));
    }

    public function create()
    {
        return view('entries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'day' => [
                'required',
                'integer',
                'between:1,5',
                Rule::unique('timetable_entries', 'day')
                    ->where(fn ($query) => $query->where('period', $request->input('period'))),
            ],
            'period' => ['required', 'integer', 'between:1,6'],
            'course_name' => ['required', 'string', 'max:255'],
            'room' => ['required', 'string', 'max:100'],
        ], [
            'day.unique' => 'その曜日・時限にはすでに授業が登録されています。',
        ]);

        TimetableEntry::create($validated);

        return redirect()
            ->route('entries.index')
            ->with('status', '授業を登録しました。');
    }
}
