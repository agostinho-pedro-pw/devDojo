<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    // Lista as salas por ordem alfabética da designação
    public function index()
    {
        $rooms = Room::orderBy('designation', 'asc')->get();

        return view('admin.rooms.all-rooms.index', compact('rooms'));
    }

    // Mostra o formulário para criar uma sala
    public function create()
    {
        return view('admin.rooms.add-room.index');
    }

    // Guarda uma nova sala
    public function store(Request $request)
    {
        Room::create($request->only([
            'designation',
            'capacity',
        ]));

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Sala criada com sucesso.');
    }

    public function show(Room $room)
    {
        return view('admin.rooms.rooms.index', compact('room'));
    }

    // Mostra o formulário para editar uma sala
    public function edit(Room $room)
    {
        return view('admin.rooms.edit-room.index', compact('room'));
    }

    // Atualiza uma sala
    public function update(Request $request, Room $room)
    {
        $dados = $request->validate([
            'designation' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1'],
        ]);

        $room->update($dados);

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Sala atualizada com sucesso.');
    }

    // Elimina uma sala
    public function destroy(Room $room)
    {
        $room->delete();

        return redirect()
            ->route('rooms.index')
            ->with('success', 'Sala eliminada com sucesso.');
    }
}
