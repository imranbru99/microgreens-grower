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
                'phone' => '(503) 555-0194',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@leafrailmicrogreens.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0194',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'grow@leafrailmicrogreens.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0194',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Leafrail Microgreens',
            'company_phone' => '(503) 555-0194',
            'company_email' => 'hello@leafrailmicrogreens.example',
            'whatsapp' => '15035550194',
            'service_area' => 'Portland, Beaverton, Lake Oswego, Gresham & Metro kitchens',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Pea Shoot Tray', 'sku' => 'MG-PEA', 'category' => 'produce', 'unit_cost' => 4, 'unit_price' => 14, 'stock_qty' => 60],
            ['name' => 'Radish Mix Tray', 'sku' => 'MG-RAD', 'category' => 'produce', 'unit_cost' => 4, 'unit_price' => 13, 'stock_qty' => 55],
            ['name' => 'Sunflower Tray', 'sku' => 'MG-SUN', 'category' => 'produce', 'unit_cost' => 5, 'unit_price' => 15, 'stock_qty' => 40],
            ['name' => 'Chef Sample Box', 'sku' => 'MG-SAMP', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'CSA Biweekly Share', 'sku' => 'MG-CSA', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 28, 'stock_qty' => 999],
            ['name' => 'Seed Density Kit', 'sku' => 'SUP-SEED', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 80],
            ['name' => 'Harvest Knife Set', 'sku' => 'EQ-KNIFE', 'category' => 'equipment', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 25],
            ['name' => 'Insulated Delivery Tote', 'sku' => 'EQ-TOTE', 'category' => 'equipment', 'unit_cost' => 10, 'unit_price' => 32, 'stock_qty' => 30],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nina Park', 'email' => 'nina@example.com', 'phone' => '(503) 555-3401', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '820 SE Division St'],
            ['name' => 'Omar Blake', 'email' => 'omar@riverfrontkitchen.com', 'phone' => '(503) 555-3410', 'company' => 'Riverfront Kitchen', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '400 NW Couch St'],
            ['name' => 'Priya Shah', 'email' => 'ops@willamettebistro.com', 'phone' => '(503) 555-3499', 'company' => 'Willamette Bistro', 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '340 A Ave'],
            ['name' => 'Eli Navarro', 'email' => 'eli.navarro@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '11850 SW Allen Blvd'],
            ['name' => 'Grace Kim', 'email' => 'grace@eastsideeats.org', 'phone' => '(503) 555-3177', 'company' => 'Eastside Eats Co-op', 'city' => 'Gresham', 'state' => 'OR', 'zip' => '97030', 'address' => '600 NE 8th St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Chef trays — Riverfront weekly', 'service_type' => 'chef_tray', 'status' => 'scheduled', 'sq_ft' => 24, 'quoted_amount' => 1680],
            ['customer' => 1, 'title' => 'Custom mix — plated radish blend', 'service_type' => 'custom_mix', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 960],
            ['customer' => 2, 'title' => 'CSA share — Eastside cohort', 'service_type' => 'csa', 'status' => 'quoted', 'sq_ft' => 40, 'quoted_amount' => 1120],
            ['customer' => 3, 'title' => 'Sample box — new menu R&D', 'service_type' => 'sample', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 180, 'final_amount' => 175],
            ['customer' => 4, 'title' => 'Metro delivery — Thursday route', 'service_type' => 'delivery', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 420, 'final_amount' => 410],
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
                    'notes' => 'Seeded demo job for Leafrail ERP.',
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
            ['title' => 'Chef sample tasting — Park'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'sample',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Harvest window — Riverfront trays'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'harvest',
                'starts_at' => now()->addDays(2)->setTime(6, 0),
                'ends_at' => now()->addDays(2)->setTime(9, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Cut Weight Beats Tray Count',
                'excerpt' => 'Chefs buy usable garnish, not plastic footprint.',
                'cover' => 'https://images.unsplash.com/photo-1622206151226-18ca2c9ab4a1?auto=format&fit=crop&w=1200&q=80',
                'body' => "Leafrail quotes standing orders by expected cut ounces so menus stay consistent when seed lots vary.",
            ],
            [
                'title' => 'LED Hours That Hold Flavor',
                'excerpt' => 'More light is not always better for radish bite.',
                'cover' => 'https://images.unsplash.com/photo-1584473457409-ae292b4daf1c?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log light schedules per SKU and adjust before bitterness shows up on the plate.",
            ],
            [
                'title' => 'CSA Rotations Without Kitchen Chaos',
                'excerpt' => 'Home shares and chef trays can share a rack if inventory is honest.',
                'cover' => 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP holds prevent double-selling the same pea shoot batch across channels.",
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
            ['category' => 'issues', 'title' => 'Standing order arrives warm', 'body' => "1. Confirm tote ice packs.
2. Review route stop order.
3. Adjust pickup window.
4. Note temperature on the job record."],
            ['category' => 'issues', 'title' => 'Flavor mix too spicy for garnish', 'body' => "Reduce radish ratio next seed cycle, offer a milder interim SKU, and update the standing-order note."],
            ['category' => 'guides', 'title' => 'Chef onboarding checklist', 'body' => "1. Share weekly cut targets.
2. Confirm delivery day.
3. Approve sample mix.
4. Lock standing tray count."],
            ['category' => 'guides', 'title' => 'From seed density to delivery', 'body' => "Seed.
Germinate.
Light schedule.
Harvest.
Pack.
Deliver."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add kitchens or CSA members.
2. Create a grow/order job.
3. Schedule harvests and deliveries.
4. Track trays and totes.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: harvest and delivery records."],
            ['category' => 'troubleshoot', 'title' => 'Tray stock zero but racks look full', 'body' => "Return unused trays from open jobs. Adjust stock after physical count. Check CSA holds."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
