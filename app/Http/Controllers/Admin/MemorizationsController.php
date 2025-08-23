<?php

namespace App\Http\Controllers\Admin;

use App\Exports\MemorizationsExport;
use App\Http\Controllers\Controller;
use App\Models\Memorization;
use App\Models\User;
use niklasravnsborg\LaravelPdf\Facades\Pdf as PDF;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class MemorizationsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $memorizations = Memorization::with(['student', 'teacher'])->get();
        return view('admin.memorizations.index', compact('memorizations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students = User::where('role', 'student')->get();
        $teachers = User::where('role', 'teacher')->get();
        return view('admin.memorizations.create', compact('students', 'teachers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'student_id' => 'required|exists:users,id',
            'teacher_id' => 'required|exists:users,id',
            'surah' => 'required|string|max:255',
            'from_verse' => 'required|integer',
            'to_verse' => 'required|integer',
            'status' => 'required',
            'evaluation' => 'nullable|string',
            'notes' => 'nullable|string',
            'date' => 'required|date',
        ]);

        Memorization::create([
            'student_id' => $request->student_id,
            'teacher_id' => $request->teacher_id,
            'surah' => $request->surah,
            'from_verse' => $request->from_verse,
            'to_verse' => $request->to_verse,
            'status' => $request->status,
            'evaluation' => $request->evaluation,
            'notes' => $request->notes,
            'date' => $request->date,

        ]);


        return redirect()->route('admin.memorizations.index')->with('success', 'تم إضافة التسميع بنجاح.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $memorization = Memorization::findOrFail($id);
        return view('admin.memorizations.edit', compact('memorization'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([

            'surah' => 'required|string|max:255',
            'from_verse' => 'required|integer',
            'to_verse' => 'required|integer',
            'status' => 'required',
            'evaluation' => 'nullable|string',
            'notes' => 'nullable|string',
            'date' => 'required|date',
        ]);
        $memorization = Memorization::where('id', $id)->update(

      [

            'surah' => $request->surah,
            'from_verse' => $request->from_verse,
            'to_verse' => $request->to_verse,
            'status' => $request->status,
            'evaluation' => $request->evaluation,
            'notes' => $request->notes,
            'date' => $request->date,

        ]
    );


        return redirect()->route('admin.memorizations.index')->with('success', 'تم تحديث التسميع بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Memorization::where('id', $id)->delete();
        return redirect()->route('admin.memorizations.index')->with('danger', 'تم حذف التسميع بنجاح.');

    }
    public function exportExcel()
{
    return Excel::download(new MemorizationsExport, 'memorizations.xlsx');
}
public function exportPdf()
{
    $memorizations = Memorization::with(['student', 'teacher'])->get();

    $pdf = PDF::loadView('pdf.memorizations', compact('memorizations'));


    return $pdf->download('memorizations.pdf');

}


}
