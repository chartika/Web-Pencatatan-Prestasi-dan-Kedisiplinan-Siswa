<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Category;
use App\Models\Student;
use App\Models\User;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AchievementController extends Controller
{
    private function visibleAchievements(Request $request)
    {
        $query = Achievement::with(['students.schoolClass', 'category', 'recorder'])->latest('achievement_date');
        $user = $request->user();

        if ($user->role === User::ROLE_STUDENT_PARENT) {
            $query->whereHas('students', fn ($q) => $q->where('students.id', $user->student_id));
        } elseif ($user->role === User::ROLE_WALI_KELAS) {
            $classIds = $user->assignedClasses()->pluck('school_classes.id');
            $query->whereHas('students', fn ($q) => $q->whereIn('class_id', $classIds));
        }

        return $query;
    }

    public function index(Request $request)
    {
        return view('achievements.index', [
            'achievements' => $this->visibleAchievements($request)->paginate(15)->withQueryString(),
            'students' => $this->eligibleStudents($request),
            'categories' => Category::where('type', 'achievement')->where('is_active', true)->orderBy('name')->get(),
            'canManage' => $request->user()->isAdmin(),
        ]);
    }

    private function eligibleStudents(Request $request)
    {
        $query = Student::where('is_active', true)->orderBy('name');
        if ($request->user()->role === User::ROLE_STUDENT_PARENT) {
            $query->whereKey($request->user()->student_id);
        } elseif ($request->user()->role === User::ROLE_WALI_KELAS) {
            $query->whereIn('class_id', $request->user()->assignedClasses()->pluck('school_classes.id'));
        }
        return $query->get();
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Pengelolaan data prestasi dilakukan oleh IT Admin sampai kewenangan input ditetapkan sekolah.');
        $data = $request->validate([
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => ['required', 'distinct', 'exists:students,id'],
            'field' => ['required', Rule::in(['Akademik', 'Nonakademik'])],
            'category_id' => ['nullable', 'exists:categories,id'],
            'competition_name' => ['required', 'string', 'max:255'],
            'level' => ['required', Rule::in(['Sekolah', 'Kabupaten/Kota', 'Provinsi', 'Nasional', 'Internasional'])],
            'award' => ['required', 'string', 'max:150'],
            'achievement_date' => ['required', 'date'],
            'organizer' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'proof' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        abort_unless(Student::whereIn('id', $data['student_ids'])->where('is_active', true)->count() === count($data['student_ids']), 422, 'Semua siswa pada prestasi harus berstatus aktif.');

        if (!empty($data['category_id'])) {
            abort_unless(Category::whereKey($data['category_id'])->where('type', 'achievement')->where('is_active', true)->exists(), 422, 'Kategori prestasi tidak sesuai.');
        }

        $proofPath = $request->file('proof')?->store('prestasi', 'public');
        $achievement = Achievement::create([
            'field' => $data['field'],
            'category_id' => $data['category_id'] ?? null,
            'competition_name' => $data['competition_name'],
            'level' => $data['level'],
            'award' => $data['award'],
            'achievement_date' => $data['achievement_date'],
            'organizer' => $data['organizer'] ?? null,
            'description' => $data['description'] ?? null,
            'proof_path' => $proofPath,
            'recorded_by' => $request->user()->id,
        ]);
        $achievement->students()->sync($data['student_ids']);

        Audit::write('create', 'achievements', "Menambahkan prestasi {$achievement->competition_name}.");
        return redirect()->route('achievements.index')->with('success', 'Data prestasi berhasil disimpan.');
    }


    public function edit(Request $request, Achievement $achievement)
    {
        abort_unless($request->user()->isAdmin(), 403);
        $achievement->load('students');
        return view('achievements.edit', [
            'achievement' => $achievement,
            'students' => Student::where('is_active', true)->with('schoolClass')->orderBy('name')->get(),
            'categories' => Category::where('type', 'achievement')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Achievement $achievement)
    {
        abort_unless($request->user()->isAdmin(), 403);
        $data = $request->validate([
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => ['required', 'distinct', 'exists:students,id'],
            'field' => ['required', Rule::in(['Akademik', 'Nonakademik'])],
            'category_id' => ['nullable', 'exists:categories,id'],
            'competition_name' => ['required', 'string', 'max:255'],
            'level' => ['required', Rule::in(['Sekolah', 'Kabupaten/Kota', 'Provinsi', 'Nasional', 'Internasional'])],
            'award' => ['required', 'string', 'max:150'],
            'achievement_date' => ['required', 'date'],
            'organizer' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'proof' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        abort_unless(Student::whereIn('id', $data['student_ids'])->where('is_active', true)->count() === count($data['student_ids']), 422, 'Semua siswa pada prestasi harus berstatus aktif.');

        if (!empty($data['category_id'])) {
            abort_unless(Category::whereKey($data['category_id'])->where('type', 'achievement')->where('is_active', true)->exists(), 422, 'Kategori prestasi tidak sesuai.');
        }

        $proofPath = $achievement->proof_path;
        if ($request->hasFile('proof')) {
            $newPath = $request->file('proof')->store('prestasi', 'public');
            if ($proofPath) {
                Storage::disk('public')->delete($proofPath);
            }
            $proofPath = $newPath;
        }

        $achievement->update([
            'field' => $data['field'],
            'category_id' => $data['category_id'] ?? null,
            'competition_name' => $data['competition_name'],
            'level' => $data['level'],
            'award' => $data['award'],
            'achievement_date' => $data['achievement_date'],
            'organizer' => $data['organizer'] ?? null,
            'description' => $data['description'] ?? null,
            'proof_path' => $proofPath,
        ]);
        $achievement->students()->sync($data['student_ids']);

        Audit::write('update', 'achievements', "Memperbarui prestasi {$achievement->competition_name}.");
        return redirect()->route('achievements.index')->with('success', 'Data prestasi berhasil diperbarui.');
    }

    public function destroy(Request $request, Achievement $achievement)
    {
        abort_unless($request->user()->isAdmin(), 403);
        if ($achievement->proof_path) {
            Storage::disk('public')->delete($achievement->proof_path);
        }
        $achievement->students()->detach();
        $achievement->delete();
        Audit::write('delete', 'achievements', "Menghapus prestasi {$achievement->competition_name}.");
        return back()->with('success', 'Data prestasi berhasil dihapus.');
    }
}
