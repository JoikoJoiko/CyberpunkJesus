<?php

namespace App\Http\Controllers;

use App\Models\PlayerServer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PlayerServerController extends Controller
{
    public function index(): View
    {
        return view('players.servers', [
            'servers' => PlayerServer::orderBy('name')->pluck('name'),
            'defaultServer' => PlayerServer::defaultName(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ]);

        PlayerServer::firstOrCreate($data);

        return to_route('servers.index')->with('status', 'Сервер доступен в списке.');
    }

    public function setDefault(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'server' => ['present', 'nullable', 'string', 'exists:player_servers,name'],
        ]);

        DB::table('questionnaire')->where('id', 1)->update(['default_server' => $data['server']]);

        return to_route('servers.index')->with('status', 'Сервер по умолчанию обновлён.');
    }
}
