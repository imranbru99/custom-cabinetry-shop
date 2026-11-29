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
                'phone' => '(503) 555-0155',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@grainwright.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0155',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'shop@grainwright.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0155',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Grainwright Cabinetry',
            'company_phone' => '(503) 555-0155',
            'company_email' => 'hello@grainwright.example',
            'whatsapp' => '15035550155',
            'service_area' => 'Portland, Beaverton, Lake Oswego, Vancouver WA & metro',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Soft-Close Hinge Pack (20)', 'sku' => 'CAB-HINGE-20', 'category' => 'hardware', 'unit_cost' => 35, 'unit_price' => 78, 'stock_qty' => 40],
            ['name' => 'Drawer Slide Pair 21in', 'sku' => 'CAB-SLIDE-21', 'category' => 'hardware', 'unit_cost' => 18, 'unit_price' => 42, 'stock_qty' => 60],
            ['name' => 'Maple Plywood Sheet', 'sku' => 'CAB-PLY-MAP', 'category' => 'sheetstock', 'unit_cost' => 55, 'unit_price' => 95, 'stock_qty' => 30],
            ['name' => 'Walnut Veneer Sheet', 'sku' => 'CAB-VEN-WAL', 'category' => 'sheetstock', 'unit_cost' => 70, 'unit_price' => 140, 'stock_qty' => 18],
            ['name' => 'Stain Sample Kit', 'sku' => 'CAB-STAIN-K', 'category' => 'finish', 'unit_cost' => 12, 'unit_price' => 28, 'stock_qty' => 50],
            ['name' => 'Pull Assortment Box', 'sku' => 'CAB-PULL-BX', 'category' => 'hardware', 'unit_cost' => 45, 'unit_price' => 110, 'stock_qty' => 22],
            ['name' => 'Shop Labor Hour', 'sku' => 'SVC-CAB-HR', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Install Crew Day', 'sku' => 'SVC-CAB-DAY', 'category' => 'service', 'unit_cost' => 480, 'unit_price' => 920, 'stock_qty' => 25],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Brooks', 'email' => 'maya.brooks@example.com', 'phone' => '(503) 555-7701', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97202', 'address' => '3200 SE Hawthorne Blvd'],
            ['name' => 'Ethan Park', 'email' => 'ethan@lakeoswegohomes.example', 'phone' => '(503) 555-7710', 'company' => 'Lake Oswego Homes', 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '380 A Ave'],
            ['name' => 'Jordan Lee', 'email' => 'jordan@beavertonremodel.example', 'phone' => '(503) 555-7799', 'company' => 'Beaverton Remodel Co', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '4755 SW Griffith Dr'],
            ['name' => 'Chris Navarro', 'email' => 'chris.navarro@example.com', 'phone' => '(360) 555-7788', 'company' => null, 'city' => 'Vancouver', 'state' => 'WA', 'zip' => '98660', 'address' => '605 Esther St'],
            ['name' => 'Ava Singh', 'email' => 'ava@northweststaging.example', 'phone' => '(503) 555-7777', 'company' => 'Northwest Staging', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '1120 NW Couch St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Hawthorne kitchen — Brooks', 'service_type' => 'kitchen', 'status' => 'scheduled', 'sq_ft' => 28, 'quoted_amount' => 18600],
            ['customer' => 1, 'title' => 'Lake Oswego vanity pair', 'service_type' => 'vanity', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 5400],
            ['customer' => 2, 'title' => 'Beaverton pantry millwork', 'service_type' => 'pantry', 'status' => 'quoted', 'sq_ft' => 16, 'quoted_amount' => 7200],
            ['customer' => 3, 'title' => 'Vancouver built-in library', 'service_type' => 'builtin', 'status' => 'completed', 'sq_ft' => 22, 'quoted_amount' => 9800, 'final_amount' => 9650],
            ['customer' => 4, 'title' => 'Staging hardware upgrade', 'service_type' => 'hardware', 'status' => 'invoiced', 'sq_ft' => 40, 'quoted_amount' => 2100, 'final_amount' => 2100],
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
                    'notes' => 'Seeded demo job for Grainwright ERP.',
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
            ['title' => 'Field measure — Brooks kitchen'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'measure',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Install day — Lake Oswego vanities'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Shop Drawings Beat Verbal Appliance Gaps',
                'excerpt' => 'Clearances first.',
                'cover' => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?auto=format&fit=crop&w=1200&q=80',
                'body' => "Grainwright locks fridge and range openings before lumber hits the saw.",
            ],
            [
                'title' => 'Finish Lots Belong on the Job',
                'excerpt' => 'Samples are not decoration.',
                'cover' => 'https://images.unsplash.com/photo-1556912173-46c336c7fd55?auto=format&fit=crop&w=1200&q=80',
                'body' => "Stain and paint lot numbers stay on the ERP card through punch.",
            ],
            [
                'title' => 'Install Days Need Inventory',
                'excerpt' => 'Hardware before hang.',
                'cover' => 'https://images.unsplash.com/photo-1556909172-54557c7e4fb7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Hinges and slides are pulled before the truck leaves the shop.",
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
            ['category' => 'issues', 'title' => 'Door warp after install', 'body' => "1. Check humidity and hinge torque.
2. Photograph reveal.
3. Plane or replace.
4. Log finish lot on the ticket."],
            ['category' => 'issues', 'title' => 'Appliance does not fit opening', 'body' => "Stop install, re-measure, revise drawing, cut filler or remake as needed."],
            ['category' => 'guides', 'title' => 'Homeowner prep for measure day', 'body' => "1. Clear counters.
2. Confirm appliance models.
3. Share finish preferences.
4. Note plumbing moves."],
            ['category' => 'guides', 'title' => 'From consult to punch', 'body' => "Consult.
Measure.
Draw.
Approve.
Mill.
Finish.
Install.
Punch."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a shop job.
3. Schedule measure/install.
4. Track sheetstock and hardware.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Inventory shows zero hinges', 'body' => "Return kits on completed installs. Adjust after count. Check open kitchens holding stock."],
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
