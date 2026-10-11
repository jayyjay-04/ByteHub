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
        |
        | Increased from 25pt → 28pt.
        |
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
        |
        | Increased from 12pt → 14pt.
        |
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
        | Increased from 11pt → 14pt.
        | Shifted LEFT.
        |
        */

        $this->writeFieldText(
            $pdf,
            $event->title,
            135.5,
            159.3,
            56,
            14,
            10
        );

        /*
        |--------------------------------------------------------------------------
        | Event Date
        |--------------------------------------------------------------------------
        |
        | Increased from 10pt → 13pt.
        | Shifted LEFT.
        |
        */

        $this->writeFieldText(
            $pdf,
            $eventDate,
            135.5,
            167.0,
            56,
            13,
            10
        );

        /*
        |--------------------------------------------------------------------------
        | Generated Date
        |--------------------------------------------------------------------------
        |
        | Increased from 8pt → 10pt.
        |
        */

        $pdf->SetFillColor(
            255,
            255,
            255
        );

        $pdf->Rect(
            149.5,
            187.6,
            31,
            6,
            'F'
        );

        $this->writeGeneratedDate(
            $pdf,
            $generatedDate,
            148,
            187.4,
            34,
            10
        );

        /*
        |--------------------------------------------------------------------------
        | Certificate Number
        |--------------------------------------------------------------------------
        |
        | Increased from 8pt → 9pt.
        |
        */

        $pdf->SetTextColor(
            70,
            70,
            70
        );

        $pdf->SetFont(
            'Helvetica',
            '',
            9
        );

        $pdf->SetXY(
            198,
            16
        );

        $pdf->Cell(
            79,
            4,
            $this->pdfText(
                'Certificate No: '.
                $certificate->certificate_number
            ),
            0,
            0,
            'R'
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
        | Template-Like Blue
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
        | Center Recipient Name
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
    | - Membership ID
    | - Event Name
    | - Event Date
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
        | Center Field Value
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
    | Generated Date
    |--------------------------------------------------------------------------
    */

    private function writeGeneratedDate(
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

        $pdf->SetFont(
            'Times',
            'B',
            $fontSize
        );

        $pdf->SetTextColor(
            40,
            40,
            40
        );

        $pdf->SetXY(
            $x,
            $y
        );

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
