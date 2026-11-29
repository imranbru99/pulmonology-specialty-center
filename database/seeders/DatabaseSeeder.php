<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(503) 555-0915',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@breatharapulm.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0915',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@breatharapulm.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0915',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Breathara Pulmonology Specialty Center',
            'company_phone' => '(503) 555-0915',
            'company_email' => 'hello@breatharapulm.example',
            'whatsapp' => '15035550915',
            'service_area' => 'Portland, Beaverton, Vancouver WA & Metro Portland',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Pulmonology Consult', 'sku' => 'BR-CON', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 305, 'stock_qty' => 999],
            ['name' => 'PFT Board', 'sku' => 'BR-PFT', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 520, 'stock_qty' => 999],
            ['name' => 'Asthma-COPD Pathway Visit', 'sku' => 'BR-AST', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 275, 'stock_qty' => 999],
            ['name' => 'Bronchoscopy', 'sku' => 'BR-BRO', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 2400, 'stock_qty' => 999],
            ['name' => 'Oxygen Evaluation', 'sku' => 'BR-OXY', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 380, 'stock_qty' => 999],
            ['name' => 'Sleep Referral', 'sku' => 'BR-SLP', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 195, 'stock_qty' => 999],
            ['name' => 'Bronchoscopy Kit Pack', 'sku' => 'BR-KIT', 'category' => 'supplies', 'unit_cost' => 175, 'unit_price' => 0, 'stock_qty' => 25],
            ['name' => 'PFT Mouthpiece Pack', 'sku' => 'BR-MOU', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 120],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Park', 'email' => 'helen@example.com', 'phone' => '(503) 555-8601', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97210', 'address' => '2222 NW Lovejoy St'],
            ['name' => 'Omar Rahman', 'email' => 'omar@beavertonpulm.example', 'phone' => '(503) 555-8610', 'company' => 'Beaverton Pulm Partners', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '3800 SW Cedar Hills Blvd'],
            ['name' => 'Grace Liu', 'email' => 'ops@vancouverwapulm.org', 'phone' => '(360) 555-8699', 'company' => 'Vancouver WA Pulm Network', 'city' => 'Vancouver', 'state' => 'WA', 'zip' => '98660', 'address' => '700 NE 87th Ave'],
            ['name' => 'Theo Marsh', 'email' => 'theo.marsh@example.com', 'phone' => '(503) 555-4188', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97205', 'address' => '1211 SW 5th Ave'],
            ['name' => 'Nina Costa', 'email' => 'nina@metportlandpulm.example', 'phone' => '(503) 555-4177', 'company' => 'Metro Portland Pulm Group', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97204', 'address' => '111 SW 5th Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Pulm consult — Park', 'service_type' => 'consult', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 305],
            ['customer' => 1, 'title' => 'PFT — Beaverton Pulm', 'service_type' => 'pft', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 1040],
            ['customer' => 2, 'title' => 'Asthma-COPD — Vancouver WA Pulm', 'service_type' => 'asthma', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 1100],
            ['customer' => 3, 'title' => 'Bronchoscopy — Marsh', 'service_type' => 'bronch', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 2400, 'final_amount' => 2400],
            ['customer' => 4, 'title' => 'Oxygen eval — Metro Portland Pulm', 'service_type' => 'oxygen', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 380, 'final_amount' => 380],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Breathara ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Consult — Park'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'PFT — Beaverton'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'pft',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why PFT Result Clocks Belong on the Visit Board',
                'excerpt' => 'Late spirometry delays plans.',
                'cover' => 'https://images.unsplash.com/photo-1542273917363-3b1817f69a2d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Breathara publishes PFT results beside every visit.",
            ],
            [
                'title' => 'Asthma Action Plans Patients Can Actually Follow',
                'excerpt' => 'Inhalers need clocks.',
                'cover' => 'https://images.unsplash.com/photo-1551024709-8f23befc0f32?auto=format&fit=crop&w=1200&q=80',
                'body' => "We publish education slots next to pathway notes.",
            ],
            [
                'title' => 'Bronchoscopy Kits Without Inbox Chaos',
                'excerpt' => 'Scope lots need one file.',
                'cover' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=1200&q=80',
                'body' => "Bronch jobs attach kit checks next to the claim.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Bronchoscopy kit delayed', 'body' => "1. Pause case start.
2. Confirm supply board.
3. Reschedule same week if needed.
4. Note on procedure job."],
            ['category' => 'issues', 'title' => 'PFT mouthpiece stock low', 'body' => "Check open PFT visits. Restock after count. Adjust inventory."],
            ['category' => 'guides', 'title' => 'First pulmonology visit checklist', 'body' => "1. Bring inhaler list.
2. Note symptom diary.
3. Confirm prior imaging.
4. Ask about PFT windows."],
            ['category' => 'guides', 'title' => 'From consult to bronchoscopy close', 'body' => "Consult.
PFT.
Pathway.
Scope.
Follow-up.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/referrers.
2. Create visit pathways.
3. Schedule PFT/bronch slots.
4. Track kits and packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: visits, inventory, invoices, scheduling.
Staff: front-desk status updates."],
            ['category' => 'troubleshoot', 'title' => 'PFT slot double-booked', 'body' => "Check appointment board for overlapping labs. Move elective sleep referrals."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }
    }
}
