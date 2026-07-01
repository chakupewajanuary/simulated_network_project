<?php

namespace App\Http\Controllers;
use App\Models\AgentProfile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

use Illuminate\Http\Request;

class AgentProfileController extends Controller
{
    //

    public function showAgentLogin(){
        return view('agent.login_agent');
    }

    public function loginAgent(Request $request){

    $request->validate([
        'agent_code'=>'required',
        'password'=>'required'
    ]);

    $agent = AgentProfile::where('agent_code',$request->agent_code)->first();
   

     if ($agent && Hash::check($request->password, $agent->password)) {
        
        // HII NDIO MUHIMU
        Session::put('agent_id', $agent->id);

        return redirect('agent/dashboard_agent');
        }else{
            return redirect('agent/login_agent');
        }

    }
    public function showAgentDashboard(){
        //  kama hajalogin
        if (!Session::has('agent_id')) {
            return redirect('agent/login_agent');
        }

        // pata agent-logged In
        $agent = AgentProfile::find(Session::get('agent_id'));

        return view('agent.dashboard_agent', compact('agent'));

    }


}
