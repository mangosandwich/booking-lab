<?php
namespace App\Repositories;

use App\Http\Requests\CreateFormContentRequest;
use App\Models\Configuration\DynamicForm;
use Symfony\Component\Uid\Uuid;


class DynamicFormRepository
{
    
    public function __construct(
        private DynamicForm $dynamicForm, 
        )
    {
        $this->dynamicForm = $dynamicForm;
    }

    public function createOrUpdate(?string $id, array $data)
    {
        $formDefinition = [];
        $jsonString = json_encode($formDefinition, JSON_PRETTY_PRINT);

        if (empty($id)) {
            $formData = $this->dynamicForm->create([
              ...$data,
              'form_definition' => json_decode($jsonString)
            ]);
        } else {
            $formData = $this->dynamicForm->findOrFail($id);
            $formData->update($data);
        }

        return $formData;
    }

    public function firstOrFail(string $id): DynamicForm
    {
      return $this->dynamicForm->where('id', $id)->firstOrFail();
    }

    public function findFormItemById(string $formId, string $configId): array
    {
        $form = $this->firstOrFail($formId);

        $formDefinition = array_filter($form->form_definition, fn($item) => ($item['id'] ?? null) === $configId);

        $formDefinition = reset($formDefinition);

        return $formDefinition;
    }

    public function createFormConfigItem(string $formId, string $configId, $validateData)
    {
        $form = $this->firstOrFail($formId);

        $formDefinitions = $form->form_definition ?? [];

        foreach ($formDefinitions as &$definition) {
            if ($definition['id'] === $configId) {
                $definition['children'] = $validateData['children'];
                break;
            }
        }

        $form->form_definition = $formDefinitions;

        return $form->save();
    }

    public function updateFormConfigByFormId(CreateFormContentRequest $request)
    {
        $validated = $request->validated();

        $form = $this->firstOrFail($request->form_id);

        foreach (['visible', 'is_required', 'readonly', 'is_multiple'] as $boolField) {
            if (isset($validated[$boolField])) {
                $validated[$boolField] = filter_var($validated[$boolField], FILTER_VALIDATE_BOOLEAN);
            }
        }

        $formDefinition = $form->form_definition ?? [];

        if (!is_array($formDefinition)) {
            $formDefinition = json_decode($formDefinition, true) ?? [];
        }

        $formDefinition = array_map(function ($item) use ($request, $validated) {
            if (isset($item['id']) && $item['id'] === $request->id) {
                return array_merge($item, $validated);
            }
            return $item;
        }, $formDefinition);

        $form->update([
            'form_definition' => $formDefinition,
            'updated_at' => now()
        ]);

        return $formDefinition;
    }

    public function createFormConfigByFormId(CreateFormContentRequest $request) 
    {
        $form = $this->firstOrFail($request->form_id);

        $formDefinition = $form->form_definition ?? [];

        if (!is_array($formDefinition)) {
            $formDefinition = json_decode($formDefinition, true) ?? [];
        }

        $validated = $request->validated();

        $validated['id'] = Uuid::v4()->toRfc4122();
        $validated['children'] = [];

        foreach (['visible', 'is_multiple'] as $boolField) {
            if (isset($validated[$boolField])) {
                $validated[$boolField] = filter_var($validated[$boolField], FILTER_VALIDATE_BOOLEAN);
            }
        }

        $formDefinition[] = $validated;
        
        $form->form_definition = $formDefinition;
        $form->save();

        return $formDefinition;
    }

    public function deleteConfigFormByFormId(string $formId, string $id)
    {
        $form = $this->firstOrFail($formId);

        $formDefinition = array_filter($form->form_definition, fn($item) => ($item['id'] ?? null) !== $id);

        $jsonString = json_encode($formDefinition, JSON_PRETTY_PRINT);

        $form->update([
            'form_definition' => json_decode($jsonString, true),
            'updated_at' => now()
        ]);

        return $formDefinition;
    }
}
