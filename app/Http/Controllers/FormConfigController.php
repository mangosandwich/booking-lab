<?php

namespace App\Http\Controllers;

use App\DataTables\DynamicFormDataTable;
use App\Http\Requests\CreateFormContentRequest;
use App\Http\Requests\CreateFormItemRequest;
use App\Http\Requests\DynamicFormRequest;
use App\Models\Configuration\DynamicForm;
use App\Repositories\DynamicFormRepository;
use App\Services\DynamicFormService;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class FormConfigController extends Controller
{
        public function __construct(private DynamicFormRepository $repository, private DynamicFormService $formService)
    {
        $this->repository = $repository;
        $this->formService = $formService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(DynamicFormDataTable $dataTable)
    {
        return $dataTable->render('pages.form-config.index', [
           'title' => 'Form Config'
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function createFormConfigItem(string $formId, string $configId)
    {
        $formDefinition = $this->repository->findFormItemById($formId, $configId);

        return view('pages.form-config.form-item', [
            'action' => route('form-config.storeFormConfigItem', ['formId' => $formId, 'configId' => $configId]),
            'data' => new DynamicForm,
            'formDefinition' => $formDefinition['children'],
            'title' => "Form Configuration Item",
            'configId' => $configId,
            'formId' => $formId ?? ''
        ]);
    }

    public function storeFormConfigItem(string $formId, string $configId, CreateFormItemRequest $request)
    {
        $validateData = $request->validated();

        try {
            $response = $this->repository->createFormConfigItem($formId, $configId, $validateData);
            return response()->json([
                    'success' => true,
                    "message" => "Data berhasil disimpan",
                    'redirect' => route('form-config.show', $formId),
                    'data' => $response
            ], 200);
        } catch (Exception $e) {
            return responseError($e);
        }
    }

    public function editFormConfig(string $formId, string $configId)
    {
        $formDefinition = $this->repository->findFormItemById($formId, $configId);

        return view('pages.form-config.create-item', [
            'action' => route('form-config.updateFormConfig'),
            'data' => $formDefinition,
            'title' => "Edit Configuration Item",
            'formId' => $formId,
        ]);
    }

    public function updateFormConfig(CreateFormContentRequest $request) 
    {
        $formDefinition = $this->repository->updateFormConfigByFormId($request);
        
        return response()->json([
            'success' => true,
            'message' => 'Form config berhasil diupdate',
            'data' => $formDefinition
        ]);
    }

    public function createFormConfig(string $formId)
    {
        return view('pages.form-config.create-item', [
            'action' => route('form-config.storeConfig'),
            'data' => new DynamicForm,
            'title' => "Form Configuration Item",
            'formId' => $formId,
        ]);
    }
    public function storeFormConfig(CreateFormContentRequest $request)
    {
        $formDefinition = $this->repository->createFormConfigByFormId($request);

        return response()->json([
            'success' => true,
            "message" => "Data berhasil disimpan",
            'data' => $formDefinition
        ], 200);
    }

    public function create()
    {
        return view('pages.form-config.form-layout', [
            'action' => route('form-config.store'),
            'data' => new DynamicForm,
            'title' => "Form Configuration"
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DynamicFormRequest $request)
    {
        $validated = $request->validated();

        try {
            $response = $this->repository->createOrUpdate($request->id, $validated);
            
            return response()->json([
                'success' => true,
                'message' => 'Data berhasil disimpan',
                'redirect' => route('form-config.show', $response->id),
                'data'    => $response
            ], 200);
        } catch (QueryException $e) {
            return responseError($e);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = $this->repository->firstOrFail($id);
        
        return view('pages.form-config.form-layout', [
            'action' => null,
            'data' => $data,
            'title' => "Detail Configuration Item"
        ]);
    }

    public function showFormDefinition(string $id)
    {
        $data = $this->repository->firstOrFail($id);

        $formDefinition = $data->form_definition ?? [];

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dihapus',
            'data'    => $formDefinition
        ], 200);
    }

    public function previewForm(string $module)
    {
        $form = $this->formService->generateFormInput($module);

        return view('pages.form-config.preview', [
            'title' => $form->data->title,
            'form' => $form->data,
            'formDefinition' => $form->formDefinition
        ]);
    }

    public function deleteConfigForm(string $formId, string $id)
    {
        $formDefinition = $this->repository->deleteConfigFormByFormId($formId, $id);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dihapus',
            'data'    => $formDefinition
        ], 200);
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
        $form = $this->repository->firstOrFail($id);

        $form->delete();
        return responseSuccessDelete();
    }
}
