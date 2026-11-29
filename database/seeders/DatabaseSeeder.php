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
                'phone' => '(602) 555-0713',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@emberrestcremation.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(602) 555-0713',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'care@emberrestcremation.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(602) 555-0713',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Emberrest Cremation',
            'company_phone' => '(602) 555-0713',
            'company_email' => 'hello@emberrestcremation.example',
            'whatsapp' => '16025550713',
            'service_area' => 'Phoenix, Scottsdale, Tempe, Mesa & Maricopa County',
            'tax_rate' => '8.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Direct Cremation Package', 'sku' => 'CR-DIR', 'category' => 'service', 'unit_cost' => 700, 'unit_price' => 1295, 'stock_qty' => 999],
            ['name' => 'Memorial Cremation Package', 'sku' => 'CR-MEM', 'category' => 'service', 'unit_cost' => 900, 'unit_price' => 1895, 'stock_qty' => 999],
            ['name' => 'Witnessed Cremation Slot', 'sku' => 'CR-WIT', 'category' => 'service', 'unit_cost' => 150, 'unit_price' => 350, 'stock_qty' => 999],
            ['name' => 'Ash Return Appointment', 'sku' => 'CR-RET', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Ceramic Urn — Desert Series', 'sku' => 'URN-CER', 'category' => 'merchandise', 'unit_cost' => 55, 'unit_price' => 180, 'stock_qty' => 24],
            ['name' => 'Wood Urn — Canyon Series', 'sku' => 'URN-WOD', 'category' => 'merchandise', 'unit_cost' => 70, 'unit_price' => 240, 'stock_qty' => 16],
            ['name' => 'Temporary Container Credit', 'sku' => 'URN-TMP', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Scattering Guidance Hour', 'sku' => 'CR-SCA', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 95, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Laura Mendez', 'email' => 'laura.mendez@example.com', 'phone' => '(602) 555-8301', 'company' => null, 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85016', 'address' => '4200 N Central Ave'],
            ['name' => 'James Okonkwo', 'email' => 'james@okonkwo.family.example', 'phone' => '(602) 555-8310', 'company' => 'Okonkwo Family', 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '7000 E Camelback Rd'],
            ['name' => 'Nina Patel', 'email' => 'nina.patel@example.com', 'phone' => '(602) 555-8399', 'company' => null, 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '1000 E University Dr'],
            ['name' => 'Chris Alvarez', 'email' => 'chris@alvarezcare.example', 'phone' => '(602) 555-8388', 'company' => 'Alvarez Care Circle', 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85201', 'address' => '200 W Main St'],
            ['name' => 'Grace Yoon', 'email' => 'grace.yoon@example.com', 'phone' => '(602) 555-8377', 'company' => null, 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85004', 'address' => '1 N Central Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Direct cremation — Mendez', 'service_type' => 'direct', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 1295],
            ['customer' => 1, 'title' => 'Memorial cremation — Okonkwo', 'service_type' => 'memorial', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 1895],
            ['customer' => 2, 'title' => 'Witnessed cremation — Patel', 'service_type' => 'witness', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 350],
            ['customer' => 3, 'title' => 'Ash return — Alvarez', 'service_type' => 'return', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 0, 'final_amount' => 0],
            ['customer' => 4, 'title' => 'Urn selection — Yoon', 'service_type' => 'urn', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 180, 'final_amount' => 180],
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
                    'notes' => 'Seeded demo job for Emberrest ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.60/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2) : 0,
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
            ['title' => 'Authorization meeting — Laura Mendez'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Ash return — Chris Alvarez'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'return',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Direct Cremation Timelines Families Can Track',
                'excerpt' => 'Write the windows down.',
                'cover' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Emberrest logs authorization and cremation windows so families are not left with vague phone promises.",
            ],
            [
                'title' => 'Urn Inventory Belongs on the Case File',
                'excerpt' => 'SKU truth prevents pickup surprises.',
                'cover' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80',
                'body' => "Selected urns reserve stock and attach to the ash return appointment.",
            ],
            [
                'title' => 'Witnessed Cremation Needs Capacity Notes',
                'excerpt' => 'Facility timing is finite.',
                'cover' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=1200&q=80',
                'body' => "Witness slots reserve staff and space with clear limits for each family.",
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
            ['category' => 'issues', 'title' => 'Authorization form incomplete', 'body' => "1. List missing fields.
2. Contact authorizing agent.
3. Pause cremation schedule.
4. Reconfirm once signed."],
            ['category' => 'issues', 'title' => 'Urn out of stock at return', 'body' => "Offer temporary container, reorder SKU, and reschedule pickup with notes."],
            ['category' => 'guides', 'title' => 'Documents for a Phoenix cremation authorization', 'body' => "1. Photo ID.
2. Relationship proof if required.
3. Disposition preference.
4. Contact for ash return."],
            ['category' => 'guides', 'title' => 'From first call to ash return', 'body' => "First call.
Transfer.
Authorization.
Cremation.
Urn choice.
Return appointment.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add families.
2. Create cremation cases.
3. Schedule consults/returns.
4. Track urn inventory.
5. Invoice packages.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: return updates and appointment status."],
            ['category' => 'troubleshoot', 'title' => 'Return appointment missing urn SKU', 'body' => "Open the case, attach merchandise line, confirm stock, then resave appointment."],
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
