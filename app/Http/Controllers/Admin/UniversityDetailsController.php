<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UniversityCampusRequest;
use App\Http\Requests\UniversityContactRequest;
use App\Models\University;
use App\Models\UniversityCampus;
use App\Models\UniversityContact;
use Illuminate\Http\RedirectResponse;

/** Contacts and campuses, managed from the university edit page. */
class UniversityDetailsController extends Controller
{
    public function storeContact(UniversityContactRequest $request, University $university): RedirectResponse
    {
        $university->contacts()->create($request->validated());

        return redirect()->route('admin.universities.edit', $university)->with('status', 'Contact added.');
    }

    public function destroyContact(University $university, UniversityContact $contact): RedirectResponse
    {
        $this->authorize('update', $university);
        abort_unless($contact->university_id === $university->id, 404);

        $contact->delete();

        return redirect()->route('admin.universities.edit', $university)->with('status', 'Contact removed.');
    }

    public function storeCampus(UniversityCampusRequest $request, University $university): RedirectResponse
    {
        $university->campuses()->create($request->validated());

        return redirect()->route('admin.universities.edit', $university)->with('status', 'Campus added.');
    }

    public function destroyCampus(University $university, UniversityCampus $campus): RedirectResponse
    {
        $this->authorize('update', $university);
        abort_unless($campus->university_id === $university->id, 404);

        $campus->delete();

        return redirect()->route('admin.universities.edit', $university)->with('status', 'Campus removed.');
    }
}
