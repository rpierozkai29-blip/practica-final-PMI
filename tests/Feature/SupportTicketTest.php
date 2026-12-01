<?php

namespace Tests\Feature;

use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupportTicketTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->role = 'admin';
        $admin->save();

        return $admin;
    }

    public function test_invitado_es_redirigido_al_login(): void
    {
        $this->get('/tickets')->assertRedirect('/login');
        $this->get('/admin/tickets')->assertRedirect('/login');
    }

    public function test_registro_crea_usuario_con_rol_user_aunque_envie_role_admin(): void
    {
        $this->post('/register', [
            'name' => 'Hacker',
            'email' => 'hacker@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect('/tickets');

        $this->assertSame('user', User::where('email', 'hacker@test.com')->first()->role);
    }

    public function test_login_con_credenciales_incorrectas_falla(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'incorrecta'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_usuario_crea_solicitud_con_estado_pendiente(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/tickets', [
            'title' => 'No enciende la PC',
            'description' => 'La PC del laboratorio 3 no enciende desde ayer.',
            'category' => 'hardware',
            'priority' => 'alta',
        ])->assertRedirect();

        $this->assertDatabaseHas('support_tickets', [
            'user_id' => $user->id,
            'title' => 'No enciende la PC',
            'status' => 'pendiente',
        ]);
    }

    public function test_validacion_rechaza_datos_invalidos(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/tickets', [
            'title' => '',
            'description' => 'corta',
            'category' => 'cocina',
            'priority' => 'urgentisima',
        ])->assertSessionHasErrors(['title', 'description', 'category', 'priority']);
    }

    public function test_usuario_solo_ve_sus_solicitudes_en_el_listado(): void
    {
        $user = User::factory()->create();
        $mio = SupportTicket::factory()->for($user)->create(['title' => 'Ticket propio']);
        $ajeno = SupportTicket::factory()->create(['title' => 'Ticket ajeno']);

        $this->actingAs($user)->get('/tickets')
            ->assertOk()
            ->assertSee('Ticket propio')
            ->assertDontSee('Ticket ajeno');
    }

    public function test_usuario_no_puede_ver_editar_ni_eliminar_solicitud_ajena_manipulando_url(): void
    {
        $user = User::factory()->create();
        $ajeno = SupportTicket::factory()->create();

        $this->actingAs($user)->get("/tickets/{$ajeno->id}")->assertForbidden();
        $this->actingAs($user)->get("/tickets/{$ajeno->id}/edit")->assertForbidden();
        $this->actingAs($user)->put("/tickets/{$ajeno->id}", [
            'title' => 'Hackeado', 'description' => 'Cambiado por otro usuario',
            'category' => 'red', 'priority' => 'baja',
        ])->assertForbidden();
        $this->actingAs($user)->delete("/tickets/{$ajeno->id}")->assertForbidden();

        $this->assertDatabaseHas('support_tickets', ['id' => $ajeno->id]);
    }

    public function test_usuario_edita_y_elimina_su_solicitud(): void
    {
        $user = User::factory()->create();
        $ticket = SupportTicket::factory()->for($user)->create();

        $this->actingAs($user)->put("/tickets/{$ticket->id}", [
            'title' => 'Título editado', 'description' => 'Descripción editada correctamente',
            'category' => 'software', 'priority' => 'media',
        ])->assertRedirect();
        $this->assertSame('Título editado', $ticket->fresh()->title);

        $this->actingAs($user)->delete("/tickets/{$ticket->id}")->assertRedirect('/tickets');
        $this->assertDatabaseMissing('support_tickets', ['id' => $ticket->id]);
    }

    public function test_usuario_normal_no_entra_al_panel_admin(): void
    {
        $user = User::factory()->create();
        $ticket = SupportTicket::factory()->create();

        $this->actingAs($user)->get('/admin/tickets')->assertForbidden();
        $this->actingAs($user)->patch("/admin/tickets/{$ticket->id}/status", ['status' => 'resuelto'])->assertForbidden();
    }

    public function test_admin_ve_todas_filtra_y_cambia_estado(): void
    {
        $admin = $this->admin();
        SupportTicket::factory()->create(['status' => 'pendiente', 'title' => 'Ticket pendiente']);
        $ticket = SupportTicket::factory()->create(['status' => 'resuelto', 'title' => 'Ticket resuelto']);

        $this->actingAs($admin)->get('/admin/tickets')
            ->assertOk()->assertSee('Ticket pendiente')->assertSee('Ticket resuelto');

        $this->actingAs($admin)->get('/admin/tickets?status=pendiente')
            ->assertOk()->assertSee('Ticket pendiente')->assertDontSee('Ticket resuelto');

        $this->actingAs($admin)->get("/admin/tickets/{$ticket->id}")
            ->assertOk()->assertSee($ticket->user->email);

        $this->actingAs($admin)->patch("/admin/tickets/{$ticket->id}/status", ['status' => 'en_proceso'])
            ->assertRedirect();
        $this->assertSame('en_proceso', $ticket->fresh()->status);

        $this->actingAs($admin)->patch("/admin/tickets/{$ticket->id}/status", ['status' => 'inventado'])
            ->assertSessionHasErrors('status');
    }
}
