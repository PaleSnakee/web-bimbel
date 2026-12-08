<?php

namespace App\Services;

use App\Models\LearningSchedule;
use App\Models\LearningSession;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LearningSessionService
{
    public function create(LearningSchedule $schedule, array $data, bool $lockScheduleTime = false): LearningSession
    {
        $payload = $this->payloadFromSchedule($schedule, $data, $lockScheduleTime);

        $this->validate($schedule, $payload);

        return DB::transaction(fn () => LearningSession::create($payload));
    }

    public function update(LearningSession $session, LearningSchedule $schedule, array $data, bool $lockScheduleTime = false): LearningSession
    {
        $payload = $this->payloadFromSchedule($schedule, $data, $lockScheduleTime);

        if ($session->status === 'completed' && $this->hasCompletedSessionImmutableChanges($session, $payload)) {
            throw ValidationException::withMessages([
                'learning_schedule_id' => 'Data jadwal, tanggal, waktu, dan status sesi yang sudah selesai tidak dapat diubah.',
            ]);
        }

        $this->validate($schedule, $payload, $session);

        DB::transaction(fn () => $session->update($payload));

        return $session->refresh();
    }

    public function validate(LearningSchedule $schedule, array $data, ?LearningSession $ignoreSession = null): void
    {
        $schedule->loadMissing(['classRoom', 'tutor.user', 'subject']);

        if ($schedule->status !== 'active') {
            throw ValidationException::withMessages([
                'learning_schedule_id' => 'Jadwal pembelajaran yang dipilih tidak aktif.',
            ]);
        }

        $this->validateScheduleResources($schedule);

        $sessionDate = Carbon::parse($data['session_date']);

        if (strtolower($sessionDate->englishDayOfWeek) !== $schedule->day_of_week) {
            throw ValidationException::withMessages([
                'session_date' => 'Tanggal sesi harus sesuai dengan hari pada jadwal pembelajaran.',
            ]);
        }

        if ($sessionDate->lt($schedule->effective_from)
            || ($schedule->effective_until && $sessionDate->gt($schedule->effective_until))) {
            throw ValidationException::withMessages([
                'session_date' => 'Tanggal sesi berada di luar periode berlaku jadwal pembelajaran.',
            ]);
        }

        if ($data['start_time'] < $schedule->start_time->format('H:i')
            || $data['end_time'] > $schedule->end_time->format('H:i')) {
            throw ValidationException::withMessages([
                'start_time' => 'Waktu sesi harus berada dalam rentang jam jadwal pembelajaran.',
            ]);
        }

        $duplicateQuery = LearningSession::query()
            ->where('learning_schedule_id', $schedule->id)
            ->whereDate('session_date', $data['session_date']);

        if ($ignoreSession) {
            $duplicateQuery->whereKeyNot($ignoreSession->getKey());
        }

        if ($duplicateQuery->exists()) {
            throw ValidationException::withMessages([
                'session_date' => 'Jadwal ini sudah memiliki sesi pada tanggal yang dipilih.',
            ]);
        }

        if ($data['status'] === 'cancelled') {
            return;
        }

        foreach (['tutor_id', 'class_room_id'] as $field) {
            $conflictQuery = LearningSession::query()
                ->whereIn('status', ['scheduled', 'completed'])
                ->whereDate('session_date', $data['session_date'])
                ->where('start_time', '<', $data['end_time'])
                ->where('end_time', '>', $data['start_time'])
                ->whereHas('learningSchedule', fn ($query) => $query->where($field, $schedule->{$field}));

            if ($ignoreSession) {
                $conflictQuery->whereKeyNot($ignoreSession->getKey());
            }

            if ($conflictQuery->exists()) {
                $label = $field === 'tutor_id' ? 'Tutor' : 'Kelas';

                throw ValidationException::withMessages([
                    'start_time' => "{$label} sudah memiliki sesi yang bentrok pada tanggal dan waktu tersebut.",
                ]);
            }
        }
    }

    private function payloadFromSchedule(LearningSchedule $schedule, array $data, bool $lockScheduleTime): array
    {
        return [
            'learning_schedule_id' => $schedule->id,
            'session_date' => $data['session_date'],
            'start_time' => $lockScheduleTime ? $schedule->start_time->format('H:i') : $data['start_time'],
            'end_time' => $lockScheduleTime ? $schedule->end_time->format('H:i') : $data['end_time'],
            'status' => $data['status'],
            'topic' => $data['topic'] ?? null,
            'notes' => $data['notes'] ?? null,
        ];
    }

    private function validateScheduleResources(LearningSchedule $schedule): void
    {
        if (! $schedule->classRoom || $schedule->classRoom->status !== 'active') {
            throw ValidationException::withMessages([
                'learning_schedule_id' => 'Kelas pada jadwal pembelajaran tidak aktif.',
            ]);
        }

        if (! $schedule->tutor || $schedule->tutor->user?->role !== 'tutor' || $schedule->tutor->user?->status !== 'active') {
            throw ValidationException::withMessages([
                'learning_schedule_id' => 'Tutor pada jadwal pembelajaran tidak aktif.',
            ]);
        }

        if (! $schedule->subject || $schedule->subject->status !== 'active') {
            throw ValidationException::withMessages([
                'learning_schedule_id' => 'Mata pelajaran pada jadwal pembelajaran tidak aktif.',
            ]);
        }
    }

    private function hasCompletedSessionImmutableChanges(LearningSession $session, array $data): bool
    {
        return (int) $data['learning_schedule_id'] !== $session->learning_schedule_id
            || $data['session_date'] !== $session->session_date->format('Y-m-d')
            || $data['start_time'] !== $session->start_time->format('H:i')
            || $data['end_time'] !== $session->end_time->format('H:i')
            || $data['status'] !== $session->status;
    }
}