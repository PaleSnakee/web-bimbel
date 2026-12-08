<?php

namespace Tests\Feature;

use App\Models\ClassRoom;
use App\Models\LearningSchedule;
use App\Models\LearningSession;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\Subject;
use App\Models\Tutor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TutorLearningSessionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function user(string $role, string $status = 'active'): User
    {
        return User::create([
            'name' => ucfirst($role) . ' ' . uniqid(),
            'email' => $role . '-' . uniqid() . '@example.test',
            'password' => Hash::make('password'),
            'role' => $role,
            'status' => $status,
        ]);
    }

    private function tutor(): Tutor
    {
        return $this->user('tutor')->tutor()->create();
    }

    private function classRoom(): ClassRoom
    {
        return ClassRoom::create([
            'code' => 'KLS-' . uniqid(),
            'name' => 'Kelas Uji',
            'education_level' => 'SD',
            'grade_level' => '6',
            'capacity' => 30,
            'status' => 'active',
        ]);
    }

    private function subject(): Subject
    {
        return Subject::create([
            'code' => 'SUB-' . uniqid(),
            'name' => 'Matematika Uji',
            'education_level' => 'SD',
            'status' => 'active',
        ]);
    }

    private function schedule(Tutor $tutor, ClassRoom $classRoom, Subject $subject, array $overrides = []): LearningSchedule
    {
        $tutor->subjects()->syncWithoutDetaching([$subject->id]);

        return LearningSchedule::create(array_merge([
            'class_room_id' => $classRoom->id,
            'tutor_id' => $tutor->id,
            'subject_id' => $subject->id,
            'day_of_week' => 'monday',
            'start_time' => '09:00',
            'end_time' => '11:00',
            'effective_from' => '2026-01-01',
            'effective_until' => '2026-12-31',
            'status' => 'active',
        ], $overrides));
    }

    private function payload(LearningSchedule $schedule, array $overrides = []): array
    {
        return array_merge([
            'learning_schedule_id' => $schedule->id,
            'session_date' => '2026-10-05',
            'topic' => 'Pecahan',
            'notes' => 'Catatan sesi',
        ], $overrides);
    }

    private function student(ClassRoom $classRoom): Student
    {
        return $this->user('student')->student()->create([
            'class_room_id' => $classRoom->id,
            'nis' => 'NIS-' . uniqid(),
            'education_level' => 'SD',
        ]);
    }

    public function test_guest_and_non_tutor_roles_cannot_access_tutor_session_routes(): void
    {
        $this->get(route('tutor.sessions.index'))->assertRedirect(route('login'));

        foreach (['admin', 'student', 'parent'] as $role) {
            $this->actingAs($this->user($role))
                ->get(route('tutor.sessions.index'))
                ->assertRedirect('/login');
        }
    }

    public function test_tutor_can_view_only_own_sessions(): void
    {
        $owner = $this->tutor();
        $otherTutor = $this->tutor();
        $ownerSchedule = $this->schedule($owner, $this->classRoom(), $this->subject());
        $otherSchedule = $this->schedule($otherTutor, $this->classRoom(), $this->subject());
        $ownerSession = LearningSession::create(array_merge($this->payload($ownerSchedule), [
            'start_time' => '09:00', 'end_time' => '11:00', 'status' => 'scheduled',
        ]));
        LearningSession::create(array_merge($this->payload($otherSchedule, ['topic' => 'Topik Tutor Lain']), [
            'start_time' => '09:00', 'end_time' => '11:00', 'status' => 'scheduled',
        ]));

        $this->actingAs($owner->user)
            ->get(route('tutor.sessions.index'))
            ->assertOk()
            ->assertSee($ownerSession->topic)
            ->assertDontSee('Topik Tutor Lain');
    }

    public function test_tutor_can_create_session_from_own_active_schedule_with_schedule_time(): void
    {
        $tutor = $this->tutor();
        $schedule = $this->schedule($tutor, $this->classRoom(), $this->subject());

        $this->actingAs($tutor->user)
            ->post(route('tutor.sessions.store'), array_merge($this->payload($schedule), [
                'start_time' => '00:00',
                'end_time' => '23:59',
                'status' => 'completed',
            ]))
            ->assertRedirect();

        $session = LearningSession::firstOrFail();

        $this->assertSame($schedule->id, $session->learning_schedule_id);
        $this->assertSame('2026-10-05', $session->session_date->format('Y-m-d'));
        $this->assertSame('09:00', $session->start_time->format('H:i'));
        $this->assertSame('11:00', $session->end_time->format('H:i'));
        $this->assertSame('scheduled', $session->status);
        $this->assertSame('Pecahan', $session->topic);
    }

    public function test_tutor_cannot_create_session_from_another_tutors_or_inactive_schedule(): void
    {
        $tutor = $this->tutor();
        $otherSchedule = $this->schedule($this->tutor(), $this->classRoom(), $this->subject());
        $inactiveSchedule = $this->schedule($tutor, $this->classRoom(), $this->subject(), ['status' => 'inactive']);

        $this->actingAs($tutor->user)
            ->post(route('tutor.sessions.store'), $this->payload($otherSchedule))
            ->assertNotFound();

        $this->actingAs($tutor->user)
            ->post(route('tutor.sessions.store'), $this->payload($inactiveSchedule))
            ->assertNotFound();
    }

    public function test_tutor_cannot_create_session_on_wrong_day_or_outside_effective_period(): void
    {
        $tutor = $this->tutor();
        $schedule = $this->schedule($tutor, $this->classRoom(), $this->subject());

        $this->actingAs($tutor->user)
            ->post(route('tutor.sessions.store'), $this->payload($schedule, ['session_date' => '2026-10-06']))
            ->assertSessionHasErrors('session_date');

        $this->actingAs($tutor->user)
            ->post(route('tutor.sessions.store'), $this->payload($schedule, ['session_date' => '2027-10-04']))
            ->assertSessionHasErrors('session_date');
    }

    public function test_tutor_cannot_create_duplicate_or_overlapping_tutor_or_class_session(): void
    {
        $tutor = $this->tutor();
        $classRoom = $this->classRoom();
        $subject = $this->subject();
        $schedule = $this->schedule($tutor, $classRoom, $subject);

        LearningSession::create(array_merge($this->payload($schedule), [
            'start_time' => '09:00', 'end_time' => '11:00', 'status' => 'scheduled',
        ]));

        $this->actingAs($tutor->user)
            ->post(route('tutor.sessions.store'), $this->payload($schedule))
            ->assertSessionHasErrors('session_date');

        $otherClassSchedule = $this->schedule($tutor, $this->classRoom(), $subject);
        $this->actingAs($tutor->user)
            ->post(route('tutor.sessions.store'), $this->payload($otherClassSchedule))
            ->assertSessionHasErrors('start_time');

        $otherTutor = $this->tutor();
        $classConflictSchedule = $this->schedule($tutor, $classRoom, $this->subject(), ['start_time' => '12:00', 'end_time' => '14:00']);
        $otherTutorSchedule = $this->schedule($otherTutor, $classRoom, $this->subject(), ['start_time' => '12:00', 'end_time' => '14:00']);
        LearningSession::create(array_merge($this->payload($otherTutorSchedule, ['topic' => 'Sesi tutor lain']), [
            'start_time' => '12:00', 'end_time' => '14:00', 'status' => 'scheduled',
        ]));

        $this->actingAs($tutor->user)
            ->post(route('tutor.sessions.store'), $this->payload($classConflictSchedule))
            ->assertSessionHasErrors('start_time');

        $this->assertSame(2, LearningSession::count());
    }

    public function test_tutor_cannot_open_or_update_another_tutors_session(): void
    {
        $owner = $this->tutor();
        $schedule = $this->schedule($owner, $this->classRoom(), $this->subject());
        $session = LearningSession::create(array_merge($this->payload($schedule), [
            'start_time' => '09:00', 'end_time' => '11:00', 'status' => 'scheduled',
        ]));
        $otherTutor = $this->tutor();

        $this->actingAs($otherTutor->user)
            ->get(route('tutor.sessions.show', $session))
            ->assertNotFound();

        $this->actingAs($otherTutor->user)
            ->put(route('tutor.sessions.update', $session), [
                'session_date' => '2026-10-12', 'status' => 'scheduled',
            ])
            ->assertNotFound();
    }

    public function test_tutor_session_detail_links_to_existing_attendance_flow_and_attendance_is_saved(): void
    {
        $tutor = $this->tutor();
        $classRoom = $this->classRoom();
        $schedule = $this->schedule($tutor, $classRoom, $this->subject());
        $student = $this->student($classRoom);

        $this->actingAs($tutor->user)
            ->post(route('tutor.sessions.store'), $this->payload($schedule))
            ->assertRedirect();

        $session = LearningSession::firstOrFail();

        $this->actingAs($tutor->user)
            ->get(route('tutor.sessions.show', $session))
            ->assertOk()
            ->assertSee('Kelola Absensi')
            ->assertSee($student->user->name);

        $this->actingAs($tutor->user)
            ->get(route('tutor.attendances.edit', $session))
            ->assertOk();

        $this->actingAs($tutor->user)
            ->put(route('tutor.attendances.update', $session), [
                'attendances' => [[
                    'student_id' => $student->id,
                    'status' => 'present',
                    'notes' => 'Hadir tepat waktu',
                ]],
            ])
            ->assertRedirect(route('tutor.attendances.index'));

        $this->assertDatabaseHas('student_attendances', [
            'learning_session_id' => $session->id,
            'student_id' => $student->id,
            'status' => 'present',
            'recorded_by' => $tutor->user_id,
        ]);
        $this->assertSame(1, StudentAttendance::count());
    }
}
