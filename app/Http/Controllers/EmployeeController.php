<?php

namespace App\Http\Controllers;

use App\Exports\EmployeeExport;
use App\Imports\EmployeeImport;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\View;
use Maatwebsite\Excel\Facades\Excel;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {

if($request->has('search')){
    $data = Employee::where('nama','LIKE','%' .$request->search.'%')->paginate(5);
}else{
    $data = Employee::paginate(5);
}


        return view('datapegawai', compact('data'));
    }

    public function tambahpegawai()
    {

        return view('tambahdata');
    }

    public function insertdata(Request $request)
    {
        //dd($request->all());
        $data = Employee::create($request->all());
        if($request->hasfile("foto")){
            $request->file("foto")->move("fotopegawai/", $request->file("foto")->getClientOriginalName());
            $data->foto = $request->file("foto")->getClientOriginalName();
            $data->save();
        }
        return redirect()->route('pegawai')->with('success','data berhasil di tambahkan');

    }

    public function tampilkandata($id){

        $data=Employee::find($id);
        //dd($data);

        return view('tampildata',compact('data'));
    }

    public function updatedata(Request $request, $id){

        $data=Employee::find($id);
        $data->update($request->all());
        return redirect()->route('pegawai')->with('success','data berhasil di update');

    }

    public function delete($id){

    $data=Employee::find($id);
    $data->delete();
    return redirect()->route('pegawai')->with('success','data berhasil di delete');

    }

    public function exportpdf(){
    $data = Employee::all();

    $pdf = App::make('dompdf.wrapper');
    $pdf->loadView('datapegawai-pdf', compact('data'));
    return $pdf->download();

    }

    public function exportexcel(){
        return Excel::download(new EmployeeExport, 'datapegawai.xlsx');
    }

    public function importexcel(Request $request){
        $data=$request->file('file');

        $namafile=$data->getClientOriginalName();
        $data->move('EmployeeData',$namafile);

        Excel::import(new EmployeeImport, \public_path('/EmployeeData/'.$namafile));
        return redirect()->back();

    }


    //USER
    public function dashboarduser(){
        return view('dashboarduser');
    }

    public function insertdatauser(Request $request){
        $data = Employee::create($request->all());
        if($request->hasfile("foto")){
            $request->file("foto")->move("fotopegawai/", $request->file("foto")->getClientOriginalName());
            $data->foto = $request->file("foto")->getClientOriginalName();
            $data->save();
        }
        return redirect()->route('dashboarduser')->with('success','Data anda berhasil di tambahkan di buku tamu');

    }

    public function tambahdatauser(){
        return view('tambahdatauser');
    }

}


