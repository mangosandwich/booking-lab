<?php

namespace App\Services;

use App\Models\Configuration\DynamicForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DynamicFormService
{
    public function __construct(private DynamicForm $formModel)
    {
        $this->formModel = $formModel;
    }

    public function getFormDefenition(string $module)
    {
        $form = $this->formModel->where('module', $module)->firstOrFail();
        $formDefinition = $form->form_definition; 

        $formDefinition = collect($formDefinition);

        return $formDefinition;
    }

    public function generateFormInput(string $module): object
    {
        $form = $this->formModel->where('module', $module)->firstOrFail();
        $formDefinition = $form->form_definition;

        // Logika ini tetap ada untuk menangani jika Anda membuat form
        // baru yang menggunakan cascading dropdown dari database.
        foreach ($formDefinition as &$field) {
            if ($field['type'] === 'select' && isset($field['source'])) {
                if (!isset($field['depends_on'])) {
                    $modelName = "App\\Models\\" . $field['source']['model'];
                    if (class_exists($modelName)) {
                        $field['options'] = $modelName::all()->map(function ($item) use ($field) {
                            return [
                                'value' => $item->{$field['source']['value_column']},
                                'text' => $item->{$field['source']['text_column']}
                            ];
                        })->toArray();
                    }
                } else {
                    $field['options'] = [];
                }
            }
        }

      return (object)[
          'formDefinition' => $formDefinition,
          'data' => $form
      ];
    }

    public function buildValidationRules(array $fields, array &$rules, array &$messages)
    {
        foreach ($fields as $field) {
            if (isset($field['children']) && is_array($field['children'])) {
                $this->buildValidationRules($field['children'], $rules, $messages);
            }

            if (isset($field['items']) && is_array($field['items'])) {
                $this->buildValidationRules($field['items'], $rules, $messages);
            }

            if (isset($field['name']) && !empty($field['validation'])) {
                $rules[$field['name']] = $field['validation'];

                if (isset($field['label'])) {
                    $messages["{$field['name']}.required"] = "Field {$field['label']} wajib diisi.";
                    $messages["{$field['name']}.required_if"] = "Field {$field['label']} wajib diisi.";
                }
            }
        }
    }

    /**
     * Rekursif untuk handle upload file
     */
    public function handleFileUploads(array $fields, Request $request, array &$validatedData)
    {
        foreach ($fields as $field) {
            if (isset($field['children']) && is_array($field['children'])) {
                $this->handleFileUploads($field['children'], $request, $validatedData);
            }

            if (isset($field['items']) && is_array($field['items'])) {
                $this->handleFileUploads($field['items'], $request, $validatedData);
            }

            if (isset($field['name']) && $field['type'] === 'file' && $request->hasFile($field['name'])) {
                $path = $request->file($field['name'])->store('uploads', 'public');
                $validatedData[$field['name']] = $path;
            }
        }
    }

    public function getValidator(string $formId, Request $request, $formDefinition)
    {
        $selectedForm = $formDefinition->firstWhere('id', $formId);

        if (!$selectedForm) {
            abort(404, 'Form not found');
        }

        $selectedForm = [$selectedForm];
        $rules = [];
        $messages = [];

        $this->buildValidationRules($selectedForm, $rules, $messages);

        $validator = Validator::make($request->all(), $rules, $messages);

        return (object)[
            'selectedForm' => $selectedForm,
            'validator' => $validator
        ];
    }

    /**
     * Endpoint AJAX untuk cascading dropdown.
     */
    public function getOptions(Request $request)
    {
        $request->validate([
            'model' => 'required|string',
            'depends_on_value' => 'required',
            'foreign_key' => 'required|string',
            'value_column' => 'required|string',
            'text_column' => 'required|string',
        ]);

        $modelName = "App\\Models\\" . $request->model;
        if (!class_exists($modelName)) {
            return response()->json(['error' => 'Model not found'], 404);
        }

        $data = $modelName::where($request->foreign_key, $request->depends_on_value)
            ->get([$request->value_column, $request->text_column]);

        return response()->json($data->map(function ($item) use ($request) {
            return [
                'value' => $item->{$request->value_column},
                'text' => $item->{$request->text_column}
            ];
        }));
    }
}
