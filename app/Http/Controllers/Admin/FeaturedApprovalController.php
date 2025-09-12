<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeaturedNomination;
use Illuminate\Http\Request;

class FeaturedApprovalController extends Controller
{
     public function index(Request $request)
    {
        $status = $request->get('status','pending');

        $items = FeaturedNomination::with(['student:id,name','group:id,name','center:id,name'])
            ->orderByDesc('year')->orderByDesc('month')
            ->get();

        return view('admin.featured_nominations.index', compact('items','status'));
    }
   

    public function publish($id)
    {
        $nom = FeaturedNomination::findOrFail($id);
        $nom->update([
            'status' => 'published',
            'published_at' => now(),
        ]);
        return back()->with('success','تم النشر بنجاح.');
    }


    public function destroy($id)
    {
        $nom = FeaturedNomination::findOrFail($id);

        $nom->delete();
        return back()->with('success','تم الحذف.');
    }
}
