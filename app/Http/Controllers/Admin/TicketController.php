<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Panel administrativo: ve TODAS las solicitudes.
 * Protegido por los middleware auth + admin (ver routes/web.php).
 */
class TicketController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $tickets = SupportTicket::with('user')
            ->when(
                array_key_exists($status, SupportTicket::STATUSES),
                fn ($query) => $query->where('status', $status)
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Cantidad de solicitudes por estado: ['pendiente' => 3, 'resuelto' => 1, ...]
        $counts = SupportTicket::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.tickets.index', compact('tickets', 'counts', 'status'));
    }

    public function show(SupportTicket $ticket)
    {
        $ticket->load('user');

        return view('admin.tickets.show', compact('ticket'));
    }

    public function updateStatus(Request $request, SupportTicket $ticket)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(SupportTicket::STATUSES))],
        ], [], ['status' => 'estado']);

        $ticket->status = $data['status'];
        $ticket->save();

        return back()->with('success', "Estado de la solicitud #{$ticket->id} actualizado a \"{$ticket->statusLabel()}\".");
    }
}
