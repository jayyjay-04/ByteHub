<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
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

        $attachment = null;

        if ($request->hasFile('attachment')) {

            $attachment = Storage::disk(
                config('filesystems.default')
            )->putFile(
                'expense-files',
                $request->file('attachment')
            );
        }

        Expense::create([
            'title' => $request->title,
            'category' => $request->category,
            'amount' => $request->amount,
            'expense_date' => $request->expense_date,
            'description' => $request->description,
            'status' => 'pending',
            'attachment' => $attachment,
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.fees.index', [
                'tab' => 'expenses',
            ])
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

        $attachment = $expense->attachment;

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

        $expense->update([
            'title' => $request->title,
            'category' => $request->category,
            'amount' => $request->amount,
            'expense_date' => $request->expense_date,
            'description' => $request->description,

            // Any edited expense must return to pending.
            'status' => 'pending',

            'attachment' => $attachment,
        ]);

        return redirect()
            ->route('admin.fees.index', [
                'tab' => 'expenses',
            ])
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

        $expense->update([
            'status' => 'approved',
        ]);

        return redirect()
            ->route('admin.fees.index', [
                'tab' => 'expenses',
            ])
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

        $expense->update([
            'status' => 'rejected',
        ]);

        return redirect()
            ->route('admin.fees.index', [
                'tab' => 'expenses',
            ])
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

        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        /*
        |--------------------------------------------------------------------------
        | Approved Expenses Cannot Be Deleted
        |--------------------------------------------------------------------------
        */

        if ($expense->status === 'approved') {
            return redirect()
                ->route('admin.fees.index', [
                    'tab' => 'expenses',
                ])
                ->with(
                    'error',
                    'Approved expenses cannot be deleted.'
                );
        }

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

        return redirect()
            ->route('admin.fees.index', [
                'tab' => 'expenses',
            ])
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
    | Only Admin and Treasurer can create, modify,
    | reject, or delete expense records.
    |
    | Expense approval is restricted to Admin through
    | the route middleware.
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

        if ($user->role === 'admin') {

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
