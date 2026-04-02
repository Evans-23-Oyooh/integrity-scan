<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Models\Form;
use App\Models\FormResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FormAPIController extends Controller
{
    /**
     * POST /api/v1/forms/create
     * Create a new form
     */
    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'sometimes|string|max:1000',
            'fields' => 'required|array|min:1',
            'fields.*.name' => 'required|string',
            'fields.*.type' => 'required|in:text,email,number,textarea,select,checkbox,radio,date',
            'fields.*.required' => 'sometimes|boolean',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        try {
            $form = Form::create([
                'user_id' => auth()->id(),
                'title' => $request->input('title'),
                'description' => $request->input('description'),
                'fields' => json_encode($request->input('fields')),
                'is_active' => true,
            ]);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $form->id,
                    'title' => $form->title,
                    'slug' => $form->slug,
                    'created_at' => $form->created_at,
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * GET /api/v1/forms/{id}
     * Get form details
     */
    public function get($id)
    {
        $form = Form::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$form) {
            return response()->json(['success' => false, 'error' => 'Form not found'], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $form->id,
                'title' => $form->title,
                'description' => $form->description,
                'slug' => $form->slug,
                'fields' => json_decode($form->fields, true),
                'is_active' => $form->is_active,
                'responses_count' => $form->responses()->count(),
                'created_at' => $form->created_at,
            ],
        ]);
    }
    
    /**
     * GET /api/v1/forms
     * List all forms
     */
    public function list(Request $request)
    {
        $forms = Form::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 15));
        
        return response()->json([
            'success' => true,
            'data' => $forms->items(),
            'pagination' => [
                'total' => $forms->total(),
                'per_page' => $forms->perPage(),
                'current_page' => $forms->currentPage(),
                'last_page' => $forms->lastPage(),
            ],
        ]);
    }
    
    /**
     * PUT /api/v1/forms/{id}
     * Update form
     */
    public function update(Request $request, $id)
    {
        $form = Form::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$form) {
            return response()->json(['success' => false, 'error' => 'Form not found'], 404);
        }
        
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string|max:1000',
            'fields' => 'sometimes|array',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        $form->update([
            'title' => $request->input('title', $form->title),
            'description' => $request->input('description', $form->description),
            'fields' => $request->has('fields') ? json_encode($request->input('fields')) : $form->fields,
        ]);
        
        return response()->json([
            'success' => true,
            'data' => $form->toArray(),
        ]);
    }
    
    /**
     * DELETE /api/v1/forms/{id}
     * Delete form
     */
    public function delete($id)
    {
        $form = Form::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$form) {
            return response()->json(['success' => false, 'error' => 'Form not found'], 404);
        }
        
        $form->delete();
        
        return response()->json(['success' => true, 'message' => 'Form deleted']);
    }
    
    /**
     * POST /api/v1/forms/{id}/submit
     * Submit form response
     */
    public function submit(Request $request, $id)
    {
        $form = Form::where('id', $id)->first();
        
        if (!$form) {
            return response()->json(['success' => false, 'error' => 'Form not found'], 404);
        }
        
        try {
            $response = FormResponse::create([
                'form_id' => $form->id,
                'user_id' => auth()->id(),
                'response_data' => json_encode($request->all()),
            ]);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $response->id,
                    'message' => 'Form submitted successfully',
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * POST /api/v1/public/forms/{slug}/submit
     * Public form submission (no auth required)
     */
    public function publicSubmit(Request $request, $slug)
    {
        $form = Form::where('slug', $slug)->first();
        
        if (!$form || !$form->is_active) {
            return response()->json(['success' => false, 'error' => 'Form not found'], 404);
        }
        
        try {
            $response = FormResponse::create([
                'form_id' => $form->id,
                'response_data' => json_encode($request->all()),
            ]);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $response->id,
                    'message' => 'Form submitted successfully',
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * GET /api/v1/forms/{id}/responses
     * Get form responses
     */
    public function getResponses($id, Request $request)
    {
        $form = Form::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$form) {
            return response()->json(['success' => false, 'error' => 'Form not found'], 404);
        }
        
        $responses = $form->responses()
            ->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 15));
        
        return response()->json([
            'success' => true,
            'data' => $responses->items(),
            'pagination' => [
                'total' => $responses->total(),
                'per_page' => $responses->perPage(),
                'current_page' => $responses->currentPage(),
                'last_page' => $responses->lastPage(),
            ],
        ]);
    }
    
    /**
     * GET /api/v1/forms/{id}/analytics
     * Get form analytics
     */
    public function getAnalytics($id)
    {
        $form = Form::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$form) {
            return response()->json(['success' => false, 'error' => 'Form not found'], 404);
        }
        
        $responses = $form->responses()->get();
        
        return response()->json([
            'success' => true,
            'data' => [
                'total_responses' => $responses->count(),
                'created_at' => $form->created_at,
                'updated_at' => $form->updated_at,
            ],
        ]);
    }
    
    /**
     * POST /api/v1/forms/{id}/toggle
     * Toggle form status
     */
    public function toggleStatus($id)
    {
        $form = Form::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$form) {
            return response()->json(['success' => false, 'error' => 'Form not found'], 404);
        }
        
        $form->update(['is_active' => !$form->is_active]);
        
        return response()->json([
            'success' => true,
            'data' => [
                'is_active' => $form->is_active,
            ],
        ]);
    }
}
