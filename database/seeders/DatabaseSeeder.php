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
                'phone' => '(206) 555-0174',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@stridepawcare.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0174',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'walkers@stridepawcare.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0174',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Stridepaw Care',
            'company_phone' => '(206) 555-0174',
            'company_email' => 'hello@stridepawcare.example',
            'whatsapp' => '12065550174',
            'service_area' => 'Capitol Hill, Queen Anne, Ballard, Fremont & nearby Seattle',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Solo Walk 30min', 'sku' => 'WK-SOLO30', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 32, 'stock_qty' => 999],
            ['name' => 'Paired Walk 30min', 'sku' => 'WK-PAIR30', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 26, 'stock_qty' => 999],
            ['name' => 'Drop-In Visit', 'sku' => 'SIT-DROP', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 38, 'stock_qty' => 999],
            ['name' => 'Overnight Sit', 'sku' => 'SIT-OVER', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Vacation Day Package', 'sku' => 'SIT-VAC', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Puppy Potty Break', 'sku' => 'WK-PUP', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 999],
            ['name' => 'Waste Bag Roll', 'sku' => 'SUP-BAG', 'category' => 'supplies', 'unit_cost' => 1, 'unit_price' => 4, 'stock_qty' => 200],
            ['name' => 'Key Lockbox Fee', 'sku' => 'SUP-KEY', 'category' => 'supplies', 'unit_cost' => 5, 'unit_price' => 15, 'stock_qty' => 40],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Hannah Cole', 'email' => 'hannah@example.com', 'phone' => '(206) 555-3301', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98102', 'address' => '400 E Pine St'],
            ['name' => 'Ryan Park', 'email' => 'ryan@queenanne.co', 'phone' => '(206) 555-3310', 'company' => 'Queen Anne Co', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98109', 'address' => '100 W Roy St'],
            ['name' => 'Mina Ortiz', 'email' => 'ops@ballardpets.org', 'phone' => '(206) 555-3399', 'company' => 'Ballard Pets Club', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98107', 'address' => '5400 Ballard Ave NW'],
            ['name' => 'Theo Grant', 'email' => 'theo.grant@example.com', 'phone' => '(206) 555-3188', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98103', 'address' => '700 N 36th St'],
            ['name' => 'Priya Shah', 'email' => 'priya@fremontlabs.com', 'phone' => '(206) 555-3177', 'company' => 'Fremont Labs', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98103', 'address' => '3600 Fremont Ave N'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Solo walks — Hannah weekday', 'service_type' => 'solo_walk', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 160],
            ['customer' => 1, 'title' => 'Overnight sit — Queen Anne', 'service_type' => 'overnight', 'status' => 'in_progress', 'sq_ft' => 3, 'quoted_amount' => 360],
            ['customer' => 2, 'title' => 'Vacation care — Ballard cats', 'service_type' => 'vacation', 'status' => 'quoted', 'sq_ft' => 7, 'quoted_amount' => 1015],
            ['customer' => 3, 'title' => 'Puppy breaks — Grant', 'service_type' => 'puppy', 'status' => 'completed', 'sq_ft' => 10, 'quoted_amount' => 220, 'final_amount' => 220],
            ['customer' => 4, 'title' => 'Drop-ins — Fremont Labs foster', 'service_type' => 'drop_in', 'status' => 'invoiced', 'sq_ft' => 8, 'quoted_amount' => 304, 'final_amount' => 300],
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
                    'notes' => 'Seeded demo job for Stridepaw ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Walk — Hannah Cole'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'walk',
                'starts_at' => now()->addDays(1)->setTime(12, 0),
                'ends_at' => now()->addDays(1)->setTime(13, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Overnight start — Ryan Park'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'overnight',
                'starts_at' => now()->addDays(2)->setTime(18, 0),
                'ends_at' => now()->addDays(2)->setTime(19, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What a Good Walk Report Includes',
                'excerpt' => 'Photo, potty notes, and energy level beat a vague emoji.',
                'cover' => 'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1200&q=80',
                'body' => "Stridepaw sends structured visit notes so owners can spot patterns early.",
            ],
            [
                'title' => 'Key Handling Without Stress',
                'excerpt' => 'Lockboxes and logged access keep homes secure.',
                'cover' => 'https://images.unsplash.com/photo-1544568100-847a948585b9?auto=format&fit=crop&w=1200&q=80',
                'body' => "We document key protocols on the client record before the first solo entry.",
            ],
            [
                'title' => 'Building a Puppy Midday Schedule',
                'excerpt' => 'Short breaks prevent accidents better than one long evening walk.',
                'cover' => 'https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Puppy potty windows sync to housetraining goals, not adult dog habits.",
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
            ['category' => 'issues', 'title' => 'Dog refused walk in rain', 'body' => "1. Note weather sensitivity.
2. Offer covered route alternative.
3. Shorten if needed.
4. Update the visit report."],
            ['category' => 'issues', 'title' => 'Medication missed on drop-in', 'body' => "Stop and call the owner, document the miss, and adjust the checklist alert for next visits."],
            ['category' => 'guides', 'title' => 'Prep for a meet & greet', 'body' => "1. Share leash reactivity notes.
2. Show food and med locations.
3. Confirm key plan.
4. Walk a sample route together."],
            ['category' => 'guides', 'title' => 'From meet & greet to recurring walks', 'body' => "Meet.
Quote.
Key protocol.
Schedule.
First walk report.
Invoice setup."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a walk/sit job.
3. Schedule visits.
4. Track supplies.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: walks, sits, invoices, scheduling.
Staff: visit reports and route updates."],
            ['category' => 'troubleshoot', 'title' => 'Walker assigned but visit report missing', 'body' => "Check the appointment status, ping the walker, and log a late report with photo if needed."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
