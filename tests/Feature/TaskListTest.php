<?php

namespace Tests\Feature;

use App\Livewire\Shared\TaskList;
use App\Models\Surrogate;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TaskListTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_tasks_can_be_added_to_a_profile(): void
    {
        $surrogate = Surrogate::factory()->create();

        Livewire::test(TaskList::class, ['taskableType' => 'surrogate', 'taskableId' => $surrogate->id])
            ->set('title', 'Request medical records')
            ->set('priority', 'high')
            ->call('add')
            ->assertHasNoErrors()
            ->assertSee('Request medical records');

        $this->assertTrue($surrogate->tasks()->sole()->taskable->is($surrogate));
    }

    public function test_tasks_can_be_completed_and_reopened(): void
    {
        $task = Task::factory()->create();
        $component = Livewire::test(TaskList::class);

        $component->call('toggle', $task->id);
        $this->assertTrue($task->fresh()->isCompleted());

        $component->call('toggle', $task->id);
        $this->assertFalse($task->fresh()->isCompleted());
    }

    public function test_a_scoped_list_cannot_touch_other_tasks(): void
    {
        $surrogate = Surrogate::factory()->create();
        $unrelatedTask = Task::factory()->create();

        Livewire::test(TaskList::class, ['taskableType' => 'surrogate', 'taskableId' => $surrogate->id])
            ->call('delete', $unrelatedTask->id)
            ->assertNotFound();

        $this->assertModelExists($unrelatedTask);
    }

    public function test_due_labels_are_human_friendly(): void
    {
        $this->assertSame('Today', Task::factory()->make(['due_on' => today()])->dueLabel());
        $this->assertSame('Tomorrow', Task::factory()->make(['due_on' => today()->addDay()])->dueLabel());
        $this->assertSame('In 3 days', Task::factory()->make(['due_on' => today()->addDays(3)])->dueLabel());
        $this->assertSame('2 days overdue', Task::factory()->make(['due_on' => today()->subDays(2)])->dueLabel());
    }
}
