<?php

namespace App\Http\Controllers\Referencies;

use App\Http\Controllers\Controller;
use App\Http\Requests\Referencies\LaboratoryRequest;
use App\Models\Referencies\Laboratory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaboratoryController extends Controller
{
   public function index()
   {
      $user = Auth::user();

      if ($user->role === 'superadmin') {
         $labs = Laboratory::latest()->get();
      } else {
         $labs = Laboratory::where('created_by', $user->name)
            ->latest()
            ->get();
      }
      return view('pages.referencies.laboratory.index', compact('labs'));
   }

   public function store(LaboratoryRequest $request)
   {
      $data = $request->validated();
      $data['created_by'] = Auth::user()->name ?? null;

      $lab = Laboratory::create($data);
      return response()->json([
         'status' => 'success',
         'message' => 'Laboratory created!',
         'data' => $lab
      ]);
   }

   public function update(LaboratoryRequest $request, Laboratory $laboratory)
   {
      $data = $request->validated();
      $data['updated_by'] = Auth::user()->name ?? null;

      $laboratory->update($data);

      return response()->json([
         'status' => 'success',
         'message' => 'Laboratory updated!',
         'data' => $laboratory 
      ]);
   }

   public function destroy(Laboratory $laboratory)
   {
      $laboratory->deleted_by = Auth::user()->name ?? null;
      $laboratory->save();

      $laboratory->delete();
      return responseSuccessDelete();
   }
}
