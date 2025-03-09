<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Ramsey\Uuid\Uuid;

class SupabaseService
{
    protected $supabaseUrl;
    protected $supabaseKey;
    protected $jwtSecret;

    public function __construct()
    {
        $this->supabaseUrl = config('supabase.url');
        $this->supabaseKey = config('supabase.key');
        $this->jwtSecret = config('supabase.jwt_secret');
    }

    public function syncUser($user)
    {
        $userUuid = $user->uuid ?? $this->generateUuid($user->id);
        
        // Using upsert to create or update the user
        $response = Http::withHeaders([
            'apikey' => $this->supabaseKey,
            'Authorization' => 'Bearer ' . $this->supabaseKey,
            'Content-Type' => 'application/json',
            'Prefer' => 'resolution=merge-duplicates'
        ])->post("{$this->supabaseUrl}/rest/v1/chat_users", [
            'id' => $userUuid,
            'laravel_id' => $user->id,
            'email' => $user->email,
            'name' => $user->name,
            'avatar_url' => $user->avatar_url ?? null,
        ]);

        return $response->successful();
    }

    public function generateUuid($userId)
    {
        return Uuid::uuid5(Uuid::NAMESPACE_DNS, 'user.' . $userId . '.app')->toString();
    }

    public function generateJWT($user)
    {
        $userId = $user->uuid ?? $this->generateUuid($user->id);
        
        $payload = [
            'aud' => 'authenticated',
            'exp' => time() + 3600,
            'sub' => $userId,
            'email' => $user->email,
            'role' => 'authenticated',
            'user_metadata' => [
                'name' => $user->name,
                'laravel_id' => $user->id
            ]
        ];
        
        // Use Laravel's encryption instead of JWT library
        return encrypt(json_encode($payload));
    }

    public function getConversations($userUuid)
    {
        $response = Http::withHeaders([
            'apikey' => $this->supabaseKey,
            'Authorization' => 'Bearer ' . $this->supabaseKey
        ])->get("{$this->supabaseUrl}/rest/v1/conversation_participants", [
            'select' => 'conversation_id, conversation:conversations(*), last_read_at',
            'user_id' => 'eq.' . $userUuid
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        return null;
    }

    public function getMessages($conversationId, $limit = 50)
    {
        $response = Http::withHeaders([
            'apikey' => $this->supabaseKey,
            'Authorization' => 'Bearer ' . $this->supabaseKey
        ])->get("{$this->supabaseUrl}/rest/v1/messages", [
            'select' => '*, user:chat_users(id, name, avatar_url)',
            'conversation_id' => 'eq.' . $conversationId,
            'order' => 'created_at.desc',
            'limit' => $limit
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        return null;
    }

    public function createConversation($createdBy, $name = null, $isGroup = false, $participantIds = [])
    {
        // First create the conversation
        $conversationResponse = Http::withHeaders([
            'apikey' => $this->supabaseKey,
            'Authorization' => 'Bearer ' . $this->supabaseKey,
            'Content-Type' => 'application/json',
            'Prefer' => 'return=representation'
        ])->post("{$this->supabaseUrl}/rest/v1/conversations", [
            'name' => $name,
            'is_group' => $isGroup,
            'created_by' => $createdBy
        ]);

        if (!$conversationResponse->successful()) {
            return null;
        }

        $conversation = $conversationResponse->json()[0] ?? null;
        if (!$conversation) {
            return null;
        }

        // Now add all participants including the creator
        $allParticipantIds = array_merge([$createdBy], $participantIds);
        $allParticipantIds = array_unique($allParticipantIds);

        $participants = [];
        foreach ($allParticipantIds as $participantId) {
            $participants[] = [
                'conversation_id' => $conversation['id'],
                'user_id' => $participantId,
                'last_read_at' => now()->toIso8601String()
            ];
        }

        $participantsResponse = Http::withHeaders([
            'apikey' => $this->supabaseKey,
            'Authorization' => 'Bearer ' . $this->supabaseKey,
            'Content-Type' => 'application/json',
        ])->post("{$this->supabaseUrl}/rest/v1/conversation_participants", $participants);

        if (!$participantsResponse->successful()) {
            return null;
        }

        return $conversation;
    }

    public function sendMessage($conversationId, $userId, $content)
    {
        $response = Http::withHeaders([
            'apikey' => $this->supabaseKey,
            'Authorization' => 'Bearer ' . $this->supabaseKey,
            'Content-Type' => 'application/json',
            'Prefer' => 'return=representation'
        ])->post("{$this->supabaseUrl}/rest/v1/messages", [
            'conversation_id' => $conversationId,
            'user_id' => $userId,
            'content' => $content
        ]);

        if ($response->successful()) {
            return $response->json()[0] ?? null;
        }

        return null;
    }

    public function getUsersForChat()
    {
        $response = Http::withHeaders([
            'apikey' => $this->supabaseKey,
            'Authorization' => 'Bearer ' . $this->supabaseKey
        ])->get("{$this->supabaseUrl}/rest/v1/chat_users", [
            'select' => 'id, name, email, avatar_url'
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        return [];
    }
}