<?php

namespace App\Http\Controllers;

use App\Models\Proyek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProyekController extends Controller
{
    /**
     * Display student dashboard.
     */
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $search = $request->input('search');

        // Retrieve projects query
        $projectsQuery = $user->proyek();

        // Get overall stats (unfiltered by search for dashboard totals)
        $totalProjects = $user->proyek()->count();
        $planningCount = $user->proyek()->where('status_proyek', 'Perencanaan')->count();
        $inProgressCount = $user->proyek()->whereIn('status_proyek', ['Proses', 'Revisi'])->count();
        $completedCount = $user->proyek()->where('status_proyek', 'Selesai')->count();

        // Apply search if provided
        if ($search) {
            $projectsQuery->where(function ($q) use ($search) {
                $q->where('nama_proyek', 'like', "%{$search}%")
                  ->orWhere('jenis_proyek', 'like', "%{$search}%")
                  ->orWhere('teknologi', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        // Get latest 5 projects
        $latestProjects = $projectsQuery->orderBy('updated_at', 'desc')->get();

        return view('dashboard', compact(
            'latestProjects',
            'totalProjects',
            'planningCount',
            'inProgressCount',
            'completedCount',
            'search'
        ));
    }

    /**
     * Display all projects list (Data Proyek view).
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->input('search');

        $projectsQuery = $user->proyek();

        if ($search) {
            $projectsQuery->where(function ($q) use ($search) {
                $q->where('nama_proyek', 'like', "%{$search}%")
                  ->orWhere('jenis_proyek', 'like', "%{$search}%")
                  ->orWhere('teknologi', 'like', "%{$search}%");
            });
        }

        $projects = $projectsQuery->orderBy('tanggal_mulai', 'desc')->get();

        return view('proyek.index', compact('projects', 'search'));
    }

    /**
     * Show form to create new project.
     */
    public function create()
    {
        return view('proyek.form', [
            'proyek' => new Proyek(),
            'mode' => 'create'
        ]);
    }

    /**
     * Store new project.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_proyek' => ['required', 'string', 'max:100'],
            'jenis_proyek' => ['required', 'string', 'max:100'],
            'teknologi' => ['required', 'string', 'max:100'],
            'status_proyek' => ['required', 'string', 'max:50'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'deskripsi' => ['nullable', 'string'],
        ], [
            'nama_proyek.required' => 'Nama proyek wajib diisi.',
            'jenis_proyek.required' => 'Jenis proyek wajib diisi.',
            'teknologi.required' => 'Teknologi wajib diisi.',
            'status_proyek.required' => 'Status proyek wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh mendahului tanggal mulai.',
        ]);

        Auth::user()->proyek()->create($validated);

        return redirect()->route('dashboard')->with('success', 'Proyek berhasil ditambahkan!');
    }

    /**
     * Show form to edit project.
     */
    public function edit($id)
    {
        $proyek = Auth::user()->proyek()->findOrFail($id);

        return view('proyek.form', [
            'proyek' => $proyek,
            'mode' => 'edit'
        ]);
    }

    /**
     * Update project.
     */
    public function update(Request $request, $id)
    {
        $proyek = Auth::user()->proyek()->findOrFail($id);

        $validated = $request->validate([
            'nama_proyek' => ['required', 'string', 'max:100'],
            'jenis_proyek' => ['required', 'string', 'max:100'],
            'teknologi' => ['required', 'string', 'max:100'],
            'status_proyek' => ['required', 'string', 'max:50'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'deskripsi' => ['nullable', 'string'],
        ], [
            'nama_proyek.required' => 'Nama proyek wajib diisi.',
            'jenis_proyek.required' => 'Jenis proyek wajib diisi.',
            'teknologi.required' => 'Teknologi wajib diisi.',
            'status_proyek.required' => 'Status proyek wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh mendahului tanggal mulai.',
        ]);

        $proyek->update($validated);

        return redirect()->route('dashboard')->with('success', 'Proyek berhasil diperbarui!');
    }

    /**
     * Delete project.
     */
    public function destroy($id)
    {
        $proyek = Auth::user()->proyek()->findOrFail($id);
        $proyek->delete();

        return redirect()->route('dashboard')->with('success', 'Proyek berhasil dihapus!');
    }

    /**
     * Display printable student progress report page.
     */
    public function laporan()
    {
        $user = Auth::user();
        $projects = $user->proyek()->orderBy('tanggal_mulai', 'asc')->get();

        $totalProjects = $projects->count();
        $completedCount = $projects->where('status_proyek', 'Selesai')->count();
        $inProgressCount = $projects->whereIn('status_proyek', ['Proses', 'Revisi'])->count();

        return view('proyek.laporan', compact('user', 'projects', 'totalProjects', 'completedCount', 'inProgressCount'));
    }
}
