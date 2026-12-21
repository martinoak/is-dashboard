<?php

namespace Tests\Feature;

use App\Livewire\Shared\Chat;
use App\Models\Message;
use App\Models\Surrogate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ChatTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_client_can_message_the_agency(): void
    {
        $client = Surrogate::factory()->withPortalAccount()->create()->user;

        Livewire::actingAs($client)
            ->test(Chat::class, ['clientId' => $client->id])
            ->set('body', 'Hello team!')
            ->call('send')
            ->assertHasNoErrors()
            ->assertSee('Hello team!');

        $message = Message::sole();
        $this->assertTrue($message->isFromClient());
        $this->assertSame(1, Message::query()->unreadFor(User::factory()->create())->count());
    }

    public function test_a_client_cannot_open_another_clients_thread(): void
    {
        $client = Surrogate::factory()->withPortalAccount()->create()->user;
        $otherClient = Surrogate::factory()->withPortalAccount()->create()->user;

        Livewire::actingAs($client)
            ->test(Chat::class, ['clientId' => $otherClient->id])
            ->assertForbidden();
    }

    public function test_opening_a_thread_marks_incoming_messages_as_read(): void
    {
        $admin = User::factory()->create();
        $client = Surrogate::factory()->withPortalAccount()->create()->user;
        $fromClient = Message::factory()->create(['client_id' => $client->id, 'sender_id' => $client->id]);
        $fromAgency = Message::factory()->create(['client_id' => $client->id, 'sender_id' => $admin->id]);

        Livewire::actingAs($admin)->test(Chat::class, ['clientId' => $client->id]);

        $this->assertNotNull($fromClient->fresh()->read_at);
        $this->assertNull($fromAgency->fresh()->read_at);
    }
}
