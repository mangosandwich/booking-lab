<?php
namespace App\Repositories;

use App\Models\Patient;
use App\Models\PatientSubData;
use App\Services\JsonColumnService;
use Symfony\Component\Uid\Uuid;

class PatientRepository
{
    protected JsonColumnService $jsonService;
    
    public function __construct(
        private Patient $patient, 
        private PatientSubData $patientSubData,
        )
    {
        $this->patient = $patient;
        $this->patientSubData = $patientSubData;
        $this->jsonService = new JsonColumnService('patient_sub_data', 'patient_id', 'document');
    }

    public function getPatientDetail(int $patientId)
    {
        return $this->patient->where('id', $patientId)->with(['patientSubData'])->firstOrFail();    
    }

    public function getPatientDocument($patientId)
    {
        return $this->jsonService->getJson($patientId);
    }

    public function getPatientSubData(string $formId, int $parentId)
    {
        return $this->patientSubData->where('form_id', $formId)->where('patient_id', $parentId)->first();
    }

    public function deletePatientDocument($parentId, $formId, $id)
    {
        $subData = $this->getPatientSubData($formId, $parentId);

        $data = array_filter($subData->document, fn($item) => ($item['id'] ?? null) !== $id);

        $jsonString = json_encode($data, JSON_PRETTY_PRINT);

        $subData->update([
            'document' => json_decode($jsonString, true),
            'updated_at' => now()
        ]);

        return $data;
    }

    public function createPatientSubData($module, $formId, $patientId, array $data, bool $isMultiple)
        {
            $uuid = Uuid::v4()->toRfc4122();
            $subData = $this->getPatientSubData($formId, $patientId);

            $dataJson = [
                'id' => $uuid,
                ...$data,
            ];

            $documentPayload = $dataJson;

            if ($isMultiple) {
                if (empty($subData)) {
                    $documentPayload = [$dataJson];
                } else {
                    $existingDocument = $subData->document;
                    $existingDocument[] = $dataJson; 
                    $documentPayload = $existingDocument;
                }
            }

            if (empty($subData)) {
                return $this->patientSubData->create([
                    'form_id' => $formId,
                    'form_module' => $module,
                    'patient_id' => $patientId,
                    'document' => $documentPayload
                ]);
            } else {
                $subData->update([
                    'document' => $documentPayload,
                    'updated_at' => now()
                ]);

                return $subData;
            }
        }

    /**
     * Create or Update Patient
     *
     * @param array $data
     * @return Patient
     */
    public function createOrUpdate(?string $id, array $data): Patient
    {
        if (empty($id)) {
            $patient = $this->patient->create($data);
        } else {
            $patient = $this->patient->findOrFail($id);
            $patient->update($data);
        }

        return $patient;
    }
}
