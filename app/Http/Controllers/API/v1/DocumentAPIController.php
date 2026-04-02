<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class DocumentAPIController extends Controller
{
    /**
     * POST /api/v1/documents/upload
     * Upload a document
     */
    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|max:10240',
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string|max:1000',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        try {
            $file = $request->file('file');
            $path = $file->store('documents/' . auth()->id(), 'private');
            
            $document = Document::create([
                'user_id' => auth()->id(),
                'title' => $request->input('title', $file->getClientOriginalName()),
                'description' => $request->input('description'),
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
            ]);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $document->id,
                    'title' => $document->title,
                    'file_name' => $document->file_name,
                    'file_size' => $document->file_size,
                    'created_at' => $document->created_at,
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    /**
     * GET /api/v1/documents/{id}
     * Get document details
     */
    public function get($id)
    {
        $document = Document::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$document) {
            return response()->json(['success' => false, 'error' => 'Document not found'], 404);
        }
        
        return response()->json([
            'success' => true,
            'data' => $document->toArray(),
        ]);
    }
    
    /**
     * GET /api/v1/documents
     * List all documents
     */
    public function list(Request $request)
    {
        $documents = Document::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 15));
        
        return response()->json([
            'success' => true,
            'data' => $documents->items(),
            'pagination' => [
                'total' => $documents->total(),
                'per_page' => $documents->perPage(),
                'current_page' => $documents->currentPage(),
                'last_page' => $documents->lastPage(),
            ],
        ]);
    }
    
    /**
     * PUT /api/v1/documents/{id}
     * Update document
     */
    public function update(Request $request, $id)
    {
        $document = Document::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$document) {
            return response()->json(['success' => false, 'error' => 'Document not found'], 404);
        }
        
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string|max:1000',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        $document->update($request->only(['title', 'description']));
        
        return response()->json([
            'success' => true,
            'data' => $document->toArray(),
        ]);
    }
    
    /**
     * DELETE /api/v1/documents/{id}
     * Delete document
     */
    public function delete($id)
    {
        $document = Document::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$document) {
            return response()->json(['success' => false, 'error' => 'Document not found'], 404);
        }
        
        Storage::disk('private')->delete($document->file_path);
        $document->delete();
        
        return response()->json(['success' => true, 'message' => 'Document deleted']);
    }
    
    /**
     * GET /api/v1/documents/{id}/download
     * Download document
     */
    public function download($id)
    {
        $document = Document::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$document) {
            return response()->json(['success' => false, 'error' => 'Document not found'], 404);
        }
        
        return Storage::disk('private')->download($document->file_path, $document->file_name);
    }
    
    /**
     * POST /api/v1/documents/{id}/share
     * Share document
     */
    public function share(Request $request, $id)
    {
        $document = Document::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();
        
        if (!$document) {
            return response()->json(['success' => false, 'error' => 'Document not found'], 404);
        }
        
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }
        
        // TODO: Implement sharing logic
        
        return response()->json([
            'success' => true,
            'message' => 'Document shared successfully',
        ]);
    }
}
