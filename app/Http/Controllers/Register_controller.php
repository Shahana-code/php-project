<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Register;

use function PHPUnit\Framework\returnArgument;

class Register_controller extends Controller
{
    function registerform()
    {
        return view('register');
    }

    function add(Request $re)
    {

        $_fields = array(
            'student_name' => $re->name,
            'email' => $re->em

        );
        Register::create($_fields);
        return redirect('listing')->with('success', '');

    }

    function list()
    {
        $table_arr = Register::get();
        $data['table_arr'] = $table_arr;

        return view('listing', $data);

    }
    function edit($id)
    {
        $r = Register::where('register_id', $id)->first();
        $data['rrr'] = $r;
        return view('editing', $data);

    }
    function update(Request $request)
    {

        $fields = array(
            'student_name' => $request->name,
            'email' => $request->em

        );
        Register::where('register_id', $request->id)
            ->update($fields);
        return redirect('listing')->with('success', '');

    }
    function deleteww($id)
    {

        Register::where('register_id', $id)->delete();
        return redirect('listing')->with('success', '');

    }
}
