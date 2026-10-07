<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentRecord;
use App\Services\AuditTrailService;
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

        $students = StudentRecord::orderBy('student_number')

            ->paginate(25);

        return view(

            'admin.student-records.index',

            compact('students')

        );

    }

    /*

    |--------------------------------------------------------------------------

    | Import CSV

    |--------------------------------------------------------------------------

    */

    public function import(Request $request)
    {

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

        | Open Uploaded CSV

        |--------------------------------------------------------------------------

        */

        $file = $request->file('csv_file');

        $handle = fopen(

            $file->getRealPath(),

            'r'

        );

        if (! $handle) {

            return back()->withErrors([

                'csv_file' => 'Unable to read the uploaded CSV file.',

            ]);

        }

        /*

        |--------------------------------------------------------------------------

        | Read Header

        |--------------------------------------------------------------------------

        */

        $rawHeaders = fgetcsv($handle);

        if (! $rawHeaders) {

            fclose($handle);

            return back()->withErrors([

                'csv_file' => 'The CSV file is empty.',

            ]);

        }

        /*

        |--------------------------------------------------------------------------

        | Normalize Header Names

        |--------------------------------------------------------------------------

        */

        $headers = array_map(

            function ($header) {

                /*

                 * Remove UTF-8 BOM.

                 */

                $header = preg_replace(

                    '/^\xEF\xBB\xBF/',

                    '',

                    $header

                );

                /*

                 * Lowercase and trim.

                 */

                $header = strtolower(

                    trim($header)

                );

                /*

                 * Convert spaces and dashes to underscores.

                 */

                $header = str_replace(

                    [' ', '-'],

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

                return back()->withErrors([

                    'csv_file' => 'Missing required CSV column: '

                        .$requiredHeader,

                ]);

            }

        }

        /*

        |--------------------------------------------------------------------------

        | Read Student Rows

        |--------------------------------------------------------------------------

        */

        $students = [];

        $lineNumber = 1;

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

                count($row) !== count($headers)

            ) {

                fclose($handle);

                throw ValidationException::withMessages([
                    'csv_file' => "Invalid number of columns on CSV line {$lineNumber}.",

                ]);

            }

            /*

            |--------------------------------------------------------------------------

            | Combine Header And Row

            |--------------------------------------------------------------------------

            */

            $data = array_combine(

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

            | Clean Step 1 Values

            |--------------------------------------------------------------------------

            */

            $studentNumber =

                preg_replace(

                    '/\D/',

                    '',

                    trim(

                        $data['student_number'] ?? ''

                    )

                );

            $firstName =

                trim(

                    $data['first_name'] ?? ''

                );

            $middleName =

                trim(

                    $data['middle_name'] ?? ''

                );

            $lastName =

                trim(

                    $data['last_name'] ?? ''

                );

            $mobileNumber =

                preg_replace(

                    '/\D/',

                    '',

                    trim(

                        $data['mobile_number'] ?? ''

                    )

                );

            $yearLevel =

                trim(

                    $data['year_level'] ?? ''

                );

            $section =

                strtoupper(

                    trim(

                        $data['section'] ?? ''

                    )

                );

            /*

            |--------------------------------------------------------------------------

            | Clean Step 2 Values

            |--------------------------------------------------------------------------

            */

            $guardianName =

                trim(

                    $data['guardian_name'] ?? ''

                );

            $relationship =

                trim(

                    $data['relationship'] ?? ''

                );

            $guardianContactNumber =

                preg_replace(

                    '/\D/',

                    '',

                    trim(

                        $data['guardian_contact_number'] ?? ''

                    )

                );

            $province =

                trim(

                    $data['province'] ?? ''

                );

            $city =

                trim(

                    $data['city'] ?? ''

                );

            $barangay =

                trim(

                    $data['barangay'] ?? ''

                );

            $streetAddress =

                trim(

                    $data['street_address'] ?? ''

                );

            /*

            |--------------------------------------------------------------------------

            | Validate Student Number

            |--------------------------------------------------------------------------

            */

            if (

                strlen($studentNumber) !== 10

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

            |

            | Student mobile number must contain 11 digits and start with 09.

            |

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

            | Validate City / Municipality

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

            | Skip Duplicate Student Numbers Inside CSV

            |--------------------------------------------------------------------------

            |

            | If a student number appears more than once, ByteHub keeps the

            | first occurrence and ignores later duplicate rows.

            |

            */

            if (

                isset(

                    $students[$studentNumber]

                )

            ) {

                continue;

            }

            /*

            |--------------------------------------------------------------------------

            | Prepare Student Record

            |--------------------------------------------------------------------------

            */

            $students[$studentNumber] = [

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

                /*

                 * Timestamps

                 */

                'created_at' => now(),

                'updated_at' => now(),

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

            return back()->withErrors([

                'csv_file' => 'The CSV file does not contain any student records.',

            ]);

        }

        /*

        |--------------------------------------------------------------------------

        | Replace Existing Official Student List

        |--------------------------------------------------------------------------

        |

        | Everything is done inside a transaction.

        |

        | The existing student list is only removed after the uploaded CSV

        | has already passed validation.

        |

        */

        DB::transaction(

            function () use ($students) {

                /*

                 * Remove old official list.

                 */

                StudentRecord::query()

                    ->delete();

                /*

                 * Insert new official list.

                 */

                StudentRecord::insert(

                    array_values(

                        $students

                    )

                );

            }

        );

        /*

        |--------------------------------------------------------------------------

        | Success

        |--------------------------------------------------------------------------

        */

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        |
        | Log only after the complete CSV replacement succeeds.
        |
        */

        AuditTrailService::log(
            'Imported official student records'
        );

        return back()->with(

            'success',

            count($students)

                .' student records imported successfully.'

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

            $studentRecord->student_number;

        $studentRecord->delete();

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Deleted student record: '.$studentNumber
        );

        return back()->with(

            'success',

            "Student {$studentNumber} was deleted successfully."

        );

    }
}
