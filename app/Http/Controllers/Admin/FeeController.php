<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fee;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class FeeController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Store Fee
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $this->authorizeFeeManagement();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'fee_type' => 'required|in:membership,merchandise',
            'amount' => 'required|numeric|min:0',

            'duration_months' => [
                'nullable',
                'required_if:fee_type,membership',
                'in:5',
            ],

            'due_date' => 'required|date',
            'status' => 'required|in:open,closed',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Membership Fee Rules
        |--------------------------------------------------------------------------
        */

        if ($validated['fee_type'] === 'membership') {

            $validated['duration_months'] = 5;
            $validated['amount'] = 50;

        } else {

            $validated['duration_months'] = null;

        }

        $validated['created_by'] = auth()->id();

        $fee = Fee::create($validated);

        /*
        |--------------------------------------------------------------------------
        | Notify Members
        |--------------------------------------------------------------------------
        */

        $type = ucfirst($fee->fee_type);

        NotificationService::notifyMembers(

            "New {$type} Fee",

            '"'.$fee->title.'" is now available for payment.',

            'payment',

            route('member.fees.index')

        );

        return redirect()
            ->route(
                'admin.fees.index',
                ['tab' => 'fees']
            )
            ->with(
                'success',
                'Fee created successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | View Fee
    |--------------------------------------------------------------------------
    */

    public function show(Fee $fee)
    {
        $this->authorizeFeeManagement();

        return response()->json($fee);
    }

    /*
    |--------------------------------------------------------------------------
    | Update Fee
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Fee $fee
    ) {
        $this->authorizeFeeManagement();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'fee_type' => 'required|in:membership,merchandise',
            'amount' => 'required|numeric|min:0',

            'duration_months' => [
                'nullable',
                'required_if:fee_type,membership',
                'in:5',
            ],

            'due_date' => 'required|date',
            'status' => 'required|in:open,closed',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Membership Fee Rules
        |--------------------------------------------------------------------------
        */

        if ($validated['fee_type'] === 'membership') {

            $validated['duration_months'] = 5;
            $validated['amount'] = 50;

        } else {

            $validated['duration_months'] = null;

        }

        $fee->update($validated);

        return redirect()
            ->route(
                'admin.fees.index',
                ['tab' => 'fees']
            )
            ->with(
                'success',
                'Fee updated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Archive Fee
    |--------------------------------------------------------------------------
    */

    public function archive(Fee $fee)
    {
        $this->authorizeFeeManagement();

        $fee->delete();

        return redirect()
            ->route(
                'admin.fees.index',
                ['tab' => 'fees']
            )
            ->with(
                'success',
                'Fee archived successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Archived Fees
    |--------------------------------------------------------------------------
    */

    public function archived()
    {
        $this->authorizeFeeManagement();

        $fees = Fee::onlyTrashed()
            ->with('creator.memberProfile')
            ->latest('deleted_at')
            ->get();

        return view(
            'admin.fees.modals.archived-fees',
            compact('fees')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Restore Fee
    |--------------------------------------------------------------------------
    */

    public function restore($id)
    {
        $this->authorizeFeeManagement();

        $fee = Fee::onlyTrashed()
            ->findOrFail($id);

        $fee->restore();

        return redirect()
            ->route(
                'admin.fees.index',
                ['tab' => 'fees']
            )
            ->with(
                'success',
                'Fee restored successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Permanently Delete Fee
    |--------------------------------------------------------------------------
    */

    public function forceDelete($id)
    {
        $this->authorizePermanentDeletion();

        $fee = Fee::onlyTrashed()
            ->findOrFail($id);

        $fee->forceDelete();

        return redirect()
            ->route(
                'admin.fees.index',
                ['tab' => 'fees']
            )
            ->with(
                'success',
                'Fee permanently deleted.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization: Fee Management
    |--------------------------------------------------------------------------
    |
    | Admin and Treasurer can manage fees.
    |
    */

    private function authorizeFeeManagement(): void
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

    /*
    |--------------------------------------------------------------------------
    | Authorization: Permanent Deletion
    |--------------------------------------------------------------------------
    |
    | Permanent deletion is restricted to Admin.
    |
    */

    private function authorizePermanentDeletion(): void
    {
        $user = auth()->user();

        if ($user->role === 'admin') {

            return;

        }

        abort(403);
    }
}
