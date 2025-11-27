<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Creador;
use App\Models\Link;
use App\Models\Apoyo;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear usuario de prueba
        $user = User::create([
            'name' => 'Usuario Demo',
            'email' => 'demo@esponsor.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Crear perfil de creador
        $creador = Creador::create([
            'user_id' => $user->id,
            'name' => 'Creador Demo',
            'slug' => 'demo',
            'bio' => 'Soy un creador de contenido apasionado por la tecnología y el desarrollo web. ¡Gracias por tu apoyo!',
            'avatar' => 'https://ui-avatars.com/api/?name=Creador+Demo&size=200&background=4F46E5&color=fff',
        ]);

        // Crear links de ejemplo
        $links = [
            ['title' => '🎥 Mi Canal de YouTube', 'url' => 'https://youtube.com', 'order' => 1],
            ['title' => '💻 GitHub', 'url' => 'https://github.com', 'order' => 2],
            ['title' => '🐦 Twitter', 'url' => 'https://twitter.com', 'order' => 3],
            ['title' => '📸 Instagram', 'url' => 'https://instagram.com', 'order' => 4],
            ['title' => '🌐 Mi Sitio Web', 'url' => 'https://ejemplo.com', 'order' => 5],
        ];

        foreach ($links as $link) {
            Link::create([
                'creador_id' => $creador->id,
                'title' => $link['title'],
                'url' => $link['url'],
                'order' => $link['order'],
            ]);
        }

        // Crear apoyos de ejemplo
        $apoyos = [
            [
                'supporter_name' => 'Ana García',
                'message' => '¡Excelente contenido! Gracias por compartir tu conocimiento.',
                'amount' => 10,
            ],
            [
                'supporter_name' => 'Carlos Rodríguez',
                'message' => 'Me encanta tu trabajo. Sigue así!',
                'amount' => 25,
            ],
            [
                'supporter_name' => 'María López',
                'message' => 'Tus tutoriales me han ayudado mucho en mi carrera.',
                'amount' => 50,
            ],
            [
                'supporter_name' => 'Juan Pérez',
                'message' => 'Eres una inspiración. ¡Gracias por todo!',
                'amount' => 15,
            ],
            [
                'supporter_name' => 'Laura Martínez',
                'message' => 'El mejor contenido de desarrollo web que he encontrado.',
                'amount' => 30,
            ],
        ];

        foreach ($apoyos as $apoyo) {
            Apoyo::create([
                'creador_id' => $creador->id,
                'supporter_name' => $apoyo['supporter_name'],
                'message' => $apoyo['message'],
                'amount' => $apoyo['amount'],
                'created_at' => now()->subDays(rand(1, 30)),
            ]);
        }

        $this->command->info('✅ Datos de demostración creados exitosamente!');
        $this->command->info('');
        $this->command->info('📧 Email: demo@esponsor.com');
        $this->command->info('🔑 Password: password');
        $this->command->info('🌐 Página pública: ' . url('/@demo'));
    }
}
