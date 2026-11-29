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
                'phone' => '(512) 555-0955',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@voyaguardcover.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0955',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@voyaguardcover.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0955',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Voyaguard Travel Cover',
            'company_phone' => '(512) 555-0955',
            'company_email' => 'hello@voyaguardcover.example',
            'whatsapp' => '15125550955',
            'service_area' => 'Austin, Round Rock, San Antonio & Central Texas travelers',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Trip Cancellation Policy', 'sku' => 'VG-TCP', 'category' => 'service', 'unit_cost' => 1, 'unit_price' => 189, 'stock_qty' => 999],
            ['name' => 'Medical Travel Cover', 'sku' => 'VG-MTC', 'category' => 'service', 'unit_cost' => 1, 'unit_price' => 245, 'stock_qty' => 999],
            ['name' => 'Adventure Add-on', 'sku' => 'VG-ADV', 'category' => 'service', 'unit_cost' => 1, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Annual Multi-trip Policy', 'sku' => 'VG-AMP', 'category' => 'service', 'unit_cost' => 1, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Group Cover Setup', 'sku' => 'VG-GCS', 'category' => 'service', 'unit_cost' => 2, 'unit_price' => 680, 'stock_qty' => 999],
            ['name' => 'Claim Advocacy Session', 'sku' => 'VG-CAS', 'category' => 'service', 'unit_cost' => 1, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Policy Print Pack', 'sku' => 'VG-PPP', 'category' => 'supplies', 'unit_cost' => 2, 'unit_price' => 0, 'stock_qty' => 200],
            ['name' => 'Claim Intake Folder', 'sku' => 'VG-CIF', 'category' => 'supplies', 'unit_cost' => 3, 'unit_price' => 0, 'stock_qty' => 150],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jordan Blake', 'email' => 'jordan@example.com', 'phone' => '(512) 555-8501', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '500 W 2nd St'],
            ['name' => 'Mei Chen', 'email' => 'mei@rivertech.example', 'phone' => '(512) 555-8510', 'company' => 'River Tech Co', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78759', 'address' => '11501 Domain Dr'],
            ['name' => 'Sam Ortega', 'email' => 'ops@roundrockhr.example', 'phone' => '(512) 555-8599', 'company' => 'Round Rock HR', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '300 E Palm Valley Blvd'],
            ['name' => 'Ivy Patel', 'email' => 'ivy.patel@example.com', 'phone' => '(210) 555-8588', 'company' => null, 'city' => 'San Antonio', 'state' => 'TX', 'zip' => '78205', 'address' => '100 E Houston St'],
            ['name' => 'Owen Price', 'email' => 'owen@hillcountry.example', 'phone' => '(512) 555-8577', 'company' => 'Hill Country Tours', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '1700 S Lamar Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Trip cancel — Blake EU', 'service_type' => 'trip_cancel', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 378],
            ['customer' => 1, 'title' => 'Medical cover — River Tech', 'service_type' => 'medical', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 1470],
            ['customer' => 2, 'title' => 'Annual — Round Rock HR', 'service_type' => 'annual', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 5040],
            ['customer' => 3, 'title' => 'Claim advocacy — Patel', 'service_type' => 'claims', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 120, 'final_amount' => 120],
            ['customer' => 4, 'title' => 'Group cover — Hill Country', 'service_type' => 'group', 'status' => 'invoiced', 'sq_ft' => 18, 'quoted_amount' => 680, 'final_amount' => 680],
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
                    'notes' => 'Seeded demo job for Voyaguard ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Policy consult — Blake'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Claim intake — Patel'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Policy Status Belongs on One Board',
                'excerpt' => 'Travelers hate mystery claim waits.',
                'cover' => 'https://images.unsplash.com/photo-1542038784456-1ea8e935640e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Voyaguard stores policy, trip, and claim flags on the same job so advisors answer with facts.",
            ],
            [
                'title' => 'Print Packs Without Lost Forms',
                'excerpt' => 'Untracked folders slow intakes.',
                'cover' => 'https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=1200&q=80',
                'body' => "We attach print SKUs to the intake so inventory and appointments move together.",
            ],
            [
                'title' => 'Claims With Real Document Boards',
                'excerpt' => 'A claim without uploads is a dead end.',
                'cover' => 'https://images.unsplash.com/photo-1554080353-a576cf803bda?auto=format&fit=crop&w=1200&q=80',
                'body' => "Claim jobs list required docs and carrier windows before clients leave the desk.",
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
            ['category' => 'issues', 'title' => 'Client anxious about pre-existing conditions', 'body' => "1. Collect medical notes.
2. Review exclusions.
3. Quote medical rider.
4. Confirm destination."],
            ['category' => 'issues', 'title' => 'Policy print pack stock shows zero', 'body' => "Check open intakes holding packs. Release completed files. Reconcile after count."],
            ['category' => 'guides', 'title' => 'First travel policy checklist', 'body' => "1. Trip dates.
2. Destinations.
3. Traveler ages.
4. Adventure activities."],
            ['category' => 'guides', 'title' => 'From quote to claim close', 'body' => "Quote.
Bind.
Trip file.
Incident.
Intake.
Carrier.
Close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create policy jobs.
3. Schedule intakes.
4. Track print packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: policies, inventory, invoices, scheduling.
Staff: desk-facing status updates."],
            ['category' => 'troubleshoot', 'title' => 'Claim shows open but carrier closed it', 'body' => "Update claim status. Attach carrier letter. Notify client."],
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
