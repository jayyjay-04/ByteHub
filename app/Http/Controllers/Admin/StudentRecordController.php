<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StudentRecordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Student Records Page
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $students =
            StudentRecord::orderBy(
                'student_number'
            )->paginate(25);

        return view(
            'admin.student-records.index',
            compact('students')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Import CSV
    |--------------------------------------------------------------------------
    |
    | IMPORTANT:
    |
    | This importer DOES NOT delete the existing student list.
    |
    | Existing student number:
    |     -> update record
    |
    | New student number:
    |     -> create record
    |
    | Existing database records not included in the uploaded CSV:
    |     -> remain untouched
    |
    */

    public function import(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Validate Uploaded File
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'csv_file' => [
                'required',
                'file',
                'mimes:csv,txt',
                'max:5120',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Open CSV
        |--------------------------------------------------------------------------
        */

        $file =
            $request->file(
                'csv_file'
            );

        $handle =
            fopen(
                $file->getRealPath(),
                'r'
            );

        if (! $handle) {

            return back()
                ->withErrors([
                    'csv_file' => 'Unable to read the uploaded CSV file.',
                ]);

        }

        /*
        |--------------------------------------------------------------------------
        | Read Header
        |--------------------------------------------------------------------------
        */

        $rawHeaders =
            fgetcsv(
                $handle
            );

        if (! $rawHeaders) {

            fclose($handle);

            return back()
                ->withErrors([
                    'csv_file' => 'The CSV file is empty.',
                ]);

        }

        /*
        |--------------------------------------------------------------------------
        | Normalize Headers
        |--------------------------------------------------------------------------
        */

        $headers =
            array_map(

                function ($header) {

                    /*
                     * Remove UTF-8 BOM.
                     */

                    $header =
                        preg_replace(
                            '/^\xEF\xBB\xBF/',
                            '',
                            $header
                        );

                    /*
                     * Convert header to lowercase.
                     */

                    $header =
                        strtolower(
                            trim($header)
                        );

                    /*
                     * Convert spaces and hyphens
                     * to underscores.
                     */

                    $header =
                        str_replace(
                            [
                                ' ',
                                '-',
                            ],
                            '_',
                            $header
                        );

                    return $header;

                },

                $rawHeaders
            );

        /*
        |--------------------------------------------------------------------------
        | Required CSV Headers
        |--------------------------------------------------------------------------
        */

        $requiredHeaders = [

            /*
             * Step 1
             */
            'student_number',
            'first_name',
            'middle_name',
            'last_name',
            'mobile_number',
            'year_level',
            'section',

            /*
             * Step 2
             */
            'guardian_name',
            'relationship',
            'guardian_contact_number',
            'province',
            'city',
            'barangay',
            'street_address',

        ];

        /*
        |--------------------------------------------------------------------------
        | Check Missing Headers
        |--------------------------------------------------------------------------
        */

        foreach (
            $requiredHeaders as $requiredHeader
        ) {

            if (
                ! in_array(
                    $requiredHeader,
                    $headers,
                    true
                )
            ) {

                fclose($handle);

                return back()
                    ->withErrors([
                        'csv_file' => 'Missing required CSV column: '
                            .$requiredHeader,
                    ]);

            }

        }

        /*
        |--------------------------------------------------------------------------
        | Prepare Imported Students
        |--------------------------------------------------------------------------
        */

        $students = [];

        $lineNumber = 1;

        /*
        |--------------------------------------------------------------------------
        | Read CSV Rows
        |--------------------------------------------------------------------------
        */

        while (
            ($row = fgetcsv($handle)) !== false
        ) {

            $lineNumber++;

            /*
            |--------------------------------------------------------------------------
            | Skip Empty Rows
            |--------------------------------------------------------------------------
            */

            if (
                count(
                    array_filter(
                        $row,
                        fn ($value) => trim(
                            (string) $value
                        ) !== ''
                    )
                ) === 0
            ) {

                continue;

            }

            /*
            |--------------------------------------------------------------------------
            | Validate Column Count
            |--------------------------------------------------------------------------
            */

            if (
                count($row) !==
                count($headers)
            ) {

                fclose($handle);

                throw ValidationException::withMessages([
                    'csv_file' => "Invalid number of columns on CSV line {$lineNumber}.",
                ]);

            }

            /*
            |--------------------------------------------------------------------------
            | Combine Header + Row
            |--------------------------------------------------------------------------
            */

            $data =
                array_combine(
                    $headers,
                    $row
                );

            if (! $data) {

                fclose($handle);

                throw ValidationException::withMessages([
                    'csv_file' => "Unable to read CSV line {$lineNumber}.",
                ]);

            }

            /*
            |--------------------------------------------------------------------------
            | STEP 1 DATA
            |--------------------------------------------------------------------------
            */

            /*
             * Student Number
             */

            $studentNumber =
                preg_replace(
                    '/\D/',
                    '',
                    trim(
                        $data[
                            'student_number'
                        ] ?? ''
                    )
                );

            /*
             * First Name
             */

            $firstName =
                trim(
                    $data[
                        'first_name'
                    ] ?? ''
                );

            /*
             * Middle Name
             */

            $middleName =
                trim(
                    $data[
                        'middle_name'
                    ] ?? ''
                );

            /*
             * Last Name
             */

            $lastName =
                trim(
                    $data[
                        'last_name'
                    ] ?? ''
                );

            /*
             * Student Mobile Number
             */

            $mobileNumber =
                preg_replace(
                    '/\D/',
                    '',
                    trim(
                        $data[
                            'mobile_number'
                        ] ?? ''
                    )
                );

            /*
             * Year Level
             */

            $yearLevel =
                trim(
                    $data[
                        'year_level'
                    ] ?? ''
                );

            /*
             * Section
             */

            $section =
                strtoupper(
                    trim(
                        $data[
                            'section'
                        ] ?? ''
                    )
                );

            /*
            |--------------------------------------------------------------------------
            | STEP 2 DATA
            |--------------------------------------------------------------------------
            */

            /*
             * Guardian Name
             */

            $guardianName =
                trim(
                    $data[
                        'guardian_name'
                    ] ?? ''
                );

            /*
             * Relationship
             */

            $relationship =
                trim(
                    $data[
                        'relationship'
                    ] ?? ''
                );

            /*
             * Guardian Contact Number
             */

            $guardianContactNumber =
                preg_replace(
                    '/\D/',
                    '',
                    trim(
                        $data[
                            'guardian_contact_number'
                        ] ?? ''
                    )
                );

            /*
             * Province
             */

            $province =
                trim(
                    $data[
                        'province'
                    ] ?? ''
                );

            /*
             * City
             */

            $city =
                trim(
                    $data[
                        'city'
                    ] ?? ''
                );

            /*
             * Barangay
             */

            $barangay =
                trim(
                    $data[
                        'barangay'
                    ] ?? ''
                );

            /*
             * Street Address
             */

            $streetAddress =
                trim(
                    $data[
                        'street_address'
                    ] ?? ''
                );

            /*
            |--------------------------------------------------------------------------
            | Validate Student Number
            |--------------------------------------------------------------------------
            */

            if (
                strlen(
                    $studentNumber
                ) !== 10
            ) {

                fclose($handle);

                throw ValidationException::withMessages([
                    'csv_file' => "Invalid student number on CSV line {$lineNumber}. Student numbers must contain exactly 10 digits.",
                ]);

            }

            /*
            |--------------------------------------------------------------------------
            | Validate Student Name
            |--------------------------------------------------------------------------
            */

            if (
                $firstName === '' ||
                $lastName === ''
            ) {

                fclose($handle);

                throw ValidationException::withMessages([
                    'csv_file' => "Missing student name on CSV line {$lineNumber}.",
                ]);

            }

            /*
            |--------------------------------------------------------------------------
            | Validate Student Mobile Number
            |--------------------------------------------------------------------------
            */

            if (
                ! preg_match(
                    '/^09\d{9}$/',
                    $mobileNumber
                )
            ) {

                fclose($handle);

                throw ValidationException::withMessages([
                    'csv_file' => "Invalid student mobile number on CSV line {$lineNumber}. Use an 11-digit Philippine mobile number starting with 09.",
                ]);

            }

            /*
            |--------------------------------------------------------------------------
            | Validate Year Level
            |--------------------------------------------------------------------------
            */

            $validYearLevels = [
                '1st Year',
                '2nd Year',
                '3rd Year',
                '4th Year',
            ];

            if (
                ! in_array(
                    $yearLevel,
                    $validYearLevels,
                    true
                )
            ) {

                fclose($handle);

                throw ValidationException::withMessages([
                    'csv_file' => "Invalid year level on CSV line {$lineNumber}. Use 1st Year, 2nd Year, 3rd Year, or 4th Year.",
                ]);

            }

            /*
            |--------------------------------------------------------------------------
            | Validate Section
            |--------------------------------------------------------------------------
            */

            if (
                ! preg_match(
                    '/^[A-Za-z]$/',
                    $section
                )
            ) {

                fclose($handle);

                throw ValidationException::withMessages([
                    'csv_file' => "Invalid section on CSV line {$lineNumber}. Section must contain exactly one letter.",
                ]);

            }

            /*
            |--------------------------------------------------------------------------
            | Validate Guardian Name
            |--------------------------------------------------------------------------
            */

            if (
                $guardianName === ''
            ) {

                fclose($handle);

                throw ValidationException::withMessages([
                    'csv_file' => "Missing parent/guardian name on CSV line {$lineNumber}.",
                ]);

            }

            /*
            |--------------------------------------------------------------------------
            | Validate Relationship
            |--------------------------------------------------------------------------
            */

            if (
                $relationship === ''
            ) {

                fclose($handle);

                throw ValidationException::withMessages([
                    'csv_file' => "Missing guardian relationship on CSV line {$lineNumber}.",
                ]);

            }

            /*
            |--------------------------------------------------------------------------
            | Validate Guardian Contact Number
            |--------------------------------------------------------------------------
            */

            if (
                ! preg_match(
                    '/^09\d{9}$/',
                    $guardianContactNumber
                )
            ) {

                fclose($handle);

                throw ValidationException::withMessages([
                    'csv_file' => "Invalid guardian contact number on CSV line {$lineNumber}. Use an 11-digit Philippine mobile number starting with 09.",
                ]);

            }

            /*
            |--------------------------------------------------------------------------
            | Validate Province
            |--------------------------------------------------------------------------
            */

            if (
                $province === ''
            ) {

                fclose($handle);

                throw ValidationException::withMessages([
                    'csv_file' => "Missing province on CSV line {$lineNumber}.",
                ]);

            }

            /*
            |--------------------------------------------------------------------------
            | Validate City
            |--------------------------------------------------------------------------
            */

            if (
                $city === ''
            ) {

                fclose($handle);

                throw ValidationException::withMessages([
                    'csv_file' => "Missing city or municipality on CSV line {$lineNumber}.",
                ]);

            }

            /*
            |--------------------------------------------------------------------------
            | Validate Barangay
            |--------------------------------------------------------------------------
            */

            if (
                $barangay === ''
            ) {

                fclose($handle);

                throw ValidationException::withMessages([
                    'csv_file' => "Missing barangay on CSV line {$lineNumber}.",
                ]);

            }

            /*
            |--------------------------------------------------------------------------
            | Validate Street Address
            |--------------------------------------------------------------------------
            */

            if (
                $streetAddress === ''
            ) {

                fclose($handle);

                throw ValidationException::withMessages([
                    'csv_file' => "Missing street address on CSV line {$lineNumber}.",
                ]);

            }

            /*
            |--------------------------------------------------------------------------
            | Duplicate Student Number Inside Same CSV
            |--------------------------------------------------------------------------
            |
            | Keep the first occurrence.
            |
            */

            if (
                isset(
                    $students[
                        $studentNumber
                    ]
                )
            ) {

                continue;

            }

            /*
            |--------------------------------------------------------------------------
            | Prepare Student Data
            |--------------------------------------------------------------------------
            */

            $students[
                $studentNumber
            ] = [

                /*
                 * Step 1
                 */

                'student_number' => $studentNumber,

                'first_name' => $firstName,

                'middle_name' => $middleName !== ''
                        ? $middleName
                        : null,

                'last_name' => $lastName,

                'mobile_number' => $mobileNumber,

                'year_level' => $yearLevel,

                'section' => $section,

                /*
                 * Step 2
                 */

                'guardian_name' => $guardianName,

                'relationship' => $relationship,

                'guardian_contact_number' => $guardianContactNumber,

                'province' => $province,

                'city' => $city,

                'barangay' => $barangay,

                'street_address' => $streetAddress,

            ];

        }

        /*
        |--------------------------------------------------------------------------
        | Close CSV
        |--------------------------------------------------------------------------
        */

        fclose($handle);

        /*
        |--------------------------------------------------------------------------
        | Make Sure CSV Contains Students
        |--------------------------------------------------------------------------
        */

        if (
            empty($students)
        ) {

            return back()
                ->withErrors([
                    'csv_file' => 'The CSV file does not contain any student records.',
                ]);

        }

        /*
        |--------------------------------------------------------------------------
        | Import Counters
        |--------------------------------------------------------------------------
        */

        $addedCount = 0;

        $updatedCount = 0;

        /*
        |--------------------------------------------------------------------------
        | Add / Update Records
        |--------------------------------------------------------------------------
        |
        | IMPORTANT:
        |
        | We DO NOT call:
        |
        | StudentRecord::query()->delete();
        |
        | Existing records remain.
        |
        */

        DB::transaction(
            function () use (
                $students,
                &$addedCount,
                &$updatedCount
            ) {

                foreach (
                    $students as $studentData
                ) {

                    /*
                     * Check whether this student
                     * already exists.
                     */

                    $existingStudent =
                        StudentRecord::where(
                            'student_number',
                            $studentData[
                                'student_number'
                            ]
                        )->first();

                    /*
                    |--------------------------------------------------------------------------
                    | Existing Student
                    |--------------------------------------------------------------------------
                    */

                    if ($existingStudent) {

                        /*
                         * Update the existing record
                         * with the latest CSV values.
                         */

                        $existingStudent->update([
                            'first_name' => $studentData[
                                    'first_name'
                                ],

                            'middle_name' => $studentData[
                                    'middle_name'
                                ],

                            'last_name' => $studentData[
                                    'last_name'
                                ],

                            'mobile_number' => $studentData[
                                    'mobile_number'
                                ],

                            'year_level' => $studentData[
                                    'year_level'
                                ],

                            'section' => $studentData[
                                    'section'
                                ],

                            'guardian_name' => $studentData[
                                    'guardian_name'
                                ],

                            'relationship' => $studentData[
                                    'relationship'
                                ],

                            'guardian_contact_number' => $studentData[
                                    'guardian_contact_number'
                                ],

                            'province' => $studentData[
                                    'province'
                                ],

                            'city' => $studentData[
                                    'city'
                                ],

                            'barangay' => $studentData[
                                    'barangay'
                                ],

                            'street_address' => $studentData[
                                    'street_address'
                                ],
                        ]);

                        $updatedCount++;

                        continue;

                    }

                    /*
                    |--------------------------------------------------------------------------
                    | New Student
                    |--------------------------------------------------------------------------
                    */

                    StudentRecord::create(
                        $studentData
                    );

                    $addedCount++;

                }

            }
        );

        /*
        |--------------------------------------------------------------------------
        | Success Message
        |--------------------------------------------------------------------------
        */

        return back()
            ->with(
                'success',
                "{$addedCount} new student record(s) added and {$updatedCount} existing student record(s) updated successfully."
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Student Record
    |--------------------------------------------------------------------------
    */

    public function destroy(
        StudentRecord $studentRecord
    ) {

        $studentNumber =
            $studentRecord
                ->student_number;

        $studentRecord->delete();

        return back()
            ->with(
                'success',
                "Student {$studentNumber} was deleted successfully."
            );
    }
}
