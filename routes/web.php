<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BenchmarkController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\PracticeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SscasnController;
use App\Http\Controllers\StudyNoteController;
use App\Http\Controllers\SubtopicController;
use App\Http\Controllers\TopicController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Dashboard Command Center
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile & Password
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/avatar', [ProfileController::class, 'avatar'])->name('profile.avatar');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Curriculum: 6 Pokok Materi SKB & Subtopics
    Route::get('/topics', [TopicController::class, 'index'])->name('topics.index');
    Route::get('/topics/{topic:slug}', [TopicController::class, 'show'])->name('topics.show');
    Route::put('/topics/{topic:slug}/summary', [TopicController::class, 'updateSummary'])->name('topics.update-summary');

    Route::post('/topics/{topic:slug}/subtopics', [SubtopicController::class, 'store'])->name('subtopics.store');
    Route::put('/subtopics/{subtopic}', [SubtopicController::class, 'update'])->name('subtopics.update');
    Route::get('/study/{subtopic}', [SubtopicController::class, 'study'])->name('subtopics.study');

    // Resource Vault (PDF, Links, Office Docs)
    Route::get('/resources', [ResourceController::class, 'index'])->name('resources.index');
    Route::post('/resources', [ResourceController::class, 'store'])->name('resources.store');
    Route::put('/resources/{resource}', [ResourceController::class, 'update'])->name('resources.update');
    Route::delete('/resources/{resource}', [ResourceController::class, 'destroy'])->name('resources.destroy');
    Route::get('/resources/{resource}/stream', [ResourceController::class, 'stream'])->name('resources.stream');
    Route::get('/resources/{resource}/download', [ResourceController::class, 'download'])->name('resources.download');
    Route::post('/resources/{resource}/toggle-read', [ResourceController::class, 'toggleRead'])->name('resources.toggle-read');
    Route::patch('/resources/{resource}/page', [ResourceController::class, 'updatePage'])->name('resources.update-page');
    Route::post('/resources/sync-local', [ResourceController::class, 'syncLocal'])->name('resources.sync');

    // Study Notes
    Route::post('/notes', [StudyNoteController::class, 'store'])->name('notes.store');
    Route::post('/notes/{note}/toggle-pin', [StudyNoteController::class, 'togglePin'])->name('notes.toggle-pin');
    Route::delete('/notes/{note}', [StudyNoteController::class, 'destroy'])->name('notes.destroy');

    // SSCASN, SKD 2024 Validator & Selection Timeline
    Route::get('/sscasn', [SscasnController::class, 'index'])->name('sscasn.index');
    Route::put('/sscasn/profile', [SscasnController::class, 'updateProfile'])->name('sscasn.update-profile');
    Route::get('/sscasn/certificate', [SscasnController::class, 'viewCertificate'])->name('sscasn.certificate');
    Route::post('/sscasn/checklists/{checklist}/toggle', [SscasnController::class, 'toggleChecklist'])->name('sscasn.toggle-checklist');
    Route::patch('/sscasn/milestones/{milestone}', [SscasnController::class, 'updateMilestone'])->name('sscasn.update-milestone');

    // Practice CAT & Flashcards
    Route::get('/practice', [PracticeController::class, 'index'])->name('practice.index');
    Route::get('/practice/quiz', [PracticeController::class, 'quiz'])->name('practice.quiz');
    Route::post('/practice/quiz', [PracticeController::class, 'submitQuiz'])->name('practice.submit-quiz');
    Route::get('/practice/attempts/{attempt}', [PracticeController::class, 'showAttempt'])->name('practice.attempts.show');
    Route::get('/practice/flashcards', [PracticeController::class, 'flashcards'])->name('practice.flashcards');
    Route::post('/practice/flashcards/{question}/rate', [PracticeController::class, 'rateFlashcard'])->name('practice.rate-flashcard');
    Route::post('/practice/questions', [PracticeController::class, 'storeQuestion'])->name('practice.store-question');

    // Journal & Bekal JF Prakom 2027
    Route::get('/journal', [JournalController::class, 'index'])->name('journal.index');
    Route::post('/journal', [JournalController::class, 'store'])->name('journal.store');

    // Benchmark Nilai SKD & SKB Pranata Komputer Ahli Pertama
    Route::get('/benchmarks', [BenchmarkController::class, 'index'])->name('benchmarks.index');
    Route::post('/benchmarks/sync', [BenchmarkController::class, 'syncLocal'])->name('benchmarks.sync');
    Route::post('/benchmarks/upload', [BenchmarkController::class, 'uploadPdf'])->name('benchmarks.upload');

    // Global Search
    Route::get('/search', [SearchController::class, 'index'])->name('search.index');
});
