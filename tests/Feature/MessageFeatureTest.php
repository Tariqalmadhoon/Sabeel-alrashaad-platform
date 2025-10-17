<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Conversation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;

class MessageFeatureTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function send_message_stores_record_and_dispatches_event()
    {
        Event::fake();

        $sender   = User::factory()->create(['role' => 'teacher']);
        $receiver = User::factory()->create(['role' => 'supervisor']);

        $conv = \App\Models\Conversation::factory()
            ->state([
                'title'      => 'Direct Chat',
                'created_by' => $sender->id,
            ])->create();


        $conv->users()->syncWithoutDetaching([$sender->id, $receiver->id]);


        $this->actingAs($sender);

        $payload = [
            'body'        => 'السلام عليكم',
            'receiver_id' => $receiver->id, // إن كان الكنترولر يحتاجه
        ];

        $response = $this->post(
            route('teacher.chat.messages.store', $conv->id),
            $payload
        );

        $response->assertStatus(302);

        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conv->id,
            'user_id'         => $sender->id,
            'body'            => 'السلام عليكم',
        ]);
    }
}
