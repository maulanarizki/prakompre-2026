<?php

namespace App\Http\Controllers;

use App\Models\AdminChecklist;
use App\Models\ExamMilestone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SscasnController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $profile = $user->studyProfile;

        return view('sscasn.index', [
            'profile' => $profile,
            'projection' => $profile ? $profile->projectedFinalScore() : null,
            'checklists' => $user->adminChecklists,
            'milestones' => $user->examMilestones,
            'pg' => config('prakom.passing_grade_2026_umum'),
            'formation' => config('prakom.formation'),
            'weights' => config('prakom.weights'),
            'officialLinks' => config('prakom.official_links'),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'skd_2024_twk' => ['nullable', 'integer', 'min:0', 'max:150'],
            'skd_2024_tiu' => ['nullable', 'integer', 'min:0', 'max:175'],
            'skd_2024_tkp' => ['nullable', 'integer', 'min:0', 'max:225'],
            'skd_2024_participant_no' => ['nullable', 'string', 'max:100'],
            'skd_2024_cert_no' => ['nullable', 'string', 'max:100'],
            'skd_2024_exam_date' => ['nullable', 'date'],
            'use_skd_2024' => ['nullable', 'boolean'],
            'nik_verified' => ['nullable', 'boolean'],
            'education_level_verified' => ['nullable', 'boolean'],
            'sscasn_status' => ['required', 'in:not_started,drafting,submitted,verified_pass'],
            'target_skb_cat' => ['required', 'numeric', 'min:0', 'max:100'],
            'notes' => ['nullable', 'string'],
            'certificate_file' => ['nullable', 'file', 'mimes:pdf,png,jpg,jpeg', 'max:10240'],
        ]);

        $profile = $request->user()->studyProfile;

        $data = [
            'skd_2024_twk' => $validated['skd_2024_twk'] ?? null,
            'skd_2024_tiu' => $validated['skd_2024_tiu'] ?? null,
            'skd_2024_tkp' => $validated['skd_2024_tkp'] ?? null,
            'skd_2024_participant_no' => $validated['skd_2024_participant_no'] ?? null,
            'skd_2024_cert_no' => $validated['skd_2024_cert_no'] ?? null,
            'skd_2024_exam_date' => $validated['skd_2024_exam_date'] ?? null,
            'use_skd_2024' => $request->boolean('use_skd_2024'),
            'nik_verified' => $request->boolean('nik_verified'),
            'education_level_verified' => $request->boolean('education_level_verified'),
            'sscasn_status' => $validated['sscasn_status'],
            'target_skb_cat' => $validated['target_skb_cat'],
            'notes' => $validated['notes'] ?? null,
        ];

        if ($request->hasFile('certificate_file')) {
            if ($profile->skd_certificate_path) {
                Storage::disk('local')->delete($profile->skd_certificate_path);
            }
            $data['skd_certificate_path'] = $request->file('certificate_file')->store('certificates', 'local');
        }

        $profile->update($data);

        return back()->with('status', 'Data SKD 2024 dan proyeksi nilai akhir berhasil disimpan.');
    }

    public function viewCertificate(Request $request): BinaryFileResponse
    {
        $profile = $request->user()->studyProfile;
        abort_unless($profile?->skd_certificate_path && Storage::disk('local')->exists($profile->skd_certificate_path), 404);

        return response()->file(Storage::disk('local')->path($profile->skd_certificate_path));
    }

    public function toggleChecklist(Request $request, AdminChecklist $checklist): RedirectResponse
    {
        abort_unless($checklist->user_id === $request->user()->id, 403);

        $completed = ! $checklist->is_completed;
        $checklist->update([
            'is_completed' => $completed,
            'completed_at' => $completed ? now() : null,
            'user_notes' => $request->filled('user_notes') ? $request->input('user_notes') : $checklist->user_notes,
        ]);

        return back()->with('status', 'Status checklist administrasi diperbarui.');
    }

    public function updateMilestone(Request $request, ExamMilestone $milestone): RedirectResponse
    {
        abort_unless($milestone->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'status' => ['required', 'in:pending,in_progress,done'],
        ]);

        $milestone->update($validated);

        return back()->with('status', "Status tahapan \"{$milestone->title}\" diperbarui.");
    }
}
