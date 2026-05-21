<?php

namespace Tests\Feature;

use App\Models\Diary;
use App\Models\ToDo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_see_the_welcome_page(): void
    {
        $this->get('/')
            ->assertOk();
    }

    public function test_authenticated_users_cannot_access_the_welcome_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/')
            ->assertRedirect('/todos');
    }

    public function test_guests_are_redirected_from_todo_routes_to_login(): void
    {
        $this->get('/todos')->assertRedirect('/login');
        $this->get('/todos/create')->assertRedirect('/login');
        $this->post('/todos', ['content' => 'Jauns uzdevums'])->assertRedirect('/login');
        $this->get('/todos/1')->assertRedirect('/login');
        $this->get('/todos/1/edit')->assertRedirect('/login');
        $this->put('/todos/1', ['content' => 'Labots uzdevums', 'completed' => false])->assertRedirect('/login');
        $this->delete('/todos/1')->assertRedirect('/login');
    }

    public function test_guests_are_redirected_from_diary_routes_to_login(): void
    {
        $this->get('/diaries')->assertRedirect('/login');
        $this->get('/diaries/create')->assertRedirect('/login');
        $this->post('/diaries', [
            'title' => 'Ieraksts',
            'content' => 'Dienasgrāmatas saturs',
            'date' => '2026-05-21',
        ])->assertRedirect('/login');
        $this->get('/diaries/1')->assertRedirect('/login');
        $this->get('/diaries/1/edit')->assertRedirect('/login');
        $this->put('/diaries/1', [
            'title' => 'Labots ieraksts',
            'content' => 'Labots saturs',
            'date' => '2026-05-21',
        ])->assertRedirect('/login');
        $this->delete('/diaries/1')->assertRedirect('/login');
    }

    public function test_authenticated_users_can_access_todos_and_diaries(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/todos')->assertOk();
        $this->actingAs($user)->get('/diaries')->assertOk();
    }

    public function test_users_only_see_their_own_todos_in_the_index(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownTodo = ToDo::factory()->create(['user_id' => $user->id, 'content' => 'Mans uzdevums']);
        $otherTodo = ToDo::factory()->create(['user_id' => $otherUser->id, 'content' => 'Svesa uzdevums']);

        $this->actingAs($user)
            ->get('/todos')
            ->assertOk()
            ->assertSee($ownTodo->content)
            ->assertDontSee($otherTodo->content);
    }

    public function test_users_cannot_access_another_users_todo(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $todo = ToDo::factory()->create(['user_id' => $otherUser->id]);

        $this->actingAs($user)->get("/todos/{$todo->id}")->assertNotFound();
        $this->actingAs($user)->get("/todos/{$todo->id}/edit")->assertNotFound();
        $this->actingAs($user)->put("/todos/{$todo->id}", [
            'content' => 'Svešs labojums',
            'completed' => true,
        ])->assertNotFound();
        $this->actingAs($user)->delete("/todos/{$todo->id}")->assertNotFound();
    }

    public function test_created_todos_belong_to_the_authenticated_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/todos', ['content' => 'Mans jaunais uzdevums'])
            ->assertRedirect('/todos');

        $this->assertDatabaseHas('to_dos', [
            'user_id' => $user->id,
            'content' => 'Mans jaunais uzdevums',
        ]);
    }

    public function test_users_only_see_their_own_diaries_in_the_index(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $ownDiary = Diary::factory()->create(['user_id' => $user->id, 'title' => 'Mans ieraksts']);
        $otherDiary = Diary::factory()->create(['user_id' => $otherUser->id, 'title' => 'Svesa ieraksts']);

        $this->actingAs($user)
            ->get('/diaries')
            ->assertOk()
            ->assertSee($ownDiary->title)
            ->assertDontSee($otherDiary->title);
    }

    public function test_users_cannot_access_another_users_diary(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $diary = Diary::factory()->create(['user_id' => $otherUser->id]);

        $this->actingAs($user)->get("/diaries/{$diary->id}")->assertNotFound();
        $this->actingAs($user)->get("/diaries/{$diary->id}/edit")->assertNotFound();
        $this->actingAs($user)->put("/diaries/{$diary->id}", [
            'title' => 'Svešs labojums',
            'content' => 'Svešs saturs',
            'date' => '2026-05-21',
        ])->assertNotFound();
        $this->actingAs($user)->delete("/diaries/{$diary->id}")->assertNotFound();
    }

    public function test_created_diaries_belong_to_the_authenticated_user(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/diaries', [
                'title' => 'Mans jaunais ieraksts',
                'content' => 'Dienasgrāmatas saturs',
                'date' => '2026-05-21',
            ])
            ->assertRedirect('/diaries');

        $this->assertDatabaseHas('diaries', [
            'user_id' => $user->id,
            'title' => 'Mans jaunais ieraksts',
        ]);
    }
}
