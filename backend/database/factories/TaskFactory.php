<?php

namespace Database\Factories;

use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titulos = [
            'Terminar reporte mensual',
            'Llamar al cliente',
            'Comprar suministros',
            'Reunión de equipo',
            'Actualizar sistema operativo',
            'Revisar correos pendientes',
            'Planificar proyecto nuevo',
            'Entrevista de trabajo',
            'Enviar facturas',
            'Mantenimiento del servidor'
        ];

        $descripciones = [
            'Es necesario terminar esto antes del viernes para presentarlo a gerencia.',
            'Llamar para discutir los avances del nuevo proyecto y recibir feedback.',
            'Se necesita comprar papelería, cartuchos de tinta y café para la oficina.',
            'Reunión semanal para coordinar tareas y objetivos del equipo de desarrollo.',
            'Realizar actualización de seguridad en todos los equipos del área.',
            'Responder a todos los clientes que enviaron correos el fin de semana.',
            'Definir los requerimientos y el alcance de la nueva aplicación web.',
            'Entrevistar a los candidatos para el puesto de desarrollador junior.',
            'Enviar todas las facturas correspondientes a los servicios de este mes.',
            'Realizar copias de seguridad y verificar el estado de los discos.'
        ];

        return [
            'user_id' => \App\Models\User::factory(),
            'title' => fake()->randomElement($titulos),
            'description' => fake()->randomElement($descripciones),
            'status' => fake()->randomElement(['pending', 'in_progress', 'done']),
            'priority' => fake()->randomElement(['low', 'medium', 'high']),
            'due_date' => fake()->optional()->dateTimeBetween('+1 days', '+1 month'),
        ];
    }
}
