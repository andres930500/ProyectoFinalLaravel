<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spaces', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type');
            $table->unsignedInteger('capacity');
            $table->text('description');
            $table->json('usage_rules')->nullable();
            $table->string('availability')->nullable();
            $table->string('location')->nullable();
            $table->decimal('price_per_hour', 10, 2)->default(0);
            $table->boolean('has_lighting')->default(true);
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });

        DB::table('spaces')->insert([
            [
                'name' => 'Cancha Sintetica Norte',
                'slug' => 'cancha-sintetica-norte',
                'type' => 'futbol 5 sintetica',
                'capacity' => 10,
                'description' => 'Cancha de futbol 5 con grama sintetica, arcos reglamentarios y zona de calentamiento.',
                'usage_rules' => json_encode([
                    'Usar guayos adecuados para grama sintetica.',
                    'Presentarse 10 minutos antes del horario reservado.',
                    'No consumir bebidas alcoholicas dentro de la cancha.',
                ]),
                'availability' => 'Lunes a domingo, 6:00 a 23:00',
                'location' => 'Zona norte del complejo deportivo',
                'price_per_hour' => 90000,
                'has_lighting' => true,
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Cancha Cubierta Sur',
                'slug' => 'cancha-cubierta-sur',
                'type' => 'futbol 5 cubierta',
                'capacity' => 10,
                'description' => 'Cancha cubierta para partidos de futbol 5 en cualquier clima, con graderia lateral.',
                'usage_rules' => json_encode([
                    'No colgarse de los arcos.',
                    'Respetar el tiempo reservado para no afectar otros turnos.',
                    'Cancelar con anticipacion si el equipo no asistira.',
                ]),
                'availability' => 'Lunes a sabado, 7:00 a 22:00',
                'location' => 'Bloque deportivo sur',
                'price_per_hour' => 110000,
                'has_lighting' => true,
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Cancha Entrenamiento Este',
                'slug' => 'cancha-entrenamiento-este',
                'type' => 'futbol 5 entrenamiento',
                'capacity' => 10,
                'description' => 'Cancha auxiliar para entrenamientos, escuelas deportivas y partidos recreativos.',
                'usage_rules' => json_encode([
                    'Reservas sujetas a mantenimiento programado.',
                    'Reportar danos en mallas, arcos o iluminacion.',
                    'Mantener limpia la zona de suplentes.',
                ]),
                'availability' => 'Temporalmente no disponible por mantenimiento',
                'location' => 'Costado este',
                'price_per_hour' => 70000,
                'has_lighting' => false,
                'is_available' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('spaces');
    }
};
