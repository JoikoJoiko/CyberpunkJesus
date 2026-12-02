<?php

namespace Tests\Feature;

use App\Models\Player;
use App\Models\Question;
use App\Models\Questionnaire;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlayerArchiveTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_server_applies_to_new_players_and_can_be_overridden(): void
    {
        $this->get(route('servers.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create());
        $existing = Player::create(['nickname' => 'Старая анкета']);

        foreach (['Альфа', 'Бета'] as $name) {
            $this->post(route('servers.store'), ['name' => $name])->assertRedirect(route('servers.index'));
        }

        $this->put(route('servers.default'), ['server' => 'Альфа'])->assertRedirect(route('servers.index'));
        $this->get(route('players.create'))->assertOk()->assertViewHas('selectedServer', 'Альфа');
        $this->get(route('players.edit', $existing))->assertOk()->assertViewHas('selectedServer', fn ($server) => $server === null);
        $revision = ['questionnaire_revision' => Questionnaire::revision()];

        foreach (['По умолчанию' => [], 'Другой сервер' => ['server' => 'Бета'], 'Без сервера' => ['server' => '']] as $nickname => $fields) {
            $this->post(route('players.store'), ['nickname' => $nickname, ...$revision, ...$fields])->assertRedirect(route('players.index'));
        }

        $this->assertDatabaseHas('players', ['nickname' => 'По умолчанию', 'server' => 'Альфа']);
        $this->assertDatabaseHas('players', ['nickname' => 'Другой сервер', 'server' => 'Бета']);
        $this->assertDatabaseHas('players', ['nickname' => 'Без сервера', 'server' => null]);
        $this->assertNull($existing->fresh()->server);

        $this->put(route('players.update', $existing), [
            ...$revision,
            'nickname' => $existing->nickname,
            'player_revision' => $existing->fresh()->revision,
            'server' => 'Бета',
        ])->assertRedirect(route('players.index'));
        $this->assertSame('Бета', $existing->fresh()->server);
        $this->get(route('players.show', $existing))->assertOk()->assertSeeInOrder(['Сервер', 'Бета']);

        $this->put(route('servers.default'), ['server' => ''])->assertRedirect(route('servers.index'));
        $this->get(route('players.create'))->assertOk()->assertViewHas('selectedServer', fn ($server) => $server === null);
    }

    public function test_age_sorting_distribution_and_question_report_use_saved_answers(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 2));
        $this->actingAs(User::factory()->create());
        $birth = Question::create(['label' => 'Дата рождения', 'type' => 'date', 'code' => Question::BIRTH_DATE_CODE]);
        $question = Question::create(['label' => 'Согласен?', 'type' => 'boolean', 'code' => 'agreed']);
        $older = Player::create(['nickname' => 'Старший игрок']);
        $older->answers()->create(['question_id' => $birth->id, 'value' => '2000-12-02']);
        $older->answers()->create(['question_id' => $question->id, 'value' => '0']);

        foreach (range(1, 15) as $index) {
            $younger = Player::create(['nickname' => 'Младший игрок '.$index]);
            $younger->answers()->create(['question_id' => $birth->id, 'value' => '2000-12-03']);
        }

        $withoutAge = Player::create(['nickname' => 'Игрок без возраста']);
        $withoutAge->answers()->create(['question_id' => $birth->id, 'value' => '2027-01-01']);

        $this->get(route('players.index', ['sort' => 'age_asc', 'page' => 2]))->assertOk()
            ->assertSeeInOrder([$older->nickname, $withoutAge->nickname]);
        $this->get(route('players.index', ['sort' => 'age_desc']))->assertOk()
            ->assertSeeInOrder([$older->nickname, $younger->nickname])->assertDontSee($withoutAge->nickname);
        $this->get(route('dashboard'))->assertOk()->assertSee('Возраст игроков')
            ->assertViewHas('ageCounts', fn ($counts) => $counts->all() === [25 => 15, 26 => 1]);
        $this->get(route('reports.answers', $question))->assertOk()
            ->assertSee('Все ответы')->assertSee(route('players.show', $older))
            ->assertSeeInOrder([$older->nickname, 'Нет'])->assertDontSee($younger->nickname);
    }
}
