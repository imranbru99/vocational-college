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
                'phone' => '(614) 555-4705',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@craftlanevoc.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(614) 555-4705',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'registrar@craftlanevoc.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(614) 555-4705',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Craftlane Vocational College',
            'company_phone' => '(614) 555-4705',
            'company_email' => 'hello@craftlanevoc.example',
            'whatsapp' => '16145554705',
            'service_area' => 'Columbus, Dublin, Westerville, Gahanna & Central Ohio',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Skilled Trades Diploma Term', 'sku' => 'CVC-DIP-T', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 2980, 'stock_qty' => 999],
            ['name' => 'Apprenticeship Registration Fee', 'sku' => 'CVC-APP', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 175, 'stock_qty' => 999],
            ['name' => 'Trade Admissions Assessment', 'sku' => 'CVC-ADM', 'category' => 'service', 'unit_cost' => 130, 'unit_price' => 65, 'stock_qty' => 999],
            ['name' => 'Licensure Exam Prep Pack', 'sku' => 'CVC-LIC', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Tool Crib Annual Membership', 'sku' => 'CVC-TOOL', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 180, 'stock_qty' => 999],
            ['name' => 'Workforce Retraining Cohort', 'sku' => 'CVC-RET', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 390, 'stock_qty' => 999],
            ['name' => 'Trade PPE & Tool Bundle', 'sku' => 'CVC-PPE', 'category' => 'supplies', 'unit_cost' => 70, 'unit_price' => 0, 'stock_qty' => 210],
            ['name' => 'Registrar Journeyman Transcript', 'sku' => 'CVC-TRN', 'category' => 'supplies', 'unit_cost' => 85, 'unit_price' => 0, 'stock_qty' => 12],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Morgan Ellis', 'email' => 'morgan.ellis@example.com', 'phone' => '(614) 555-4911', 'company' => null, 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43215', 'address' => '210 Campus Way'],
            ['name' => 'Columbus Workforce Alliance', 'email' => 'workforce@craftlanealliance.example', 'phone' => '(614) 555-4920', 'company' => 'Columbus Workforce Alliance', 'city' => 'Dublin', 'state' => 'OH', 'zip' => '43215', 'address' => '800 College Plaza'],
            ['name' => 'Riley Santos', 'email' => 'riley.santos@example.com', 'phone' => '(614) 555-4899', 'company' => null, 'city' => 'Westerville', 'state' => 'OH', 'zip' => '43215', 'address' => '44 Scholar Lane'],
            ['name' => 'Westerville Skills Guild', 'email' => 'guild@craftlaneskills.example', 'phone' => '(614) 555-4888', 'company' => 'Westerville Skills Guild', 'city' => 'Gahanna', 'state' => 'OH', 'zip' => '43215', 'address' => '90 Skills Parkway'],
            ['name' => 'Gahanna Learning Collective', 'email' => 'collective@craftlanelearn.example', 'phone' => '(614) 555-4877', 'company' => 'Gahanna Learning Collective', 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43215', 'address' => '500 Valley Commons'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Admissions intake — Ellis', 'service_type' => 'admissions', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 65],
            ['customer' => 1, 'title' => 'Program block — Workforce Alliance', 'service_type' => 'undergraduate', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 298],
            ['customer' => 2, 'title' => 'Advanced track — Santos', 'service_type' => 'graduate', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 175],
            ['customer' => 3, 'title' => 'Registrar desk — Skills Guild', 'service_type' => 'housing', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 240, 'final_amount' => 240],
            ['customer' => 4, 'title' => 'Continuing cohort — Learning Collective', 'service_type' => 'continuing', 'status' => 'invoiced', 'sq_ft' => 28, 'quoted_amount' => 10920, 'final_amount' => 10920],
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
                    'notes' => 'Seeded demo job for Craftlane ERP.',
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
            ['title' => 'Trade skills assessment — Morgan Ellis'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'admissions',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Licensure prep — Riley Santos'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'student_services',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Apprentice Hours Need Mentor Sign-Off Online',
                'excerpt' => 'Union reps should not chase paper.',
                'cover' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Craftlane logs OJT hours with digital mentor approvals unions can audit.",
            ],
            [
                'title' => 'Licensure Prep Should Mirror Shop Rubrics',
                'excerpt' => 'Exam coaches and instructors must align.',
                'cover' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP prep modules attach to the same competency map diploma coaches use.",
            ],
            [
                'title' => 'Tool Crib Holds Belong on One Status Page',
                'excerpt' => 'Apprentices deserve clarity before shift start.',
                'cover' => 'https://images.unsplash.com/photo-1556761175-5973b0178b7a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Tool fees and safety modules merge on a single apprentice dashboard.",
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
            ['category' => 'issues', 'title' => 'Learner missing document in admissions queue', 'body' => "1. Request official PDF.
2. Log receipt date.
3. Notify adviser.
4. Update portal checklist."],
            ['category' => 'issues', 'title' => 'Registration hold conflicts with program overload', 'body' => "Escalate to registrar; adjust hold flags; confirm schedule before add/drop deadline."],
            ['category' => 'guides', 'title' => 'First term after admissions intake', 'body' => "1. Pay fees.
2. Complete orientation.
3. Meet adviser.
4. Register courses.
5. Activate campus ID."],
            ['category' => 'guides', 'title' => 'From continuing ed to degree-seeking status', 'body' => "Finish cohort.
Apply via admissions.
Transfer ERP profile.
Meet registrar."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add learners and programs.
2. Create admissions and program jobs.
3. Schedule appointments.
4. Track supplies and tool cribs.
5. Invoice tuition.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: admissions, programs, invoices, registrar.
Staff: student services and appointment updates."],
            ['category' => 'issues', 'title' => 'Program billing row out of sync with registrar', 'body' => "Reconcile enrollment term; update program job; notify financial aid."],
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
    }
}
