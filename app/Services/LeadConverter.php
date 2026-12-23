<?php

namespace App\Services;

use App\Exceptions\LeadAlreadyConverted;
use App\Models\Candidate;
use App\Models\GdprConsent;
use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Converts a qualified lead into a candidate (student) record,
 * copying the relevant data and linking both records.
 */
class LeadConverter
{
    public function __construct(
        private readonly Uid $uid,
        private readonly CandidateAssigner $assigner,
    ) {}

    public function convert(Lead $lead, User $actor): Candidate
    {
        return DB::transaction(function () use ($lead, $actor) {
            // Lock the lead row, then check again: two requests converting at once must not both create a student.
            $lead = Lead::whereKey($lead->id)->lockForUpdate()->firstOrFail();

            if ($lead->candidate_id !== null || $lead->status === 'converted') {
                throw new LeadAlreadyConverted('This lead has already been converted.');
            }

            $candidate = Candidate::create([
                'uid' => $this->uid->next('candidate'),
                'first_name' => $lead->first_name,
                'last_name' => $lead->last_name ?? '',
                'email' => $lead->email,
                'phone' => $lead->phone,
                'country_of_residence' => $lead->country,
                'preferred_destination' => $lead->preferred_destination,
                'preferred_level' => $lead->preferred_level === 'Masters' ? 'Postgraduate' : $lead->preferred_level,
                'preferred_subject' => $lead->preferred_subject,
                'notes' => $lead->notes,
                'source' => $lead->source?->name ?? 'Website',
                'branch_id' => $lead->branch_id,
                'status' => 'active',
            ]);

            // Assign to the same consultant
            if ($lead->assigned_to) {
                $this->assigner->assign($candidate, User::find($lead->assigned_to), $actor);
            }

            // Mark lead as converted
            $lead->update([
                'status' => 'converted',
                'candidate_id' => $candidate->id,
                'converted_at' => now(),
            ]);

            // Link enquiry to lead if exists, and carry over the privacy notice acceptance it recorded.
            if ($lead->enquiry_id && $lead->enquiry) {
                $enquiry = $lead->enquiry;
                $enquiry->update(['lead_id' => $lead->id]);

                if ($enquiry->privacy_accepted_at) {
                    GdprConsent::create([
                        'candidate_id' => $candidate->id,
                        'consent_type' => 'privacy_notice',
                        'given' => true,
                        'policy_version' => $enquiry->privacy_policy_version,
                        'ip_address' => $enquiry->ip_address,
                        'given_at' => $enquiry->privacy_accepted_at,
                    ]);
                }
            }

            LeadActivity::create([
                'lead_id' => $lead->id,
                'user_id' => $actor->id,
                'type' => 'conversion',
                'description' => "Converted to student {$candidate->uid}",
                'meta' => ['candidate_id' => $candidate->id],
            ]);

            return $candidate;
        });
    }
}
