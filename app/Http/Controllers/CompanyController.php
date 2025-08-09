<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CompanyRequest;
use App\Models\Company;

class CompanyController extends Controller
{
     public function addOrEdit(Request $request)
    {
        $data = Company::find($request->id);
        return view('company.add',compact('data'));
    }

    public function createOrupdate(CompanyRequest $request)
    {
        $data = Company::updateOrCreate(['id' => $request->id],$request->requestData());
        return redirect()->route('dashboard');
    }

      public function delete(Request $request)
    {
        $data = Company::find($request->id)->delete();
        return redirect()->route('dashboard');
    }

      public function switch($id)
    {
        $data = Company::find($id);
        $data->update(['status' => $data->status ? 0 : 1]);
        return redirect()->route('dashboard');
    }
}
