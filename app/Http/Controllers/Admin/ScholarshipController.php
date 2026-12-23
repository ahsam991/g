<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ScholarshipRequest;
use App\Models\Scholarship;
use App\Models\University;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ScholarshipController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Scholarship::class);

        $scholarships = Scholarship::with('university:id,name')->orderBy('name')->paginate(20);

        return view('admin.scholarships.index', compact('scholarships'));
    }

    public function create(): View
    {
        $this->authorize('create', Scholarship::class);

        return $this->form(new Scholarship(['active' => true]));
    }

    public function store(ScholarshipRequest $request): RedirectResponse
    {
        Scholarship::create($request->validated());

        return redirect()->route('admin.scholarships.index')->with('status', 'Scholarship added.');
    }

    public function edit(Scholarship $scholarship): View
    {
        $this->authorize('update', $scholarship);

        return $this->form($scholarship);
    }

    public function update(ScholarshipRequest $request, Scholarship $scholarship): RedirectResponse
    {
        $scholarship->update($request->validated());

        return redirect()->route('admin.scholarships.index')->with('status', 'Scholarship updated.');
    }

    public function destroy(Scholarship $scholarship): RedirectResponse
    {
        $this->authorize('delete', $scholarship);

        $scholarship->delete();

        return redirect()->route('admin.scholarships.index')->with('status', 'Scholarship deleted.');
    }

    private function form(Scholarship $scholarship): View
    {
        return view('admin.scholarships.form', [
            'scholarship' => $scholarship,
            'universities' => University::orderBy('name')->get(['id', 'name']),
        ]);
    }
}
