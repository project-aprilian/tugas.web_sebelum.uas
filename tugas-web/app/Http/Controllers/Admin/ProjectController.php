<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->paginate(10);
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request, true);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('projects', 'public');
        }
        Project::create($data);

        return redirect()->route('admin.projects.index')->with('success', 'Data proyek berhasil ditambahkan.');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $this->validatedData($request, false);
        if ($request->hasFile('image')) {
            if ($project->image) Storage::disk('public')->delete($project->image);
            $data['image'] = $request->file('image')->store('projects', 'public');
        }
        $project->update($data);

        return redirect()->route('admin.projects.index')->with('success', 'Data proyek berhasil diperbarui.');
    }

    public function destroy(Project $project)
    {
        if ($project->image) Storage::disk('public')->delete($project->image);
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Data proyek berhasil dihapus.');
    }

    public function report()
    {
        $projects = Project::orderBy('start_date')->get();
        $pdf = Pdf::loadView('admin.projects.report', compact('projects'))
            ->setPaper('a4', 'landscape');
        return $pdf->download('laporan-data-proyek.pdf');
    }

    private function validatedData(Request $request, bool $imageRequired): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'client' => ['required', 'string', 'max:150'],
            'location' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'budget' => ['required', 'numeric', 'min:0', 'max:999999999999'],
            'status' => ['required', 'in:Perencanaan,Berjalan,Selesai,Ditunda'],
            'description' => ['required', 'string', 'max:3000'],
            'image' => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        unset($validated['image']);
        return $validated;
    }
}
