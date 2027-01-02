<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ExamTypeRequest;
use App\Models\ExamType;
use App\Models\Specialty;
use Illuminate\Support\Facades\DB;

class ExamTypeController extends Controller
{
    public function index()
    {
        return view('admin.exam-types.index', ['items' => ExamType::orderBy('name')->paginate(15)]);
    }

    public function create()
    {
        return $this->form(new ExamType);
    }

    public function store(ExamTypeRequest $request)
    {
        ExamType::create($request->validated());

        return to_route('admin.exam-types.index')->with('success', 'Examen ajouté.');
    }

    public function edit(ExamType $exam_type)
    {
        return $this->form($exam_type);
    }

    public function update(ExamTypeRequest $request, ExamType $exam_type)
    {
        $exam_type->update($request->validated());

        return to_route('admin.exam-types.index')->with('success', 'Examen modifié.');
    }

    public function destroy(ExamType $exam_type)
    {
        if (DB::table('appointments')->where('exam_type_id', $exam_type->id)->exists()) {
            return back()->withErrors(['name' => 'Examen lié à un rendez-vous : désactivez-le plutôt.']);
        }

        $exam_type->delete();

        return to_route('admin.exam-types.index')->with('success', 'Examen supprimé.');
    }

    private function form(ExamType $exam_type)
    {
        return view('admin.exam-types.form', [
            'exam_type' => $exam_type,
            'specialties' => Specialty::orderBy('name')->get(),
        ]);
    }
}
