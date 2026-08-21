<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Store Expense
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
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

            $attachment = $request->file('attachment')
                ->store('expense-files', 'public');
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

            $attachment = $request->file('attachment')
                ->store('expense-files', 'public');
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
}
