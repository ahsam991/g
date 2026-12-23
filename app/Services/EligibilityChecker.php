<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\Course;

/**
 * Compares a student's English and academic results with a course's entry requirements.
 * Returns eligible (true), not eligible (false) or unknown (null) when a needed result is not on file.
 */
class EligibilityChecker
{
    /** @return array{eligible: bool|null, reasons: array<int, string>} */
    public function check(Candidate $candidate, Course $course): array
    {
        $reasons = [];
        $unknown = false;
        $failed = false;

        if ($course->ielts_min !== null) {
            $ielts = $this->bestIelts($candidate);
            if ($ielts === null) {
                $unknown = true;
                $reasons[] = 'No IELTS result on file (needs '.$course->ielts_min.').';
            } elseif ($ielts < (float) $course->ielts_min) {
                $failed = true;
                $reasons[] = "IELTS {$ielts} is below the required {$course->ielts_min}.";
            }
        }

        if ($course->gpa_min !== null) {
            $gpa = $this->bestGpaOutOfFour($candidate);
            if ($gpa === null) {
                $unknown = true;
                $reasons[] = 'No GPA on file (needs '.$course->gpa_min.' out of 4).';
            } elseif ($gpa < (float) $course->gpa_min) {
                $failed = true;
                $reasons[] = 'GPA '.number_format($gpa, 2)." is below the required {$course->gpa_min} out of 4.";
            }
        }

        return [
            'eligible' => $failed ? false : ($unknown ? null : true),
            'reasons' => $reasons,
        ];
    }

    private function bestIelts(Candidate $candidate): ?float
    {
        $best = $candidate->englishTests
            ->filter(fn ($test) => stripos((string) $test->type, 'ielts') !== false && $test->overall !== null)
            ->max('overall');

        return $best === null ? null : (float) $best;
    }

    /** GPAs on other scales (for example 5 or 10) are converted to a 4-point scale. */
    private function bestGpaOutOfFour(Candidate $candidate): ?float
    {
        $values = $candidate->qualifications
            ->filter(fn ($q) => $q->gpa !== null)
            ->map(fn ($q) => (float) $q->gpa / max((float) ($q->gpa_scale ?: 4), 0.01) * 4);

        return $values->isEmpty() ? null : (float) $values->max();
    }
}
