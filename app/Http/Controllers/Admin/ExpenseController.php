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
            'expense_date' => 'required|date',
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
            'expense_date' => 'required|date',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,approved,rejected',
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
            'status' => $request->status,
            'attachment' => $attachment,
        ]);

        return redirect()
            ->route('admin.fees.index', [
                'tab' => 'expenses',
            ])
            ->with(
                'success',
                'Expense updated successfully.'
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
        $this->authorizeExpenseManagement();

        if ($expense->attachment) {

            Storage::disk(
                config('filesystems.default')
            )->delete(
                $expense->attachment
            );
        }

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
    | Only Admin and Treasurer can create, modify, approve,
    | reject, or delete expense records.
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
