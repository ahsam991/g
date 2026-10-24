<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\Message;
use App\Models\Role;
use App\Models\User;
use App\Notifications\NewMessageNotification;

/** Posts a message to a student's thread and tells the other side. Internal notes notify nobody. */
class MessagingService
{
    public function send(Candidate $candidate, User $sender, string $body, bool $internal = false, ?int $applicationId = null): Message
    {
        $fromStudent = $sender->isStudent();

        $message = Message::create([
            'candidate_id' => $candidate->id,
            'application_id' => $applicationId,
            'sender_id' => $sender->id,
            'body' => $body,
            'is_internal' => $fromStudent ? false : $internal,
            'read_by_student_at' => $fromStudent ? now() : null,
            'read_by_staff_at' => $fromStudent ? null : now(),
        ]);

        if ($message->is_internal) {
            return $message;
        }

        if ($fromStudent) {
            $staff = $candidate->consultant
                ? collect([$candidate->consultant])
                : User::whereHas('role', fn ($q) => $q->where('slug', Role::ADMIN))->get();
            foreach ($staff as $user) {
                $user->notify(new NewMessageNotification($message, route('candidates.show', $candidate).'#messages'));
            }
        } elseif ($candidate->portalAccount) {
            $candidate->portalAccount->notify(new NewMessageNotification($message, route('portal.messages')));
        }

        return $message;
    }
}
