<?php

namespace App\Http\Controllers;

use App\Http\Requests\TicketRequest;
use App\Models\SupportTicket;
use Illuminate\Support\Facades\Gate;

/**
 * CRUD de solicitudes del usuario autenticado.
 * Solo trabaja con SUS propias solicitudes.
 */
class TicketController extends Controller
{
    public function index()
    {
        $tickets = auth()->user()
            ->supportTickets()
            ->latest()
            ->paginate(10);

        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create', ['ticket' => new SupportTicket()]);
    }

    public function store(TicketRequest $request)
    {
        // Se crea a través de la relación: user_id se asigna solo.
        $ticket = auth()->user()->supportTickets()->make($request->validated());
        $ticket->status = 'pendiente';
        $ticket->save();

        return redirect()->route('tickets.show', $ticket)->with('success', 'Solicitud registrada correctamente.');
    }

    public function show(SupportTicket $ticket)
    {
        Gate::authorize('view', $ticket);

        return view('tickets.show', compact('ticket'));
    }

    public function edit(SupportTicket $ticket)
    {
        Gate::authorize('update', $ticket);

        return view('tickets.edit', compact('ticket'));
    }

    public function update(TicketRequest $request, SupportTicket $ticket)
    {
        Gate::authorize('update', $ticket);

        $ticket->update($request->validated());

        return redirect()->route('tickets.show', $ticket)->with('success', 'Solicitud actualizada correctamente.');
    }

    public function destroy(SupportTicket $ticket)
    {
        Gate::authorize('delete', $ticket);

        $ticket->delete();

        return redirect()->route('tickets.index')->with('success', 'Solicitud eliminada.');
    }
}
