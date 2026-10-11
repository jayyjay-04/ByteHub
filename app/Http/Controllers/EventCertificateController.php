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
        | Event Must Be Finished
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
        | Create / Retrieve Certificate Record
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
            resource_path(
                'certificates/event-participation-template.pdf'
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
        | Generate PDF
        |--------------------------------------------------------------------------
        */

        $pdf =
            new Fpdi(
                'L',
                'mm',
                'A4'
            );

        $pdf->SetAutoPageBreak(
            false
        );

        /*
        |--------------------------------------------------------------------------
        | Import Template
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

        $this->writeCenteredText(
            $pdf,
            $memberName,
            40,
            107,
            217,
            20,
            12
        );

        /*
        |--------------------------------------------------------------------------
        | Membership ID
        |--------------------------------------------------------------------------
        */

        $this->writeText(
            $pdf,
            (string) $memberProfile->membership_id,
            211,
            128.5,
            38,
            10,
            7
        );

        /*
        |--------------------------------------------------------------------------
        | Event Name
        |--------------------------------------------------------------------------
        */

        $this->writeText(
            $pdf,
            $event->title,
            143,
            158.5,
            48,
            10,
            6
        );

        /*
        |--------------------------------------------------------------------------
        | Event Date
        |--------------------------------------------------------------------------
        */

        $this->writeText(
            $pdf,
            $eventDate,
            143,
            166.2,
            48,
            9,
            6
        );

        /*
        |--------------------------------------------------------------------------
        | Generated Date
        |--------------------------------------------------------------------------
        |
        | Cover the template placeholder before printing the actual date.
        |
        */

        $pdf->SetFillColor(
            255,
            255,
            255
        );

        $pdf->Rect(
            149,
            188.1,
            29,
            5,
            'F'
        );

        $this->writeText(
            $pdf,
            $generatedDate,
            151,
            188.2,
            25,
            7,
            6
        );

        /*
        |--------------------------------------------------------------------------
        | Certificate Number
        |--------------------------------------------------------------------------
        */

        $pdf->SetTextColor(
            80,
            80,
            80
        );

        $pdf->SetFont(
            'Helvetica',
            '',
            7
        );

        $pdf->SetXY(
            218,
            16
        );

        $pdf->Cell(
            60,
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
        | Download File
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

        $pdfContent =
            $pdf->Output(
                'S'
            );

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
    | Write Normal Text
    |--------------------------------------------------------------------------
    */

    private function writeText(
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

        do {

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

            $fontSize -= 0.5;

        } while (
            $fontSize >=
            $minimumFontSize
        );

        $pdf->SetTextColor(
            25,
            25,
            25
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
    | Write Centered Recipient Name
    |--------------------------------------------------------------------------
    */

    private function writeCenteredText(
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
        | CS BYTE Blue
        |--------------------------------------------------------------------------
        */

        $pdf->SetTextColor(
            49,
            82,
            160
        );

        $pdf->SetXY(
            $x,
            $y
        );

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
    | Convert UTF-8 Text For FPDF Core Fonts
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

        return $converted
            !== false
                ? $converted
                : $text;
    }
}
