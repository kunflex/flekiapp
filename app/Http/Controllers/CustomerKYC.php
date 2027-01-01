<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use App\Models\CustomerKYC as CustomerKYCModel;

class CustomerKYC extends Controller
{
    /**
     * Generate customer ID from the database record ID.
     */
    private function customerID(int $sequence): string
    {
        return 'CUST-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Display customer KYC records.
     */
    public function index()
    {
        return view('welcome', [
            'rows' => CustomerKYCModel::latest()->get(),
            'nextCustomerId' => $this->customerID(
                ((int) CustomerKYCModel::max('id')) + 1
            ),
        ]);
    }

    /**
     * Store customer KYC information.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'uuid' => 'nullable|uuid|required_without:client_uuid',
            'client_uuid' => 'nullable|uuid|required_without:uuid',
            'fname' => 'required|string|max:100',
            'lname' => 'required|string|max:100',
            'dob' => 'required|date|before:2011-01-01',
            'gender' => 'nullable|in:male,female,other',
        ]);

        // Accept either uuid or client_uuid.
        $clientUuid = $validated['uuid']
            ?? $validated['client_uuid'];

        try {

            // Check for an existing customer.
            $existing = CustomerKYCModel::where(
                'client_uuid',
                $clientUuid
            )->first();

            if ($existing) {
                return $this->successResponse(
                    $request,
                    $existing,
                    false
                );
            }

            // Create customer inside a database transaction.
            $row = DB::transaction(function () use ($validated, $clientUuid) {

                $customer = CustomerKYCModel::create([
                    'client_uuid' => $clientUuid,
                    'fname' => $validated['fname'],
                    'lname' => $validated['lname'],
                    'dob' => $validated['dob'],
                    'gender' => $validated['gender'] ?? null,
                ]);

                // Generate a unique customer ID from its primary key.
                $customer->customer_id = $this->customerID(
                    (int) $customer->id
                );

                $customer->save();

                return $customer;
            });

            return $this->successResponse(
                $request,
                $row,
                true
            );

        } catch (QueryException $e) {

            // Handle duplicate UUID requests safely.
            $existing = CustomerKYCModel::where(
                'client_uuid',
                $clientUuid
            )->first();

            if ($existing) {
                return $this->successResponse(
                    $request,
                    $existing,
                    false
                );
            }

            return response()->json([
                'message' => 'Database error.',
                'detail' => config('app.debug')
                    ? $e->getMessage()
                    : null,
            ], 500);
        }
    }

    /**
     * Standard response for successful requests.
     */
    private function successResponse(
        Request $request,
        CustomerKYCModel $row,
        bool $created
    ) {
        $status = $created ? 201 : 200;

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $row->id,
                'customer_id' => $row->customer_id,
                'client_uuid' => $row->client_uuid,
                'message' => $created
                    ? 'Customer created successfully.'
                    : 'Customer already exists.',
            ], $status);
        }

        return redirect()
            ->route('kyc.index')
            ->with(
                'success',
                $created
                    ? 'Customer KYC record saved successfully.'
                    : 'Customer KYC record already exists.'
            );
    }
}
