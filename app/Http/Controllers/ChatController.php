<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SupabaseService;
use App\Models\User;

class ChatController extends Controller
{
    protected $supabaseService;
    
    public function __construct(SupabaseService $supabaseService)
    {
        $this->supabaseService = $supabaseService;
    }

    /**
     * Get current authenticated user
     */
    public function getCurrentUser(Request $request)
    {
        $user = $request->user();
        $uuid = $this->supabaseService->generateUuid($user->id);
        
        return response()->json([
            'id' => $user->id,
            'uuid' => $uuid,
            'name' => $user->name,
            'email' => $user->email
        ]);
    }
    
    /**
     * Generate and return a token for Supabase authentication
     */
    public function getSupabaseToken(Request $request)
    {
        $user = $request->user();
        $token = $this->supabaseService->generateJWT($user);
        
        return response()->json([
            'token' => $token
        ]);
    }
    
    /**
     * Get users for chat
     */
    public function getUsers(Request $request)
    {
        // Get users except current user
        $users = User::where('id', '!=', auth()->id())
            ->select('id', 'name', 'email')
            ->get()
            ->map(function ($user) {
                $uuid = $this->supabaseService->generateUuid($user->id);
                return [
                    'id' => $uuid,
                    'name' => $user->name,
                    'email' => $user->email,
                    'avatar_url' => null
                ];
            });
        
        return response()->json($users);
    }
}