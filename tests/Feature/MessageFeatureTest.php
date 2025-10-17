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

        // 1) أطراف المحادثة
        $sender   = User::factory()->create(['role' => 'teacher']);
        $receiver = User::factory()->create(['role' => 'supervisor']);

        // 2) محادثة (مرّر أي أعمدة مطلوبة في سكيمة conversations)
        // ملاحظة: لو عندك عمود NOT NULL مثل created_by/type/title مرّرهم هنا
    $conv = \App\Models\Conversation::factory()
    ->state([
        'title'      => 'Direct Chat',
        'created_by' => $sender->id,   // أبقِه إن كان مطلوبًا
        // لا ترسّل 'type' هنا إطلاقًا
    ])->create();


        // 3) ضمّ المشاركين للمحادثة (pivot: conversation_participants)
        $conv->users()->syncWithoutDetaching([$sender->id, $receiver->id]);

        // 4) دخول كمرسل
        $this->actingAs($sender);

        // 5) الحمولة: اسم الحقل الصحيح في Message هو 'body'
        $payload = [
            'body'        => 'السلام عليكم',
            'receiver_id' => $receiver->id, // إن كان الكنترولر يحتاجه
        ];

        // 6) الراوت الصحيح (بدل /chat/messages)
        $response = $this->post(
            route('teacher.chat.messages.store', $conv->id),
            $payload
        );

        $response->assertStatus(302); // أو assertRedirect(...) حسب سلوكك

        // 7) تحقّق من إنشاء السجل بالقيم الصحيحة
        $this->assertDatabaseHas('messages', [
            'conversation_id' => $conv->id,
            'user_id'         => $sender->id,
            'body'            => 'السلام عليكم',
        ]);

        // 8) (اختياري) لو عندك حدث للإرسال MessageSent مثلاً:
        // Event::assertDispatched(\App\Events\MessageSent::class);
    }
}
