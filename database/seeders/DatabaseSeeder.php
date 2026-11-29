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
                'phone' => '(312) 555-0420',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@northloom.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(312) 555-0420',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'studio@northloom.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(312) 555-0420',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Northloom Agency',
            'company_phone' => '(312) 555-0420',
            'company_email' => 'hello@northloom.example',
            'whatsapp' => '13125550420',
            'service_area' => 'Chicago, Evanston, Oak Park, Naperville & Chicagoland',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Strategy Workshop Day', 'sku' => 'NL-WS', 'category' => 'service', 'unit_cost' => 420, 'unit_price' => 2800, 'stock_qty' => 999],
            ['name' => 'Brand Strategy Sprint', 'sku' => 'NL-STR', 'category' => 'service', 'unit_cost' => 1800, 'unit_price' => 8500, 'stock_qty' => 999],
            ['name' => 'Campaign Creative Pack', 'sku' => 'NL-CAMP', 'category' => 'service', 'unit_cost' => 1200, 'unit_price' => 6200, 'stock_qty' => 999],
            ['name' => 'Content System Setup', 'sku' => 'NL-CNT', 'category' => 'service', 'unit_cost' => 900, 'unit_price' => 4800, 'stock_qty' => 999],
            ['name' => 'Retainer Hour Block', 'sku' => 'NL-RET', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Print Spec Credit', 'sku' => 'SUP-PRT', 'category' => 'supplies', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 30],
            ['name' => 'Stock Photo Lot', 'sku' => 'SUP-IMG', 'category' => 'supplies', 'unit_cost' => 25, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Presentation Template Kit', 'sku' => 'SUP-TMP', 'category' => 'supplies', 'unit_cost' => 60, 'unit_price' => 180, 'stock_qty' => 40],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Vargas', 'email' => 'elena@example.com', 'phone' => '(312) 555-3301', 'company' => null, 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60606', 'address' => '200 W Madison St'],
            ['name' => 'Marcus Quinn', 'email' => 'marcus@lakefrontgoods.example', 'phone' => '(312) 555-3310', 'company' => 'Lakefront Goods', 'city' => 'Evanston', 'state' => 'IL', 'zip' => '60201', 'address' => '800 Church St'],
            ['name' => 'Priya Shah', 'email' => 'ops@oakparklabs.example', 'phone' => '(312) 555-3399', 'company' => 'Oak Park Labs', 'city' => 'Oak Park', 'state' => 'IL', 'zip' => '60301', 'address' => '123 Madison St'],
            ['name' => 'Jonah Reed', 'email' => 'jonah.reed@example.com', 'phone' => '(312) 555-3188', 'company' => null, 'city' => 'Naperville', 'state' => 'IL', 'zip' => '60540', 'address' => '50 W Jefferson Ave'],
            ['name' => 'Aisha Holt', 'email' => 'aisha@midwestretail.example', 'phone' => '(312) 555-3177', 'company' => 'Midwest Retail Co', 'city' => 'Chicago', 'state' => 'IL', 'zip' => '60614', 'address' => '2200 N Lincoln Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brand strategy — Vargas venture', 'service_type' => 'strategy', 'status' => 'scheduled', 'sq_ft' => 12, 'quoted_amount' => 8500],
            ['customer' => 1, 'title' => 'Summer campaign — Lakefront Goods', 'service_type' => 'campaign', 'status' => 'in_progress', 'sq_ft' => 28, 'quoted_amount' => 6200],
            ['customer' => 2, 'title' => 'GTM launch — Oak Park Labs', 'service_type' => 'gtm', 'status' => 'quoted', 'sq_ft' => 18, 'quoted_amount' => 9800],
            ['customer' => 3, 'title' => 'Content system — Reed', 'service_type' => 'content', 'status' => 'completed', 'sq_ft' => 10, 'quoted_amount' => 4800, 'final_amount' => 4700],
            ['customer' => 4, 'title' => 'Retainer Q1 — Midwest Retail', 'service_type' => 'retainer', 'status' => 'invoiced', 'sq_ft' => 40, 'quoted_amount' => 6600, 'final_amount' => 6600],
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
                    'notes' => 'Seeded demo job for Northloom ERP.',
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
            ['title' => 'Strategy workshop — Vargas'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'workshop',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(14, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Campaign review — Lakefront'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'review',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Positioning Beats Another Tagline Contest',
                'excerpt' => 'If leadership cannot say who it is for, creative will wander.',
                'cover' => 'https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Northloom starts with audience jobs and competitive white space before writing a single headline.",
            ],
            [
                'title' => 'Campaign Kits Clients Can Actually Hand Off',
                'excerpt' => 'Pretty Figma files are not a launch plan.',
                'cover' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1200&q=80',
                'body' => "We package channel assets with usage notes so media and social teams ship without reinterpretation.",
            ],
            [
                'title' => 'Retainers That Do Not Quietly Expand Forever',
                'excerpt' => 'Scope caps keep trust intact.',
                'cover' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1200&q=80',
                'body' => "Hour blocks and deliverable lists live on the ERP job so both sides see what is in flight.",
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
            ['category' => 'issues', 'title' => 'Campaign launched without sales enablement', 'body' => "1. Pause paid if messaging conflicts.
2. Align one-pager with creative.
3. Retrain sellers.
4. Log lessons on the project."],
            ['category' => 'issues', 'title' => 'Brand voice feels different on every channel', 'body' => "Pull messaging pillars from the strategy record. Audit top pages and ads. Rebuild templates."],
            ['category' => 'guides', 'title' => 'Prep for a Northloom strategy workshop', 'body' => "1. Share ICP notes.
2. Bring competitor examples.
3. Decide who can approve.
4. Block calendar without multitasking."],
            ['category' => 'guides', 'title' => 'From brief to campaign launch', 'body' => "Brief.
Concept.
Production.
QA.
Enablement.
Launch.
Retro."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a campaign job.
3. Schedule workshops.
4. Track asset packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: campaigns, inventory, invoices, scheduling.
Staff: production notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Asset pack stock shows zero mid-campaign', 'body' => "Reconcile open jobs holding kits. Restock print/spec credits. Adjust stock_qty after count."],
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
