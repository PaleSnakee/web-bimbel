<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\LearningSchedule;
use App\Models\LearningSession;
use App\Services\LearningSessionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LearningSessionController extends Controller
{
    public function index(Request $request): View
    {
        $tutor = $this->tutor($request);

        $query = LearningSession::query()
            ->with([
                'learningSchedule.classRoom' => fn ($query) => $query
                    ->select(['id', 'code', 'name'])
                    ->withCount(['students as active_students_count' => fn ($studentQuery) => $studentQuery
                        ->whereHas('user', fn ($userQuery) => $userQuery->where('status', 'active'))]),
                'learningSchedule.subject:id,code,name',
            ])
            ->withCount('attendances')
            ->whereHas('learningSchedule', fn ($query) => $query->where('tutor_id', $tutor->id));

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($query) use ($search) {
                $query->where('topic', 'like', "%{$search}%")
                    ->orWhereHas('learningSchedule.classRoom', fn ($classRoomQuery) => $classRoomQuery
                        ->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%"))
                    ->orWhereHas('learningSchedule.subject', fn ($subjectQuery) => $subjectQuery
                        ->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('session_date')) {
            $query->whereDate('session_date', $request->input('session_date'));
        }

        if ($request->filled('class_room_id')) {
            $query->whereHas('learningSchedule', fn ($scheduleQuery) => $scheduleQuery
                ->where('class_room_id', $request->input('class_room_id')));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $sessions = $query->latest('session_date')->orderByDesc('start_time')->paginate(15)->withQueryString();

        return view('tutor.learning-sessions.index', [
            'sessions' => $sessions,
            'classRooms' => $tutor->learningSchedules()
                ->with('classRoom:id,code,name')
                ->get()
                ->pluck('classRoom')
                ->filter()
                ->unique('id')
                ->sortBy('name'),
            'statuses' => LearningSession::STATUSES,
        ]);
    }

    public function create(Request $request): View
    {
        return view('tutor.learning-sessions.create', $this->formData($request));
    }

    public function store(Request $request, LearningSessionService $service): RedirectResponse
    {
        $tutor = $this->tutor($request);
        $data = $this->validatedCreateData($request);
        $data['status'] = 'scheduled';
        $schedule = $this->ownedActiveSchedule($tutor->id, $data['learning_schedule_id']);

        $session = $service->create($schedule, $data, true);

        return redirect()->route('tutor.sessions.show', $session)
            ->with('success', 'Sesi pembelajaran berhasil dibuat. Anda dapat langsung mengelola absensi siswa.');
    }

    public function show(Request $request, LearningSession $learningSession): View
    {
        $learningSession = $this->ownedSession($request, $learningSession);
        $learningSession->load([
            'learningSchedule.classRoom.students.user:id,name,status',
            'learningSchedule.subject',
            'learningSchedule.tutor.user',
            'attendances.student.user:id,name',
        ]);

        $students = $learningSession->learningSchedule->classRoom->students
            ->filter(fn ($student) => $student->user?->status === 'active')
            ->sortBy('nis')
            ->values();

        $attendanceSummary = $learningSession->attendances
            ->countBy('status')
            ->mapWithKeys(fn ($count, $status) => [$status => $count])
            ->all();

        return view('tutor.learning-sessions.show', compact('learningSession', 'students', 'attendanceSummary'));
    }

    public function edit(Request $request, LearningSession $learningSession): View
    {
        $learningSession = $this->ownedSession($request, $learningSession);

        if ($learningSession->status === 'completed') {
            throw ValidationException::withMessages([
                'learning_session_id' => 'Sesi yang sudah selesai tidak dapat diubah.',
            ]);
        }

        return view('tutor.learning-sessions.edit', array_merge(
            compact('learningSession'),
            $this->formData($request, $learningSession)
        ));
    }

    public function update(Request $request, LearningSession $learningSession, LearningSessionService $service): RedirectResponse
    {
        $learningSession = $this->ownedSession($request, $learningSession);
        $data = $this->validatedUpdateData($request, $learningSession);
        $schedule = $this->ownedActiveSchedule($this->tutor($request)->id, $learningSession->learning_schedule_id);

        $service->update($learningSession, $schedule, $data, true);

        return redirect()->route('tutor.sessions.show', $learningSession)
            ->with('success', 'Sesi pembelajaran berhasil diperbarui.');
    }

    private function validatedCreateData(Request $request): array
    {
        return $request->validate([
            'learning_schedule_id' => ['required', 'integer', Rule::exists('learning_schedules', 'id')],
            'session_date' => ['required', 'date'],
            'topic' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);
    }

    private function validatedUpdateData(Request $request, LearningSession $learningSession): array
    {
        $data = $request->validate([
            'session_date' => ['required', 'date'],
            'status' => ['required', Rule::in(LearningSession::STATUSES)],
            'topic' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        if ($learningSession->status === 'completed') {
            throw ValidationException::withMessages([
                'learning_session_id' => 'Sesi yang sudah selesai tidak dapat diubah.',
            ]);
        }

        if ($learningSession->status === 'cancelled' || ! in_array($data['status'], ['scheduled', 'completed', 'cancelled'], true)) {
            throw ValidationException::withMessages([
                'status' => 'Status sesi yang dibatalkan tidak dapat diubah kembali.',
            ]);
        }

        return array_merge($data, [
            'learning_schedule_id' => $learningSession->learning_schedule_id,
        ]);
    }

    private function formData(Request $request, ?LearningSession $learningSession = null): array
    {
        $tutor = $this->tutor($request);
        $schedules = LearningSchedule::query()
            ->with(['classRoom:id,code,name', 'subject:id,code,name'])
            ->where('tutor_id', $tutor->id)
            ->where('status', 'active')
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        if ($learningSession && $learningSession->learningSchedule?->status !== 'active') {
            $schedules->push($learningSession->learningSchedule()->with(['classRoom:id,code,name', 'subject:id,code,name'])->first());
        }

        return compact('schedules');
    }

    private function tutor(Request $request)
    {
        $tutor = $request->user()->tutor;
        abort_unless($tutor, 403);

        return $tutor;
    }

    private function ownedActiveSchedule(int $tutorId, int $scheduleId): LearningSchedule
    {
        return LearningSchedule::query()
            ->whereKey($scheduleId)
            ->where('tutor_id', $tutorId)
            ->where('status', 'active')
            ->firstOrFail();
    }

    private function ownedSession(Request $request, LearningSession $learningSession): LearningSession
    {
        $tutor = $this->tutor($request);

        return LearningSession::query()
            ->whereKey($learningSession->id)
            ->whereHas('learningSchedule', fn ($query) => $query->where('tutor_id', $tutor->id))
            ->firstOrFail();
    }
}
