<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Services\AuditTrailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ExpenseController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Store Expense
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->authorizeExpenseManagement();

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'expense_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'description' => 'nullable|string',
            'attachment' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Handle Attachment
        |--------------------------------------------------------------------------
        */

        $attachment = null;

        if ($request->hasFile('attachment')) {

            $attachment = Storage::disk(
                config('filesystems.default')
            )->putFile(
                'expense-files',
                $request->file('attachment')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Create Expense
        |--------------------------------------------------------------------------
        */

        $expense = Expense::create([
            'title' => $request->title,
            'category' => $request->category,
            'amount' => $request->amount,
            'expense_date' => $request->expense_date,
            'description' => $request->description,
            'status' => 'pending',
            'attachment' => $attachment,
            'created_by' => auth()->id(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Created expense: '.$expense->title
        );

        return redirect()
            ->route(
                'admin.fees.index',
                [
                    'tab' => 'expenses',
                ]
            )
            ->with(
                'success',
                'Expense added successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Expense
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Expense $expense
    ) {
        $this->authorizeExpenseManagement();

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'expense_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'description' => 'nullable|string',
            'attachment' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Existing Attachment
        |--------------------------------------------------------------------------
        */

        $attachment =
            $expense->attachment;

        /*
        |--------------------------------------------------------------------------
        | Replace Attachment If Uploaded
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('attachment')) {

            if ($expense->attachment) {

                Storage::disk(
                    config('filesystems.default')
                )->delete(
                    $expense->attachment
                );
            }

            $attachment = Storage::disk(
                config('filesystems.default')
            )->putFile(
                'expense-files',
                $request->file('attachment')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Update Expense
        |--------------------------------------------------------------------------
        */

        $expense->update([
            'title' => $request->title,
            'category' => $request->category,
            'amount' => $request->amount,
            'expense_date' => $request->expense_date,
            'description' => $request->description,

            /*
            |--------------------------------------------------------------------------
            | Edited Expenses Return To Pending
            |--------------------------------------------------------------------------
            */

            'status' => 'pending',

            'attachment' => $attachment,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Updated expense: '.$expense->title
        );

        return redirect()
            ->route(
                'admin.fees.index',
                [
                    'tab' => 'expenses',
                ]
            )
            ->with(
                'success',
                'Expense updated successfully and returned to pending status.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Approve Expense
    |--------------------------------------------------------------------------
    */

    public function approve(Expense $expense)
    {
        $this->authorizeExpenseManagement();

        /*
        |--------------------------------------------------------------------------
        | Approve
        |--------------------------------------------------------------------------
        */

        $expense->update([
            'status' => 'approved',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Approved expense: '.$expense->title
        );

        return redirect()
            ->route(
                'admin.fees.index',
                [
                    'tab' => 'expenses',
                ]
            )
            ->with(
                'success',
                'Expense approved successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Reject Expense
    |--------------------------------------------------------------------------
    */

    public function reject(Expense $expense)
    {
        $this->authorizeExpenseManagement();

        /*
        |--------------------------------------------------------------------------
        | Reject
        |--------------------------------------------------------------------------
        */

        $expense->update([
            'status' => 'rejected',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Rejected expense: '.$expense->title
        );

        return redirect()
            ->route(
                'admin.fees.index',
                [
                    'tab' => 'expenses',
                ]
            )
            ->with(
                'success',
                'Expense rejected successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Expense
    |--------------------------------------------------------------------------
    */

    public function destroy(Expense $expense)
    {
        /*
        |--------------------------------------------------------------------------
        | Admin Only
        |--------------------------------------------------------------------------
        |
        | The route already restricts this action to Admin.
        | Keep the controller authorization as an additional safeguard.
        |
        */

        if (
            auth()->user()->role !== 'admin'
        ) {

            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | Approved Expenses Cannot Be Deleted
        |--------------------------------------------------------------------------
        */

        if (
            $expense->status === 'approved'
        ) {

            return redirect()
                ->route(
                    'admin.fees.index',
                    [
                        'tab' => 'expenses',
                    ]
                )
                ->with(
                    'error',
                    'Approved expenses cannot be deleted.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Save Title Before Delete
        |--------------------------------------------------------------------------
        */

        $expenseTitle =
            $expense->title;

        /*
        |--------------------------------------------------------------------------
        | Delete Attachment
        |--------------------------------------------------------------------------
        */

        if ($expense->attachment) {

            Storage::disk(
                config('filesystems.default')
            )->delete(
                $expense->attachment
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Delete Expense
        |--------------------------------------------------------------------------
        */

        $expense->delete();

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Deleted expense: '.$expenseTitle
        );

        return redirect()
            ->route(
                'admin.fees.index',
                [
                    'tab' => 'expenses',
                ]
            )
            ->with(
                'success',
                'Expense deleted successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization: Expense Management
    |--------------------------------------------------------------------------
    |
    | Admin and Treasurer can create and update expenses.
    |
    | Expense approval and deletion are further restricted
    | by route middleware where applicable.
    |
    */

    private function authorizeExpenseManagement(): void
    {
        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Admin
        |--------------------------------------------------------------------------
        */

        if (
            $user->role === 'admin'
        ) {

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Treasurer
        |--------------------------------------------------------------------------
        */

        if (
            $user->role === 'officer' &&
            $user->officer_position === 'treasurer'
        ) {

            return;
        }

        abort(403);
    }
}
