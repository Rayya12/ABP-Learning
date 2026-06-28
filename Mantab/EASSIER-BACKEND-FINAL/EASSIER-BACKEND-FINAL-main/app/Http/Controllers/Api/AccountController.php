<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Quiz_attempt;
use App\Models\Study;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    /**
     * GET /api/me
     * Profil user yang sedang login.
     */
    public function show(Request $request): JsonResponse
    {
        return response()->json($request->user());
    }

    /**
     * PATCH /api/me
     * Update profil (username/email) + preferensi tema (Dark Mode).
     */
    public function update(Request $request): JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'username'         => ['sometimes', 'string', 'max:255'],
            'email'            => ['sometimes', 'email', Rule::unique('users')->ignore($user->id)],
            'theme_preference' => ['sometimes', 'string', Rule::in(['light', 'dark'])],
        ]);

        $user->fill($validated)->save();

        return response()->json([
            'message' => 'Profil berhasil diperbarui',
            'user'    => $user->fresh(),
        ]);
    }

    /**
     * GET /api/me/stats
     * Statistik untuk dashboard:
     *  - total_studies      : jumlah study milik user
     *  - quizzes_completed  : jumlah attempt yang sudah di-submit
     *  - average_score      : rata-rata total_score dari attempt yang submitted
     *  - streak             : jumlah hari berturut-turut user mengerjakan quiz
     */
    public function stats(): JsonResponse
    {
        $userId = Auth::id();

        $studyIds = Study::where('user_id', $userId)->pluck('id');

        $totalStudies = $studyIds->count();

        $submittedAttempts = Quiz_attempt::whereIn('study_id', $studyIds)
            ->whereNotNull('submitted_at')
            ->get(['total_score', 'submitted_at']);

        $quizzesCompleted = $submittedAttempts->count();

        $averageScore = $quizzesCompleted > 0
            ? (int) round($submittedAttempts->avg('total_score'))
            : 0;

        $streak = $this->calculateStreak(
            $submittedAttempts->pluck('submitted_at')->all()
        );

        return response()->json([
            'total_studies'     => $totalStudies,
            'quizzes_completed' => $quizzesCompleted,
            'average_score'     => $averageScore,
            'streak'            => $streak,
        ]);
    }

    /**
     * Hitung streak hari berturut-turut (berdasarkan tanggal submit quiz).
     * Streak dihitung mundur dari hari ini / kemarin.
     *
     * @param  array<int, \Illuminate\Support\Carbon|string|null> $timestamps
     */
    private function calculateStreak(array $timestamps): int
    {
        if (empty($timestamps)) {
            return 0;
        }

        // Kumpulkan tanggal unik (Y-m-d) saat user submit quiz.
        $days = collect($timestamps)
            ->filter()
            ->map(fn ($ts) => \Illuminate\Support\Carbon::parse($ts)->toDateString())
            ->unique()
            ->sortDesc()
            ->values();

        if ($days->isEmpty()) {
            return 0;
        }

        $today     = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        // Streak hanya aktif jika hari terakhir = hari ini atau kemarin.
        if ($days->first() !== $today && $days->first() !== $yesterday) {
            return 0;
        }

        $streak  = 1;
        $cursor  = \Illuminate\Support\Carbon::parse($days->first());

        for ($i = 1; $i < $days->count(); $i++) {
            $expected = $cursor->copy()->subDay()->toDateString();
            if ($days[$i] === $expected) {
                $streak++;
                $cursor = $cursor->subDay();
            } else {
                break;
            }
        }

        return $streak;
    }
}
