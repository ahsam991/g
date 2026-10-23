<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentType;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Admin screen for the document fields every student is asked for. The field name is fixed at creation. */
class DocumentTypeController extends Controller
{
    use AuthorizesRequests;

    public function index(): View
    {
        $types = DocumentType::withCount('documents')->orderBy('sort_order')->get();

        return view('admin.document-types.index', compact('types'));
    }

    public function create(): View
    {
        return view('admin.document-types.form', ['type' => new DocumentType(['applies_to' => 'both', 'max_size_kb' => 10240, 'active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $slug = Str::slug($data['name'], '-');

        if (DocumentType::where('slug', $slug)->exists()) {
            return back()->withInput()->withErrors(['name' => 'A document with this name already exists. Choose another name.']);
        }

        DocumentType::create([...$data, 'slug' => $slug]);

        return redirect()->route('admin.document-types.index')->with('status', "Document field \"{$data['name']}\" added. Every matching student now sees it.");
    }

    public function edit(DocumentType $documentType): View
    {
        return view('admin.document-types.form', ['type' => $documentType]);
    }

    public function update(Request $request, DocumentType $documentType): RedirectResponse
    {
        $documentType->update($this->validated($request));

        return redirect()->route('admin.document-types.index')->with('status', 'Document field updated.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:255'],
            'applies_to' => ['required', 'in:home,international,both'],
            'is_required' => ['sometimes', 'boolean'],
            'has_expiry' => ['sometimes', 'boolean'],
            'max_size_kb' => ['required', 'integer', 'min:100', 'max:20480'],
            'allowed_mimes' => ['nullable', 'string', 'max:120', 'regex:/^[a-zA-Z0-9, ]*$/'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'active' => ['sometimes', 'boolean'],
        ]);

        $data['is_required'] = $request->boolean('is_required');
        $data['has_expiry'] = $request->boolean('has_expiry');
        $data['active'] = $request->boolean('active');
        $data['allowed_mimes'] = $data['allowed_mimes']
            ? implode(',', array_map('strtolower', array_map('trim', explode(',', $data['allowed_mimes']))))
            : null;

        return $data;
    }
}
