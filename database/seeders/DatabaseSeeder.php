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
                'phone' => '(510) 555-0216',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@bayprep.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(510) 555-0216',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@bayprep.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(510) 555-0216',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Bayprep Commissary Kitchen',
            'company_phone' => '(510) 555-0216',
            'company_email' => 'hello@bayprep.example',
            'whatsapp' => '15105550216',
            'service_area' => 'Oakland, San Francisco, Berkeley & East Bay food truck fleets',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Prep Station Hour', 'sku' => 'FT-STN-HR', 'category' => 'kitchen', 'unit_cost' => 18, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Cold Locker (month)', 'sku' => 'FT-CLD-MO', 'category' => 'storage', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 40],
            ['name' => 'Dry Locker (month)', 'sku' => 'FT-DRY-MO', 'category' => 'storage', 'unit_cost' => 25, 'unit_price' => 75, 'stock_qty' => 50],
            ['name' => 'Truck Bay (month)', 'sku' => 'FT-BAY-MO', 'category' => 'lease', 'unit_cost' => 90, 'unit_price' => 280, 'stock_qty' => 22],
            ['name' => 'Overnight Bay (night)', 'sku' => 'FT-BAY-NT', 'category' => 'lease', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Permit Packet Assist', 'sku' => 'FT-PER-1', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 180, 'stock_qty' => 999],
            ['name' => 'Event Staging Slot', 'sku' => 'FT-STG-1', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Sanitation Supply Pack', 'sku' => 'FT-SAN-1', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 80],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Diego Alvarez', 'email' => 'diego@tacolinetaco.example', 'phone' => '(510) 555-3301', 'company' => 'Tacolino Taco Truck', 'city' => 'Oakland', 'state' => 'CA', 'zip' => '94607', 'address' => '1000 Mandela Pkwy'],
            ['name' => 'Mei Chen', 'email' => 'mei@dumplingbay.example', 'phone' => '(415) 555-3310', 'company' => 'Dumpling Bay Truck', 'city' => 'San Francisco', 'state' => 'CA', 'zip' => '94107', 'address' => '500 3rd St'],
            ['name' => 'Jamal Wright', 'email' => 'jamal@berkeleysmoke.example', 'phone' => '(510) 555-3399', 'company' => 'Berkeley Smoke Co', 'city' => 'Berkeley', 'state' => 'CA', 'zip' => '94704', 'address' => '2100 Shattuck'],
            ['name' => 'Ana Silva', 'email' => 'ana.silva@example.com', 'phone' => '(510) 555-3188', 'company' => null, 'city' => 'Oakland', 'state' => 'CA', 'zip' => '94612', 'address' => '400 14th St'],
            ['name' => 'Chris Park', 'email' => 'chris@eastbayfleets.example', 'phone' => '(510) 555-3177', 'company' => 'East Bay Fleets', 'city' => 'Oakland', 'state' => 'CA', 'zip' => '94606', 'address' => '2200 E 12th St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Prep hours block — weekend festival', 'service_type' => 'kitchen', 'status' => 'scheduled', 'sq_ft' => 16, 'quoted_amount' => 720],
            ['customer' => 1, 'title' => 'Cold locker + bay lease — Dumpling Bay', 'service_type' => 'bay', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 400],
            ['customer' => 2, 'title' => 'Permit packet — new SF truck', 'service_type' => 'permit', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 180],
            ['customer' => 3, 'title' => 'Event staging — Berkeley Smoke', 'service_type' => 'staging', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 440, 'final_amount' => 420],
            ['customer' => 4, 'title' => 'Monthly dry + cold lockers — Fleets', 'service_type' => 'cold', 'status' => 'invoiced', 'sq_ft' => 2, 'quoted_amount' => 390, 'final_amount' => 390],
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
                    'notes' => 'Seeded demo job for Bayprep ERP.',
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
            ['title' => 'Station block — Tacolino'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'kitchen',
                'starts_at' => now()->addDays(1)->setTime(5, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Bay orientation — Dumpling Bay'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'bay',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How Shared Kitchens Stay Clean Between Fleets',
                'excerpt' => 'Checklists beat hope — every station ends with a logged wipe-down.',
                'cover' => 'https://images.unsplash.com/photo-1565123409695-7b5ef63a2efb?auto=format&fit=crop&w=1200&q=80',
                'body' => "Bayprep ties badge exit to sanitation notes so the next operator starts clean.",
            ],
            [
                'title' => 'Cold Lockers Without Mystery Crates',
                'excerpt' => 'Labeled lockers reduce food-safety risk and neighbor disputes.',
                'cover' => 'https://images.unsplash.com/photo-1556911220-bff31c5750ea?auto=format&fit=crop&w=1200&q=80',
                'body' => "Tenant assignments live on the lease record.",
            ],
            [
                'title' => 'Truck Bay Leases That Match Real Service Hours',
                'excerpt' => 'Overnight parking is useless without early kitchen access.',
                'cover' => 'https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=1200&q=80',
                'body' => "Bay leases sync with station booking windows.",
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
            ['category' => 'issues', 'title' => 'Station left dirty after booking', 'body' => "1. Photo documentation.
2. Charge sanitation fee.
3. Notify operator.
4. Reset checklist reminder."],
            ['category' => 'issues', 'title' => 'Cold locker over capacity', 'body' => "Audit crates, enforce labeled-only policy, offer overflow night rate if available."],
            ['category' => 'guides', 'title' => 'New truck onboarding checklist', 'body' => "1. Badge setup.
2. Station orientation.
3. Locker assignment.
4. Bay lease paperwork.
5. Permit packet."],
            ['category' => 'guides', 'title' => 'From booking to invoice close', 'body' => "Book hours.
Prep.
Sanitize.
Return badge window.
Invoice.
Pay."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a booking/lease.
3. Schedule station or bay.
4. Track locker inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: bookings, lockers, invoices, scheduling.
Staff: kitchen and bay updates."],
            ['category' => 'troubleshoot', 'title' => 'Bay shows leased but empty', 'body' => "Confirm lease end date, reclaim badge, update bay status after walk-through."],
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
