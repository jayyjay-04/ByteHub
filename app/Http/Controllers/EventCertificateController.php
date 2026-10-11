<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use App\Models\EventCertificate;
use App\Models\EventEvaluation;
use Carbon\Carbon;
use Illuminate\Http\Response;
use setasign\Fpdi\Fpdi;

class EventCertificateController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Download Event Certificate
    |--------------------------------------------------------------------------
    */

    public function download(
        Event $event
    ): Response {

        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Refresh Event Status
        |--------------------------------------------------------------------------
        */

        $event->updateEventStatus();

        $event->refresh();

        /*
        |--------------------------------------------------------------------------
        | Finished Event Required
        |--------------------------------------------------------------------------
        */

        abort_unless(
            $event->event_status === 'finished',
            403,
            'Certificate is only available after the event has finished.'
        );

        /*
        |--------------------------------------------------------------------------
        | Attendance Required
        |--------------------------------------------------------------------------
        */

        $hasAttendance =
            Attendance::where(
                'event_id',
                $event->id
            )
                ->where(
                    'user_id',
                    $user->id
                )
                ->exists();

        abort_unless(
            $hasAttendance,
            403,
            'Certificate unavailable because no attendance record was found.'
        );

        /*
        |--------------------------------------------------------------------------
        | Evaluation Required
        |--------------------------------------------------------------------------
        */

        $hasEvaluation =
            EventEvaluation::where(
                'event_id',
                $event->id
            )
                ->where(
                    'user_id',
                    $user->id
                )
                ->exists();

        abort_unless(
            $hasEvaluation,
            403,
            'Complete the event evaluation before downloading your certificate.'
        );

        /*
        |--------------------------------------------------------------------------
        | Member Profile
        |--------------------------------------------------------------------------
        */

        $memberProfile =
            $user->memberProfile;

        abort_unless(
            $memberProfile,
            403,
            'Member profile was not found.'
        );

        abort_unless(
            $memberProfile->membership_id,
            403,
            'Membership ID was not found.'
        );

        /*
        |--------------------------------------------------------------------------
        | Certificate Number
        |--------------------------------------------------------------------------
        */

        $certificateNumber =
            'BYTE-CERT-'.
            Carbon::parse(
                $event->event_date
            )->format('Y').
            '-'.
            str_pad(
                (string) $event->id,
                5,
                '0',
                STR_PAD_LEFT
            ).
            '-'.
            str_pad(
                (string) $user->id,
                6,
                '0',
                STR_PAD_LEFT
            );

        /*
        |--------------------------------------------------------------------------
        | Create / Reuse Certificate Record
        |--------------------------------------------------------------------------
        */

        $certificate =
            EventCertificate::firstOrCreate(

                [
                    'event_id' => $event->id,

                    'user_id' => $user->id,
                ],

                [
                    'certificate_number' => $certificateNumber,

                    'issued_at' => now(),
                ]
            );

        /*
        |--------------------------------------------------------------------------
        | Certificate Template
        |--------------------------------------------------------------------------
        */

        $templatePath =
            app_path(
                'certificates/templates/event-participation-template.pdf'
            );

        abort_unless(
            file_exists($templatePath),
            500,
            'Certificate template was not found.'
        );

        /*
        |--------------------------------------------------------------------------
        | Member Name
        |--------------------------------------------------------------------------
        */

        $memberName =
            $memberProfile->fullName();

        if (! $memberName) {

            $memberName =
                $user->username;
        }

        /*
        |--------------------------------------------------------------------------
        | Event Date
        |--------------------------------------------------------------------------
        */

        $eventDate =
            Carbon::parse(
                $event->event_date
            )->format(
                'F d, Y'
            );

        /*
        |--------------------------------------------------------------------------
        | Generated Date
        |--------------------------------------------------------------------------
        */

        $generatedDate =
            $certificate
                ->issued_at
                ->format(
                    'm/d/Y'
                );

        /*
        |--------------------------------------------------------------------------
        | Create PDF
        |--------------------------------------------------------------------------
        */

        $pdf =
            new Fpdi;

        $pdf->SetAutoPageBreak(
            false
        );

        /*
        |--------------------------------------------------------------------------
        | Import Certificate Template
        |--------------------------------------------------------------------------
        */

        $pdf->setSourceFile(
            $templatePath
        );

        $templateId =
            $pdf->importPage(1);

        $templateSize =
            $pdf->getTemplateSize(
                $templateId
            );

        $pdf->AddPage(
            $templateSize[
                'orientation'
            ],
            [
                $templateSize[
                    'width'
                ],
                $templateSize[
                    'height'
                ],
            ]
        );

        $pdf->useTemplate(
            $templateId
        );

        /*
        |--------------------------------------------------------------------------
        | Recipient Name
        |--------------------------------------------------------------------------
        */

        $this->writeRecipientName(
            $pdf,
            $memberName,
            50,
            110.8,
            197,
            28,
            17
        );

        /*
        |--------------------------------------------------------------------------
        | Membership ID
        |--------------------------------------------------------------------------
        */

        $this->writeFieldText(
            $pdf,
            (string) $memberProfile->membership_id,
            209.5,
            129.5,
            40,
            14,
            10
        );

        /*
        |--------------------------------------------------------------------------
        | Event Name
        |--------------------------------------------------------------------------
        |
        | IMPORTANT:
        |
        | The value begins AFTER the "Event Name:" label.
        |
        | The available width is intentionally restricted to the underline.
        | Longer event names automatically shrink instead of overlapping
        | the label.
        |
        */

        $this->writeFieldText(
            $pdf,
            $event->title,
            143.0,
            159.3,
            44.0,
            13,
            6
        );

        /*
        |--------------------------------------------------------------------------
        | Event Date
        |--------------------------------------------------------------------------
        */

        $this->writeFieldText(
            $pdf,
            $eventDate,
            143.0,
            167.0,
            44.0,
            12,
            7
        );

        /*
        |--------------------------------------------------------------------------
        | Certificate Number
        |--------------------------------------------------------------------------
        |
        | Top-right corner.
        |
        */

        $this->writeTopRightText(
            $pdf,
            'Certificate No: '.
            $certificate->certificate_number,
            194,
            15.5,
            83,
            8.5
        );

        /*
        |--------------------------------------------------------------------------
        | Generated Date
        |--------------------------------------------------------------------------
        |
        | Directly under the Certificate Number.
        |
        */

        $this->writeTopRightText(
            $pdf,
            'Generated Date: '.
            $generatedDate,
            194,
            20.3,
            83,
            8
        );

        /*
        |--------------------------------------------------------------------------
        | Safe Download Filename
        |--------------------------------------------------------------------------
        */

        $safeEventName =
            preg_replace(
                '/[^A-Za-z0-9\-_]/',
                '-',
                $event->title
            );

        $safeEventName =
            trim(
                preg_replace(
                    '/-+/',
                    '-',
                    $safeEventName
                ),
                '-'
            );

        $fileName =
            'ByteHub-Certificate-'.
            (
                $safeEventName
                    ?: 'Event'
            ).
            '.pdf';

        /*
        |--------------------------------------------------------------------------
        | Generate PDF
        |--------------------------------------------------------------------------
        */

        $pdfContent =
            $pdf->Output(
                'S'
            );

        /*
        |--------------------------------------------------------------------------
        | Download Response
        |--------------------------------------------------------------------------
        */

        return response(
            $pdfContent,
            200,
            [
                'Content-Type' => 'application/pdf',

                'Content-Disposition' => 'attachment; filename="'.
                    $fileName.
                    '"',

                'Cache-Control' => 'private, no-store, no-cache, must-revalidate, max-age=0',

                'Pragma' => 'no-cache',
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Recipient Name
    |--------------------------------------------------------------------------
    */

    private function writeRecipientName(
        Fpdi $pdf,
        string $text,
        float $x,
        float $y,
        float $width,
        float $maximumFontSize,
        float $minimumFontSize
    ): void {

        $text =
            $this->pdfText(
                $text
            );

        $fontSize =
            $maximumFontSize;

        /*
        |--------------------------------------------------------------------------
        | Automatically Shrink Long Names
        |--------------------------------------------------------------------------
        */

        do {

            $pdf->SetFont(
                'Times',
                'BI',
                $fontSize
            );

            if (
                $pdf->GetStringWidth(
                    $text
                ) <= $width
            ) {

                break;
            }

            $fontSize -= 0.5;

        } while (
            $fontSize >=
            $minimumFontSize
        );

        /*
        |--------------------------------------------------------------------------
        | Template Blue
        |--------------------------------------------------------------------------
        */

        $pdf->SetTextColor(
            40,
            73,
            145
        );

        /*
        |--------------------------------------------------------------------------
        | Position
        |--------------------------------------------------------------------------
        */

        $pdf->SetXY(
            $x,
            $y
        );

        /*
        |--------------------------------------------------------------------------
        | Center Name
        |--------------------------------------------------------------------------
        */

        $pdf->Cell(
            $width,
            10,
            $text,
            0,
            0,
            'C'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Certificate Field Text
    |--------------------------------------------------------------------------
    |
    | Used for:
    |
    | - Membership ID
    | - Event Name
    | - Event Date
    |
    | The text automatically shrinks until it fits completely inside the
    | supplied width.
    |
    */

    private function writeFieldText(
        Fpdi $pdf,
        string $text,
        float $x,
        float $y,
        float $width,
        float $maximumFontSize,
        float $minimumFontSize
    ): void {

        $text =
            $this->pdfText(
                $text
            );

        $fontSize =
            $maximumFontSize;

        /*
        |--------------------------------------------------------------------------
        | Automatically Fit Long Values
        |--------------------------------------------------------------------------
        */

        do {

            $pdf->SetFont(
                'Times',
                'B',
                $fontSize
            );

            if (
                $pdf->GetStringWidth(
                    $text
                ) <= $width
            ) {

                break;
            }

            $fontSize -= 0.5;

        } while (
            $fontSize >=
            $minimumFontSize
        );

        /*
        |--------------------------------------------------------------------------
        | Final Safety Check
        |--------------------------------------------------------------------------
        |
        | If the value is exceptionally long, continue shrinking slightly
        | below the preferred minimum so it can never enter the label area.
        |
        */

        while (
            $pdf->GetStringWidth(
                $text
            ) > $width
            &&
            $fontSize > 4.5
        ) {

            $fontSize -= 0.25;

            $pdf->SetFont(
                'Times',
                'B',
                $fontSize
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Dark Text
        |--------------------------------------------------------------------------
        */

        $pdf->SetTextColor(
            30,
            30,
            30
        );

        /*
        |--------------------------------------------------------------------------
        | Position
        |--------------------------------------------------------------------------
        */

        $pdf->SetXY(
            $x,
            $y
        );

        /*
        |--------------------------------------------------------------------------
        | Center Value On Line
        |--------------------------------------------------------------------------
        */

        $pdf->Cell(
            $width,
            6,
            $text,
            0,
            0,
            'C'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Top Right Text
    |--------------------------------------------------------------------------
    |
    | Used for:
    |
    | - Certificate Number
    | - Generated Date
    |
    */

    private function writeTopRightText(
        Fpdi $pdf,
        string $text,
        float $x,
        float $y,
        float $width,
        float $fontSize
    ): void {

        $text =
            $this->pdfText(
                $text
            );

        /*
        |--------------------------------------------------------------------------
        | Auto Shrink
        |--------------------------------------------------------------------------
        */

        while (
            $fontSize > 6
        ) {

            $pdf->SetFont(
                'Helvetica',
                '',
                $fontSize
            );

            if (
                $pdf->GetStringWidth(
                    $text
                ) <= $width
            ) {

                break;
            }

            $fontSize -= 0.25;
        }

        /*
        |--------------------------------------------------------------------------
        | Text Style
        |--------------------------------------------------------------------------
        */

        $pdf->SetTextColor(
            70,
            70,
            70
        );

        /*
        |--------------------------------------------------------------------------
        | Position
        |--------------------------------------------------------------------------
        */

        $pdf->SetXY(
            $x,
            $y
        );

        /*
        |--------------------------------------------------------------------------
        | Right Align
        |--------------------------------------------------------------------------
        */

        $pdf->Cell(
            $width,
            4,
            $text,
            0,
            0,
            'R'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Convert UTF-8 For FPDF Core Fonts
    |--------------------------------------------------------------------------
    */

    private function pdfText(
        string $text
    ): string {

        $converted =
            iconv(
                'UTF-8',
                'Windows-1252//TRANSLIT//IGNORE',
                $text
            );

        return $converted !== false
            ? $converted
            : $text;
    }
}
