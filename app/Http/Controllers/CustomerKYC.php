<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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

    public function show($id)
    {
        return response()->json(
            CustomerKYCModel::findOrFail($id)
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'uuid'        => 'nullable|string|max:36|required_without:client_uuid',
            'client_uuid' => 'nullable|string|max:36|required_without:uuid',
            'fname'       => 'required|string|max:100',
            'lname'       => 'required|string|max:100',
            'dob'         => [
                'required',
                'date',
                'before_or_equal:' . now()->subYears(15)->toDateString(),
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
                // Insert with a NULL customer_id (column is nullable + unique),
                // then derive customer_id from the auto-increment id and update
                // in the same transaction. This avoids the "PENDING" race where
                // two concurrent inserts collide on a unique constraint.
                $customer = CustomerKYCModel::create([
                    'client_uuid' => $clientUuid,
                    'customer_id' => null,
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
            $existing = CustomerKYCModel::where('client_uuid', $clientUuid)->first();

            if ($existing) {
                return $this->successResponse($request, $existing, false);
            }

            Log::error('KYC store QueryException', [
                'uuid'  => $clientUuid,
                'error' => $e->getMessage(),
            ]);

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