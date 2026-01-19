<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Opleiding;
use App\Models\Periode;
use App\Models\Keuzedeel;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Opleidingen aanmaken
        $softwareOpleiding = Opleiding::create([
            'naam' => 'Software Development',
            'code' => 'SD',
            'is_actief' => true,
        ]);

        $infrastructuurOpleiding = Opleiding::create([
            'naam' => 'Infrastructuur',
            'code' => 'INF',
            'is_actief' => true,
        ]);

        // 2. Periodes aanmaken
        $periode1 = Periode::create([
            'naam' => 'Periode 3 - 2024/2025',
            'start_datum' => '2025-01-06',
            'eind_datum' => '2025-03-14',
            'inschrijving_open' => true,
            'inschrijving_start' => '2025-01-01',
            'inschrijving_eind' => '2025-01-20',
        ]);

        $periode2 = Periode::create([
            'naam' => 'Periode 4 - 2024/2025',
            'start_datum' => '2025-03-24',
            'eind_datum' => '2025-06-27',
            'inschrijving_open' => false,
            'inschrijving_start' => '2025-03-01',
            'inschrijving_eind' => '2025-03-15',
        ]);

        // 3. Test gebruikers aanmaken
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@school.nl',
            'password' => Hash::make('password'),
            'microsoft_id' => 'admin123',
            'opleiding_id' => $softwareOpleiding->id,
            'role' => 'admin',
        ]);

        $student1 = User::create([
            'name' => 'Jan Jansen',
            'email' => 'jan.jansen@student.school.nl',
            'password' => Hash::make('password'),
            'microsoft_id' => 'student123',
            'opleiding_id' => $softwareOpleiding->id,
            'role' => 'student',
        ]);

        $student2 = User::create([
            'name' => 'Lisa de Vries',
            'email' => 'lisa.devries@student.school.nl',
            'password' => Hash::make('password'),
            'microsoft_id' => 'student456',
            'opleiding_id' => $softwareOpleiding->id,
            'role' => 'student',
        ]);

        $slber = User::create([
            'name' => 'SLB Begeleider',
            'email' => 'slb@school.nl',
            'password' => Hash::make('password'),
            'microsoft_id' => 'slber123',
            'opleiding_id' => $softwareOpleiding->id,
            'role' => 'slber',
        ]);

        // 4. Keuzedelen aanmaken
        $keuzedelen = [
            [
                'titel' => 'Verdieping Software Development',
                'beschrijving' => 'In dit keuzedeel ga je dieper in op geavanceerde programmeerconcepten zoals design patterns, clean code en software architectuur. Je werkt aan een praktijkproject waarbij je jouw vaardigheden naar een hoger niveau tilt.',
                'periode_id' => $periode1->id,
                'docent' => 'M. van der Berg',
                'locatie' => 'Lokaal A1.23',
                'min_studenten' => 15,
                'max_studenten' => 30,
                'is_actief' => true,
                'is_herhaalbaar' => true,
                'opleidingen' => [$softwareOpleiding->id],
            ],
            [
                'titel' => 'Web Development Advanced',
                'beschrijving' => 'Leer moderne webframeworks zoals React, Vue of Angular. Je bouwt een complete single-page application met een RESTful API backend. Ook komen onderwerpen zoals authentication, state management en deployment aan bod.',
                'periode_id' => $periode1->id,
                'docent' => 'S. Peeters',
                'locatie' => 'Lokaal B2.15',
                'min_studenten' => 15,
                'max_studenten' => 30,
                'is_actief' => true,
                'is_herhaalbaar' => false,
                'opleidingen' => [$softwareOpleiding->id],
            ],
            [
                'titel' => 'Mobile App Development',
                'beschrijving' => 'Ontwikkel native en cross-platform mobiele applicaties. Je werkt met Swift/Kotlin of frameworks zoals Flutter en React Native. Het keuzedeel omvat UI/UX design, API integratie en app deployment naar de stores.',
                'periode_id' => $periode1->id,
                'docent' => 'L. Bakker',
                'locatie' => 'Lokaal C3.08',
                'min_studenten' => 15,
                'max_studenten' => 25,
                'is_actief' => true,
                'is_herhaalbaar' => false,
                'opleidingen' => [$softwareOpleiding->id],
            ],
            [
                'titel' => 'Cybersecurity Basics',
                'beschrijving' => 'Ontdek de wereld van cybersecurity. Je leert over ethical hacking, penetration testing, encryptie en beveiligingsprotocollen. Praktische hands-on labs met tools zoals Wireshark, Metasploit en Burp Suite.',
                'periode_id' => $periode1->id,
                'docent' => 'R. de Jong',
                'locatie' => 'Lokaal D1.05',
                'min_studenten' => 15,
                'max_studenten' => 30,
                'is_actief' => true,
                'is_herhaalbaar' => false,
                'opleidingen' => [$softwareOpleiding->id, $infrastructuurOpleiding->id],
            ],
            [
                'titel' => 'Data Science & AI',
                'beschrijving' => 'Duik in de wereld van data science en artificial intelligence. Je werkt met Python, pandas, scikit-learn en TensorFlow. Onderwerpen: machine learning, data visualisatie, neural networks en ethical AI.',
                'periode_id' => $periode1->id,
                'docent' => 'Dr. A. Visser',
                'locatie' => 'Lokaal A2.30',
                'min_studenten' => 15,
                'max_studenten' => 30,
                'is_actief' => true,
                'is_herhaalbaar' => false,
                'opleidingen' => [$softwareOpleiding->id],
            ],
            [
                'titel' => 'Game Development',
                'beschrijving' => 'Bouw je eigen games met Unity of Unreal Engine. Je leert over game mechanics, physics, AI, level design en optimization. Maak een volledig werkende game van concept tot release.',
                'periode_id' => $periode1->id,
                'docent' => 'T. Vermeer',
                'locatie' => 'Lokaal B1.20',
                'min_studenten' => 15,
                'max_studenten' => 25,
                'is_actief' => true,
                'is_herhaalbaar' => false,
                'opleidingen' => [$softwareOpleiding->id],
            ],
            [
                'titel' => 'DevOps & Cloud',
                'beschrijving' => 'Leer alles over DevOps practices, CI/CD pipelines, containerization (Docker), orchestration (Kubernetes) en cloud platforms zoals AWS, Azure of Google Cloud. Infrastructure as Code met Terraform.',
                'periode_id' => $periode2->id,
                'docent' => 'K. Hendriks',
                'locatie' => 'Lokaal C2.12',
                'min_studenten' => 15,
                'max_studenten' => 30,
                'is_actief' => true,
                'is_herhaalbaar' => false,
                'opleidingen' => [$softwareOpleiding->id, $infrastructuurOpleiding->id],
            ],
            [
                'titel' => 'UX/UI Design',
                'beschrijving' => 'Focus op gebruikersgerichte design. Je leert design thinking, wireframing, prototyping met Figma, usability testing en accessibility. Bouw een portfolio met echte projecten.',
                'periode_id' => $periode2->id,
                'docent' => 'E. Mulder',
                'locatie' => 'Lokaal A3.15',
                'min_studenten' => 15,
                'max_studenten' => 20,
                'is_actief' => true,
                'is_herhaalbaar' => false,
                'opleidingen' => [$softwareOpleiding->id],
            ],
        ];

        foreach ($keuzedelen as $keuzedelData) {
            $opleidingIds = $keuzedelData['opleidingen'];
            unset($keuzedelData['opleidingen']);
            
            $keuzedeel = Keuzedeel::create($keuzedelData);
            $keuzedeel->opleidingen()->attach($opleidingIds);
        }

        // 5. Wat inschrijvingen voor testing
        $keuzedeel1 = Keuzedeel::first();
        
        \App\Models\Inschrijving::create([
            'user_id' => $student1->id,
            'keuzedeel_id' => $keuzedeel1->id,
            'ingeschreven_op' => now(),
            'status' => 'ingeschreven',
        ]);

        // 6. Voltooide keuzedelen voor testing
        \App\Models\VoltooideKeuzedeel::create([
            'user_id' => $student1->id,
            'keuzedeel_titel' => 'Basis Programmeren',
            'keuzedeel_code' => 'BP001',
            'afgerond_op' => '2024-12-15',
            'cijfer' => '8.5',
            'bron' => 'eduarte',
        ]);

        $this->command->info('Database seeding voltooid!');
        $this->command->info('Login credentials:');
        $this->command->info('Admin: admin@school.nl / password');
        $this->command->info('Student: jan.jansen@student.school.nl / password');
        $this->command->info('SLBer: slb@school.nl / password');
    }
}
