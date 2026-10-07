<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fee;
use App\Services\AuditTrailService;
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

        /*
        |--------------------------------------------------------------------------
        | Create Fee
        |--------------------------------------------------------------------------
        */

        $fee = Fee::create($validated);

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Created fee: '.$fee->title
        );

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
                [
                    'tab' => 'fees',
                ]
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
    |
    | Viewing is not recorded in the Audit Trail.
    |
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

        /*
        |--------------------------------------------------------------------------
        | Update Fee
        |--------------------------------------------------------------------------
        */

        $fee->update($validated);

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Updated fee: '.$fee->title
        );

        return redirect()
            ->route(
                'admin.fees.index',
                [
                    'tab' => 'fees',
                ]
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

        /*
        |--------------------------------------------------------------------------
        | Save Fee Name Before Archive
        |--------------------------------------------------------------------------
        */

        $feeTitle = $fee->title;

        /*
        |--------------------------------------------------------------------------
        | Archive Fee
        |--------------------------------------------------------------------------
        */

        $fee->delete();

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Archived fee: '.$feeTitle
        );

        return redirect()
            ->route(
                'admin.fees.index',
                [
                    'tab' => 'fees',
                ]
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
    |
    | Viewing archived records is not recorded in the Audit Trail.
    |
    */

    public function archived()
    {
        $this->authorizeFeeManagement();

        $fees = Fee::onlyTrashed()
            ->with(
                'creator.memberProfile'
            )
            ->latest(
                'deleted_at'
            )
            ->get();

        return view(
            'admin.fees.modals.archived-fees',
            compact(
                'fees'
            )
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

        /*
        |--------------------------------------------------------------------------
        | Restore
        |--------------------------------------------------------------------------
        */

        $fee->restore();

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Restored fee: '.$fee->title
        );

        return redirect()
            ->route(
                'admin.fees.index',
                [
                    'tab' => 'fees',
                ]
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

        /*
        |--------------------------------------------------------------------------
        | Save Name Before Permanent Deletion
        |--------------------------------------------------------------------------
        */

        $feeTitle = $fee->title;

        /*
        |--------------------------------------------------------------------------
        | Permanently Delete
        |--------------------------------------------------------------------------
        */

        $fee->forceDelete();

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Permanently deleted fee: '.$feeTitle
        );

        return redirect()
            ->route(
                'admin.fees.index',
                [
                    'tab' => 'fees',
                ]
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

        if (
            $user->role === 'admin'
        ) {

            return;
        }

        abort(403);
    }
}
