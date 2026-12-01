<?php

namespace Database\Factories;

use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SupportTicketFactory extends Factory
{
    protected $model = SupportTicket::class;

    /** Solicitudes de ejemplo: título, descripción y categoría coherentes entre sí. */
    private const EJEMPLOS = [
        ['No enciende la PC del laboratorio', 'La computadora N° 12 del laboratorio 3 no enciende. Se presiona el botón de encendido y no prende ninguna luz ni hace ruido. Ya revisé que el cable esté conectado al tomacorriente.', 'hardware'],
        ['Proyector del aula sin señal', 'El proyector del aula 204 muestra el mensaje "Sin señal" al conectar la laptop por HDMI. Probé con dos laptops distintas y pasa lo mismo. Lo necesito para la clase del jueves.', 'hardware'],
        ['No puedo acceder al Wi-Fi', 'Mi laptop detecta la red Wi-Fi de la institución, pero al ingresar la contraseña aparece "No se puede conectar a esta red". Mis compañeros sí pueden conectarse.', 'red'],
        ['Internet muy lento en el pabellón B', 'Desde el lunes la conexión a internet en el pabellón B está muy lenta. Las páginas tardan más de un minuto en cargar y las videollamadas se cortan constantemente.', 'red'],
        ['Error al instalar Office', 'Al intentar instalar Microsoft Office en la PC de la oficina de coordinación aparece el error 30015-4 y la instalación se detiene al 40%.', 'software'],
        ['Olvidé mi contraseña del aula virtual', 'No recuerdo mi contraseña del aula virtual y la opción "Recuperar contraseña" no me envía ningún correo. Necesito entrar para subir un trabajo.', 'software'],
        ['El antivirus bloquea un programa', 'El antivirus elimina el instalador de NetBeans cada vez que lo descargo. Es un programa necesario para el curso de Programación.', 'software'],
        ['Impresora atascada', 'La impresora de la sala de docentes tiene papel atascado y muestra una luz naranja parpadeando. No se puede imprimir desde ninguna computadora.', 'otros'],
        ['Teclado con teclas que no responden', 'En la PC N° 5 del laboratorio 1, las teclas A, S y D no responden. El resto del teclado funciona normalmente.', 'hardware'],
        ['Solicitud de instalación de software', 'Solicito que se instale Visual Studio Code y XAMPP en las computadoras del laboratorio 2 para el curso de Desarrollo Web.', 'otros'],
    ];

    public function definition(): array
    {
        [$titulo, $descripcion, $categoria] = fake()->randomElement(self::EJEMPLOS);

        return [
            'user_id'     => User::factory(),
            'title'       => $titulo,
            'description' => $descripcion,
            'category'    => $categoria,
            'priority'    => fake()->randomElement(array_keys(SupportTicket::PRIORITIES)),
            'status'      => fake()->randomElement(array_keys(SupportTicket::STATUSES)),
        ];
    }
}
