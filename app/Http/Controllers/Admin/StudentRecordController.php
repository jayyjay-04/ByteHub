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
                 * Remove UTF-8 BOM from the first CSV header.
                 */
                $header = preg_replace(
                    '/^\xEF\xBB\xBF/',
                    '',
                    $header
                );

                $header = strtolower(
                    trim($header)
                );

                $header = str_replace(
                    [' ', '-'],
                    '_',
                    $header
                );

                return $header;
            },
            $rawHeaders
        );

        $requiredHeaders = [
            'student_number',
            'first_name',
            'last_name',
            'year_level',
            'section',
        ];

        foreach ($requiredHeaders as $requiredHeader) {

            if (! in_array(
                $requiredHeader,
                $headers,
                true
            )) {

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
             * Skip completely empty rows.
             */
            if (
                count(
                    array_filter(
                        $row,
                        fn ($value) => trim((string) $value) !== ''
                    )
                ) === 0
            ) {
                continue;
            }

            /*
             * Make sure each row has the same number
             * of columns as the CSV header.
             */
            if (
                count($row) !== count($headers)
            ) {

                fclose($handle);

                throw ValidationException::withMessages([
                    'csv_file' => "Invalid number of columns on CSV line {$lineNumber}.",
                ]);
            }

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
            | Clean Values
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
            | Validate Required Names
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

            if ($section === '') {

                fclose($handle);

                throw ValidationException::withMessages([
                    'csv_file' => "Missing section on CSV line {$lineNumber}.",
                ]);
            }

            /*
|--------------------------------------------------------------------------
| Skip Duplicate Student Numbers Inside CSV
|--------------------------------------------------------------------------
|
| If the same student number appears more than once in the CSV,
| ByteHub keeps the first occurrence and ignores the duplicate row.
|
*/

            if (isset($students[$studentNumber])) {
                continue;
            }

            $students[$studentNumber] = [
                'student_number' => $studentNumber,

                'first_name' => $firstName,

                'middle_name' => $middleName !== ''
                        ? $middleName
                        : null,

                'last_name' => $lastName,

                'year_level' => $yearLevel,

                'section' => $section,

                'created_at' => now(),

                'updated_at' => now(),
            ];
        }

        fclose($handle);

        if (empty($students)) {

            return back()->withErrors([
                'csv_file' => 'The CSV file does not contain any student records.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Replace Existing Official Student List
        |--------------------------------------------------------------------------
        |
        | This runs inside a transaction.
        |
        | If importing fails, the old list remains.
        |
        */

        DB::transaction(
            function () use ($students) {

                StudentRecord::query()->delete();

                StudentRecord::insert(
                    array_values($students)
                );
            }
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
    |
    | Admin can remove an individual student from the official BSIT list.
    |
    */

    public function destroy(StudentRecord $studentRecord)
    {
        $studentNumber = $studentRecord->student_number;

        $studentRecord->delete();

        return back()->with(
            'success',
            "Student {$studentNumber} was deleted successfully."
        );
    }
}
