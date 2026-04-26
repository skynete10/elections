<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profiles;
use App\Models\Election;
use App\Models\Leader;

class GroupController extends Controller
{
    public function ShowGroupManagerForm(Request $request){
        $full_name = session('full_name', '');
        if($full_name!=''){
        $Profiles=Profiles::all();
        $Elections=Election::all();
        $Leaders = Leader::join('profiles', 'leaders.profile_code', '=', 'profiles.profile_code')
    ->groupBy('profiles.profile_code','profiles.full_name')
    ->select('profiles.profile_code', 'profiles.full_name')
    ->get();
        return view('groupmanager',['full_name'=>$full_name,
        'Profiles'=>$Profiles,
        'Elections'=>$Elections,
        'Leaders'=>$Leaders]);
        }else{
            return view('welcome');
        }
    }

    public function ShowGroupsListForm(Request $request){
        $full_name = session('full_name', '');
        if($full_name!=''){
       
        return view('groupslist',['full_name'=>$full_name]);
        }else{
            return view('welcome');
        }
    }
}
