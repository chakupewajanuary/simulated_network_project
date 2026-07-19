<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AgentProfile;
use Illuminate\Support\Facades\Hash;

class NetworkController extends Controller
{
    public function verifyAgent(Request $request)
    {
        $agentCode = $request->agent_code;
        $agentPassword = $request->agent_account_password;

        $nationalId = $request->national_id;
        $businessLicense = $request->business_license;
        $tinnumber=$request->tin_number;

        $agent = AgentProfile::with('network', 'user')
            ->where('agent_code', $agentCode)
            ->first();

        if (!$agent) {
            return response()->json([
                'success' => false,
                'message' => 'Agent account not found'
            ], 404);
        }

        if (!$agent->user) {
            return response()->json([
                'success' => false,
                'message' => 'User account not found'
            ], 404);
        }

        // Verify National ID
        if ($agent->user->id_number !== $nationalId) {
            return response()->json([
                'success' => false,
                'message' => 'National ID verification failed'
            ], 401);
        }

        // Verify Business License (TIN)
        if ($agent->business_license !== $businessLicense) {
            return response()->json([
                'success' => false,
                'message' => 'Business license verification failed'
            ], 401);
        }
        // Verify Business License (TIN)
        if ($agent->tin !== $tinnumber) {
            return response()->json([
                'success' => false,
                'message' => 'Agent tin number verification failed'
            ], 401);
        }

        // Verify Password
        if (!Hash::check($agentPassword, $agent->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid password'
            ], 401);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'agent_code' => $agent->agent_code,
                'account_name' => $agent->user->full_name,
                'phone' => $agent->account_phone_number,
                'network_name' => $agent->network->network_name ?? '',
                'float_balance' => $agent->float_balance ?? 0,
            ]
        ], 200);
    }
}