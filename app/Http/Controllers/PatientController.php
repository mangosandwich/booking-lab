<?php

namespace App\Http\Controllers;

use App\DataTables\PatientDataTable;
use App\Repositories\PatientRepository;
use App\Services\DynamicFormService;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function __construct(private PatientRepository $repository, private DynamicFormService $formService)
    {
        $this->repository = $repository;
        $this->formService = $formService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(PatientDataTable $dataTable)
    {
        return $dataTable->render('pages.patient.index', [
           'title' => 'Patient'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function createPatient(Request $request)
    {
        $module = $request->segment(1);
        $form = $this->formService->generateFormInput($module);

        return view('pages.patient.forms', [
            'title' => $form->data->title,
            'form' => $form->data,
            'formDefinition' => $form->formDefinition,
            'data' => null
        ]);
    }

    public function storePatient(Request $request, $formId)
    {
        $module = $request->segment(1);
        $formDefinition = $this->formService->getFormDefenition($module);

        $getValidator = $this->formService->getValidator($formId, $request, $formDefinition);

        if ($getValidator->validator->fails()) {
            return response()->json([
                'message' => 'The given data was invalid.',
                'errors'  => $getValidator->validator->errors(),
            ], 422);
        }

        $validatedData = $getValidator->validator->validated();

        $this->formService->handleFileUploads($getValidator->selectedForm, $request, $validatedData);

        try {
            $response = $this->repository->createOrUpdate($request->id, $validatedData);
            $this->repository->createPatientSubData($module, $formId, $response->id, $validatedData, false);
            return response()->json([
                    'success' => true,
                    "message" => "Data berhasil disimpan",
                    'data' => $response
            ], 200);
        } catch (QueryException $e) {
            if ($e->getCode() === '23505') {
                return response()->json([
                    'success' => false,
                    'errors' => ['no_rm' => 'Nomor Rekam Medis sudah digunakan, silakan gunakan yang lain.']
                ], 422);
            }
            return responseError($e);
        }
    }

    public function storePatientSubData(Request $request, $formId)
    {
        $parentId = $request->header('x-parent-id');
        $module = $request->segment(1);
        $formDefinition = $this->formService->getFormDefenition($module);

        $selectedForm = $formDefinition->firstWhere('id', $formId);

        $getValidator = $this->formService->getValidator($formId, $request, $formDefinition);

        if ($getValidator->validator->fails()) {
            return response()->json([
                'message' => 'The given data was invalid.',
                'errors'  => $getValidator->validator->errors(),
            ], 422);
        }

        $validatedData = $getValidator->validator->validated();

        $this->formService->handleFileUploads($getValidator->selectedForm, $request, $validatedData);

        try {
            $response = $this->repository->createPatientSubData($module, $formId, $parentId, $validatedData, $selectedForm['is_multiple']);
            return response()->json([
                    'success' => true,
                    "message" => "Data berhasil disimpan",
                    'data' => $response
            ], 200);
        } catch (Exception $e) {
            return responseError($e);
        }
    }

    public function documents($id, Request $request)
    {
        $parentId = $request->query('parentId');
        $subData = $this->repository->getPatientSubData($id, $parentId);

        return view('components.basic-table', [
            'documents' => $subData->document ?? []
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function deletePatientSubData(string $formId, string $id, Request $request)
    {
        $parentId = $request->header('x-parent-id');

        return response()->json([
                'success' => true,
                "message" => "Data berhasil dihapus",
                'data' => $this->repository->deletePatientDocument($parentId, $formId, $id)
        ], 200);
    }

    public function show(string $id, Request $request)
    {
        $module = $request->segment(1);
        $form = $this->formService->generateFormInput($module);
        $patient = $this->repository->getPatientDetail($id);

        return view('pages.patient.forms', [
            'title' => $form->data->title,
            'form' => $form->data,
            'formDefinition' => $form->formDefinition,
            'data' => $patient
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function create()
    {
    }
}
