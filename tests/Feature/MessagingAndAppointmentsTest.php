<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\AvailabilitySlot;
use App\Models\Candidate;
use App\Models\Message;
use App\Models\User;
use App\Notifications\AppointmentNotification;
use App\Notifications\NewMessageNotification;
use Carbon\CarbonImmutable;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\ChannelManager;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class MessagingAndAppointmentsTest extends TestCase
{
    use RefreshDatabase;

    private User $consultant;

    private Candidate $candidate;

    private User $student;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        Notification::fake();

        $this->consultant = User::factory()->consultant()->create();
        $this->candidate = Candidate::factory()->create(['assigned_to' => $this->consultant->id]);
        $this->student = User::factory()->student()->create(['candidate_id' => $this->candidate->id]);
        $this->candidate->update(['portal_user_id' => $this->student->id]);
    }

    // Messaging -------------------------------------------------------------

    public function test_staff_message_reaches_the_student_and_internal_notes_do_not(): void
    {
        $this->actingAs($this->consultant)->post(route('candidates.messages.store', $this->candidate), ['body' => 'Please send your passport scan.'])->assertRedirect();
        $this->actingAs($this->consultant)->post(route('candidates.messages.store', $this->candidate), ['body' => 'Student seems unsure about the course.', 'is_internal' => '1'])->assertRedirect();

        Notification::assertSentToTimes($this->student, NewMessageNotification::class, 1);

        $this->actingAs($this->student)->get(route('portal.messages'))
            ->assertOk()
            ->assertSee('Please send your passport scan.')
            ->assertDontSee('Student seems unsure about the course.');
    }

    public function test_a_student_reply_notifies_their_consultant(): void
    {
        $this->actingAs($this->student)->post(route('portal.messages.store'), ['body' => 'Sent it by email, thanks!'])->assertRedirect(route('portal.messages'));

        $this->assertDatabaseHas('messages', ['candidate_id' => $this->candidate->id, 'sender_id' => $this->student->id, 'is_internal' => false]);
        Notification::assertSentTo($this->consultant, NewMessageNotification::class);
        $this->actingAs($this->consultant)->get(route('candidates.show', $this->candidate))->assertOk()->assertSee('Sent it by email, thanks!');
    }

    public function test_a_student_cannot_mark_their_own_message_internal(): void
    {
        $this->actingAs($this->student)->post(route('portal.messages.store'), ['body' => 'Hello', 'is_internal' => '1']);

        $this->assertFalse(Message::sole()->is_internal);
    }

    public function test_another_consultant_cannot_message_someone_elses_student(): void
    {
        $other = User::factory()->consultant()->create();

        $this->actingAs($other)->post(route('candidates.messages.store', $this->candidate), ['body' => 'Hi'])->assertForbidden();
        $this->assertDatabaseCount('messages', 0);
    }

    public function test_students_cannot_use_the_staff_message_route(): void
    {
        $otherCandidate = Candidate::factory()->create();

        $this->actingAs($this->student)->post(route('candidates.messages.store', $otherCandidate), ['body' => 'Hi'])->assertForbidden();
        $this->assertDatabaseCount('messages', 0);
    }

    // Portal ----------------------------------------------------------------

    public function test_students_are_sent_to_their_portal_and_staff_cannot_open_it(): void
    {
        $this->actingAs($this->student)->get(route('dashboard'))->assertRedirect(route('portal.dashboard'));
        $this->actingAs($this->student)->get(route('portal.dashboard'))->assertOk()->assertSee($this->candidate->uid);

        $this->actingAs($this->consultant)->get(route('portal.dashboard'))->assertForbidden();
    }

    // Appointments ------------------------------------------------------------

    private function openHoursTomorrow(): CarbonImmutable
    {
        $tomorrow = CarbonImmutable::now(config('app.display_timezone'))->addDay();
        AvailabilitySlot::create(['user_id' => $this->consultant->id, 'weekday' => $tomorrow->dayOfWeekIso, 'starts_at' => '10:00', 'ends_at' => '12:00']);

        return CarbonImmutable::parse($tomorrow->format('Y-m-d').' 10:00', config('app.display_timezone'))->setTimezone('UTC');
    }

    public function test_staff_book_an_appointment_and_the_student_is_told(): void
    {
        $date = now(config('app.display_timezone'))->addDays(2)->format('Y-m-d');

        $this->actingAs($this->consultant)->post(route('appointments.store'), [
            'candidate_id' => $this->candidate->id, 'consultant_id' => $this->consultant->id,
            'date' => $date, 'time' => '14:30', 'duration' => 45, 'mode' => 'online',
        ])->assertRedirect(route('appointments.index'));

        $appointment = Appointment::sole();
        $this->assertSame('14:30', $appointment->starts_at->copy()->setTimezone(config('app.display_timezone'))->format('H:i'));
        $this->assertSame(45, (int) $appointment->starts_at->diffInMinutes($appointment->ends_at));
        Notification::assertSentTo($this->student, AppointmentNotification::class, fn ($n) => $n->event === AppointmentNotification::BOOKED);
    }

    public function test_a_clashing_booking_is_refused(): void
    {
        $date = now(config('app.display_timezone'))->addDays(2)->format('Y-m-d');
        $payload = ['candidate_id' => $this->candidate->id, 'consultant_id' => $this->consultant->id, 'date' => $date, 'time' => '14:00', 'duration' => 60, 'mode' => 'office'];

        $this->actingAs($this->consultant)->post(route('appointments.store'), $payload)->assertRedirect();
        $this->actingAs($this->consultant)->post(route('appointments.store'), [...$payload, 'time' => '14:30', 'duration' => 30])->assertSessionHasErrors('time');

        $this->assertDatabaseCount('appointments', 1);
    }

    public function test_a_consultant_cannot_book_for_another_consultants_student(): void
    {
        $other = User::factory()->consultant()->create();
        $date = now(config('app.display_timezone'))->addDays(2)->format('Y-m-d');

        $this->actingAs($other)->post(route('appointments.store'), [
            'candidate_id' => $this->candidate->id, 'consultant_id' => $other->id, 'date' => $date, 'time' => '10:00', 'duration' => 30, 'mode' => 'online',
        ])->assertForbidden();
    }

    public function test_a_student_books_an_open_slot_and_the_consultant_is_told(): void
    {
        $slot = $this->openHoursTomorrow();

        $this->actingAs($this->student)->get(route('portal.appointments'))->assertOk()->assertSee('Book this time');
        $this->actingAs($this->student)->post(route('portal.appointments.store'), ['slot' => $slot->toIso8601String(), 'mode' => 'online'])
            ->assertRedirect(route('portal.appointments'));

        $this->assertTrue(Appointment::sole()->starts_at->equalTo($slot));
        Notification::assertSentTo($this->consultant, AppointmentNotification::class);
    }

    public function test_a_student_cannot_book_outside_the_consultants_hours_or_a_taken_slot(): void
    {
        $slot = $this->openHoursTomorrow();

        $this->actingAs($this->student)->post(route('portal.appointments.store'), ['slot' => $slot->addHours(5)->toIso8601String(), 'mode' => 'online'])->assertSessionHasErrors('slot');
        $this->actingAs($this->student)->post(route('portal.appointments.store'), ['slot' => $slot->toIso8601String(), 'mode' => 'online']);
        $this->actingAs($this->student)->post(route('portal.appointments.store'), ['slot' => $slot->toIso8601String(), 'mode' => 'online'])->assertSessionHasErrors('slot');

        $this->assertDatabaseCount('appointments', 1);
    }

    public function test_a_student_can_cancel_only_their_own_appointment(): void
    {
        $slot = $this->openHoursTomorrow();
        $this->actingAs($this->student)->post(route('portal.appointments.store'), ['slot' => $slot->toIso8601String(), 'mode' => 'online']);
        $appointment = Appointment::sole();

        $otherCandidate = Candidate::factory()->create(['assigned_to' => $this->consultant->id]);
        $otherStudent = User::factory()->student()->create(['candidate_id' => $otherCandidate->id]);
        $this->actingAs($otherStudent)->post(route('portal.appointments.cancel', $appointment))->assertForbidden();
        $this->assertSame('booked', $appointment->fresh()->status);

        $this->actingAs($this->student)->post(route('portal.appointments.cancel', $appointment))->assertRedirect();
        $this->assertSame('cancelled', $appointment->fresh()->status);
    }

    public function test_consultants_manage_only_their_own_weekly_hours(): void
    {
        $this->actingAs($this->consultant)->post(route('availability.store'), ['weekday' => 1, 'starts_at' => '09:00', 'ends_at' => '12:00'])->assertRedirect();
        $this->actingAs($this->consultant)->post(route('availability.store'), ['weekday' => 1, 'starts_at' => '11:00', 'ends_at' => '13:00'])->assertSessionHasErrors('starts_at');
        $slot = AvailabilitySlot::sole();

        $other = User::factory()->consultant()->create();
        $this->actingAs($other)->delete(route('availability.destroy', $slot))->assertNotFound();
        $this->assertDatabaseCount('availability_slots', 1);
    }

    public function test_reminders_go_out_once_for_appointments_in_the_next_day(): void
    {
        $appointment = Appointment::create([
            'candidate_id' => $this->candidate->id, 'consultant_id' => $this->consultant->id,
            'starts_at' => now()->addHours(20), 'ends_at' => now()->addHours(20)->addMinutes(30), 'status' => 'booked', 'mode' => 'online',
        ]);

        $this->artisan('appointments:send-reminders')->assertSuccessful();
        $this->artisan('appointments:send-reminders')->assertSuccessful();

        Notification::assertSentToTimes($this->student, AppointmentNotification::class, 1);
        $this->assertNotNull($appointment->fresh()->reminded_at);
    }

    // Notification bell -------------------------------------------------------

    public function test_opening_a_notification_marks_it_read_and_stays_on_this_site(): void
    {
        Notification::swap(app(ChannelManager::class));
        $this->consultant->notifications()->create([
            'id' => (string) str()->uuid(), 'type' => 'test',
            'data' => ['title' => 'Hi', 'body' => 'x', 'url' => 'https://evil.example/steal'],
        ]);
        $item = $this->consultant->notifications()->sole();

        $this->actingAs($this->consultant)->get(route('notifications.open', $item->id))->assertRedirect(url('/'));
        $this->assertNotNull($item->fresh()->read_at);

        $this->actingAs($this->student)->get(route('notifications.open', $item->id))->assertNotFound();
    }
}
