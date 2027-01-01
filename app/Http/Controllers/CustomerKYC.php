<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use App\Models\CustomerKYC as CustomerKYCModel;

class CustomerKYC extends Controller   // ← matches the file name
{
    public function index()
    {
        return view('welcome', [
            'rows' => CustomerKYCModel::latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'uuid'        => 'nullable|uuid',
            'client_uuid' => 'nullable|uuid',
            'customer_id' => 'required|string|max:50',
            'fname'       => 'required|string|max:100',
            'lname'       => 'required|string|max:100',
            'dob'         => 'required|date|before:2011-01-01',
            'gender'      => 'nullable|in:male,female,other',
        ]);

        $clientUuid = $validated['uuid'] ?? $validated['client_uuid'] ?? null;

        if (! $clientUuid) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors'  => ['uuid' => ['A UUID is required.']],
            ], 422);
        }

        try {
            $row = CustomerKYCModel::firstOrCreate(
                ['client_uuid' => $clientUuid],
                [
                    'customer_id' => $validated['customer_id'],
                    'fname'       => $validated['fname'],
                    'lname'       => $validated['lname'],
                    'dob'         => $validated['dob'],
                    'gender'      => $validated['gender'] ?? null,
                ]
            );
        } catch (QueryException $e) {
            $row = CustomerKYCModel::where('client_uuid', $clientUuid)->first();
            if (! $row) {
                return response()->json(['message' => 'Database error.'], 500);
            }
        }

        $status = $row->wasRecentlyCreated ? 201 : 200;

        if ($request->expectsJson()) {
            return response()->json([
                'id'          => $row->id,
                'client_uuid' => $row->client_uuid,
                'message'     => $row->wasRecentlyCreated ? 'Created.' : 'Already exists.',
            ], $status);
        }

        return redirect()->route('kyc.index')->with(
            'success',
            $row->wasRecentlyCreated
                ? 'CustomerKYC record saved.'
                : 'CustomerKYC record already existed.'
        );
    }
}