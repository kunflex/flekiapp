<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use App\Models\CustomerKYC as CustomerKYCModel;

class CustomerKYC extends Controller
{
    private function customerID(int $sequence): string
    {
        return 'CUST-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    public function index()
    {
        return view('welcome', [
            'rows' => CustomerKYCModel::latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        // uuid / client_uuid are validated as strings (not strict uuid) so a
        // browser-generated fallback UUID never 422s.
        // customer_id is intentionally NOT accepted — it is always generated
        // server-side from the row's primary key.
        $validated = $request->validate([
            'uuid'        => 'nullable|string|max:36|required_without:client_uuid',
            'client_uuid' => 'nullable|string|max:36|required_without:uuid',
            'fname'       => 'required|string|max:100',
            'lname'       => 'required|string|max:100',
            'dob'         => [
                'required',
                'date',
                'before:' . now()->subYears(15)->toDateString(),
            ],
            'gender'      => 'nullable|in:male,female,other',
        ]);

        $clientUuid = $validated['uuid'] ?? $validated['client_uuid'];

        try {
            // Idempotency: if this client_uuid was already synced, return it.
            $existing = CustomerKYCModel::where('client_uuid', $clientUuid)->first();

            if ($existing) {
                return $this->successResponse($request, $existing, false);
            }

            $row = DB::transaction(function () use ($validated, $clientUuid) {
                // Insert with a temporary placeholder, then derive customer_id
                // from the auto-increment id and update in the same transaction.
                $customer = CustomerKYCModel::create([
                    'client_uuid' => $clientUuid,
                    'customer_id' => 'PENDING',
                    'fname'       => $validated['fname'],
                    'lname'       => $validated['lname'],
                    'dob'         => $validated['dob'],
                    'gender'      => $validated['gender'] ?? null,
                ]);

                $customer->customer_id = $this->customerID((int) $customer->id);
                $customer->save();

                return $customer;
            });

            return $this->successResponse($request, $row, true);
        } catch (QueryException $e) {
            // Race condition: another request inserted the same client_uuid
            // between our SELECT and INSERT (unique constraint violation).
            // Requires a UNIQUE index on client_uuid — see migration note below.
            $existing = CustomerKYCModel::where('client_uuid', $clientUuid)->first();

            if ($existing) {
                return $this->successResponse($request, $existing, false);
            }

            return response()->json([
                'message' => 'Database error.',
                'detail'  => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    private function successResponse(Request $request, CustomerKYCModel $row, bool $created)
    {
        $status = $created ? 201 : 200;

        if ($request->expectsJson()) {
            return response()->json([
                'id'          => $row->id,
                'customer_id' => $row->customer_id,
                'client_uuid' => $row->client_uuid,
                'message'     => $created
                    ? 'Customer created successfully.'
                    : 'Customer already exists.',
            ], $status);
        }

        return redirect()->back()->with(
            'success',
            $created
                ? 'Customer KYC record saved successfully.'
                : 'Customer KYC record already exists.'
        );
    }
}