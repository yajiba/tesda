<?php

namespace App\Http\Controllers\API;

use App\Services\ExternalStudentService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ExternalStudentController extends BaseController
{
    public function __construct(private ExternalStudentService $studentService)
    {
    }

    /**
     * Create a student (roles_id = 4) from an external system.
     */
    public function store(Request $request)
    {
        try {
            $user = $this->studentService->create($request->all());

            return $this->sendResponse(
                $this->studentService->formatStudent($user),
                'Student created successfully.'
            );
        } catch (ValidationException $e) {
            return $this->sendError('Validation Error', $e->errors(), 422);
        } catch (\Exception $e) {
            return $this->sendError('Failed to create student', ['error' => $e->getMessage()], 422);
        }
    }

    /**
     * Update a student by ULI from an external system.
     */
    public function update(Request $request, string $uli)
    {
        try {
            $user = $this->studentService->updateByUli($uli, array_merge($request->all(), ['uli' => $uli]));

            return $this->sendResponse(
                $this->studentService->formatStudent($user),
                'Student updated successfully.'
            );
        } catch (ValidationException $e) {
            return $this->sendError('Validation Error', $e->errors(), 422);
        } catch (\Exception $e) {
            return $this->sendError('Failed to update student', ['error' => $e->getMessage()], 422);
        }
    }

    /**
     * Get a student by ULI.
     */
    public function show(string $uli)
    {
        $user = $this->studentService->findByUli($uli);

        if (!$user) {
            return $this->sendError('Student not found', [], 404);
        }

        return $this->sendResponse(
            $this->studentService->formatStudent($user),
            'Student retrieved successfully.'
        );
    }
}
