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
        |
        | We use the original issuance date.
        | Re-downloading the certificate does not change this.
        |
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
        | Import Existing Certificate Template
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
        | Large serif font.
        | Positioned directly above the decorative center line.
        |
        */

        $this->writeRecipientName(
            $pdf,
            $memberName,
            54,
            111.5,
            189,
            25,
            15
        );

        /*
        |--------------------------------------------------------------------------
        | Membership ID
        |--------------------------------------------------------------------------
        |
        | Positioned directly above the Membership ID blank line.
        |
        */

        $this->writeFieldText(
            $pdf,
            (string) $memberProfile->membership_id,
            210.5,
            130.0,
            39,
            12,
            9
        );

        /*
        |--------------------------------------------------------------------------
        | Event Name
        |--------------------------------------------------------------------------
        */

        $this->writeFieldText(
            $pdf,
            $event->title,
            141.5,
            159.7,
            56,
            11,
            8
        );

        /*
        |--------------------------------------------------------------------------
        | Event Date
        |--------------------------------------------------------------------------
        */

        $this->writeFieldText(
            $pdf,
            $eventDate,
            141.5,
            167.4,
            56,
            10,
            8
        );

        /*
        |--------------------------------------------------------------------------
        | Generated Date
        |--------------------------------------------------------------------------
        |
        | Cover the original [00/00/0000] placeholder first.
        |
        */

        $pdf->SetFillColor(
            255,
            255,
            255
        );

        $pdf->Rect(
            149.5,
            187.9,
            30,
            5.5,
            'F'
        );

        $this->writeGeneratedDate(
            $pdf,
            $generatedDate,
            148.5,
            187.9,
            32,
            8
        );

        /*
        |--------------------------------------------------------------------------
        | Certificate Number
        |--------------------------------------------------------------------------
        */

        $pdf->SetTextColor(
            70,
            70,
            70
        );

        $pdf->SetFont(
            'Helvetica',
            '',
            8
        );

        $pdf->SetXY(
            202,
            16.5
        );

        $pdf->Cell(
            75,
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
        | Generate PDF Content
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
    |
    | Times Bold Italic gives a more elegant certificate appearance.
    |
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
        | Similar Blue Used By Template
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
            9,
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
        | Auto Fit Text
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
            35,
            35,
            35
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
            5,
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
            45,
            45,
            45
        );

        $pdf->SetXY(
            $x,
            $y
        );

        $pdf->Cell(
            $width,
            5,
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
