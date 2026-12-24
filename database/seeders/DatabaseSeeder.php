<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        collect([
            'owner_name' => 'Jatin Rathod',
            'role' => 'Laravel Developer + AI Product Builder',
            'intro' => 'I design reliable Laravel products with expressive interfaces, thoughtful backend architecture, and practical AI features.',
            'availability' => 'Open to backend and full-stack product roles',
            'contact_email' => 'jmrathod1125@gmail.com',
            'location' => 'India / Remote',
        ])->each(fn (string $value, string $key) => Setting::firstOrCreate(
            ['key' => $key],
            ['value' => $value, 'public' => true],
        ));

        collect([
            [
                'title' => 'Orbit OS Portfolio',
                'slug' => 'orbit-os-portfolio',
                'tagline' => 'An interview-ready desktop experience powered by Laravel and Inertia.',
                'description' => 'A portfolio explored like an operating system: boot animation, draggable applications, terminal commands, persisted analytics, contact intake and an AI guide.',
                'tech_stack' => ['Laravel 13', 'Inertia 3', 'React 19', 'Tailwind 4', 'OpenAI API'],
                'accent' => 'cyan',
                'live_url' => 'https://jatin-os-beige.vercel.app',
                'repository_url' => 'https://github.com/jatinrathod1125/jatin-os',
                'featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Laravel Blade CRUD — Product Manager',
                'slug' => 'laravel-blade-crud',
                'tagline' => 'Complete product CRUD with Blade, Tailwind CSS and jQuery AJAX live search, pagination and image upload.',
                'description' => 'Interview-ready Laravel project covering resource controllers, route model binding, Form Request validation, Blade layouts and shared form partials, Eloquent scopes, pagination with query string, file upload handling, seeders/factories and feature tests. jQuery AJAX for live search, filter, pagination and delete without page reload.',
                'tech_stack' => ['Laravel 11', 'PHP', 'Blade', 'Tailwind CSS', 'jQuery', 'MySQL'],
                'accent' => 'violet',
                'repository_url' => 'https://github.com/jatinrathod1125/laravel-blade-crud',
                'featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'API Health Monitor',
                'slug' => 'api-health-monitor',
                'tagline' => 'Website/API uptime monitor with scheduled checks, response-time charts, incident log and uptime % — 30+ free APIs monitored live.',
                'description' => 'Medium-level Laravel project that monitors websites and APIs like real production tools. Scheduled artisan command pings every monitor at its own interval using the Laravel Http client, records status code and response time, opens/closes incidents on down/recovery, and shows a dark dashboard with uptime % (24h/7d), average response time and a Chart.js response-time graph. jQuery AJAX for check-now, live search, delete and auto-refresh.',
                'tech_stack' => ['Laravel', 'PHP', 'Blade', 'Tailwind CSS', 'jQuery', 'Chart.js', 'Scheduler'],
                'accent' => 'emerald',
                'live_url' => 'https://api-health-monitor-six.vercel.app',
                'repository_url' => 'https://github.com/jatinrathod1125/api-health-monitor',
                'featured' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'JM Company ERP',
                'slug' => 'jmcompany-erp',
                'tagline' => 'Multi-tenant CRM/ERP SaaS with 65 modules — AI menu import, POS, invoice designer, CRM, inventory, HR, reports.',
                'description' => 'Large Laravel SaaS like CafePro/Petpooja: every business gets its own tenant URL, setup wizard, menu photo/PDF AI import into products, POS billing with KOT and kitchen display, invoice designer with GST/thermal print, CRM with loyalty and WhatsApp campaigns, inventory and purchase, staff attendance and payroll, reports, analytics, notifications, backup and a public WhatsApp storefront. 65 modules, all live with demo tenants.',
                'tech_stack' => ['Laravel', 'PHP', 'Blade', 'Tailwind CSS', 'jQuery', 'Alpine.js', 'Chart.js', 'Multi-tenant SaaS'],
                'accent' => 'indigo',
                'live_url' => 'https://jmcompany-erp.vercel.app',
                'repository_url' => 'https://github.com/jatinrathod1125/jmcompany-erp',
                'featured' => true,
                'sort_order' => 4,
            ],
        ])->each(fn (array $project) => Project::updateOrCreate(
            ['slug' => $project['slug']],
            [...$project, 'published' => true],
        ));

        // Remove old dummy projects replaced by real work.
        Project::whereIn('slug', ['pulse-analytics-console', 'context-ai-helpdesk'])->delete();

        collect([
            ['name' => 'Laravel', 'category' => 'Backend', 'level' => 93, 'summary' => 'APIs, queues, authorization and Eloquent architecture', 'sort_order' => 1],
            ['name' => 'PHP', 'category' => 'Backend', 'level' => 90, 'summary' => 'Modern typed application development', 'sort_order' => 2],
            ['name' => 'React + Inertia', 'category' => 'Frontend', 'level' => 88, 'summary' => 'SPA interactions with server-side routing', 'sort_order' => 3],
            ['name' => 'Tailwind CSS', 'category' => 'Frontend', 'level' => 86, 'summary' => 'Responsive product interfaces', 'sort_order' => 4],
            ['name' => 'MySQL', 'category' => 'Data', 'level' => 84, 'summary' => 'Schema design, indexing and reporting', 'sort_order' => 5],
            ['name' => 'AI Integration', 'category' => 'Product', 'level' => 82, 'summary' => 'Contextual assistants and safe fallbacks', 'sort_order' => 6],
        ])->each(fn (array $skill) => Skill::firstOrCreate(
            ['name' => $skill['name']],
            [...$skill, 'visible' => true],
        ));

        // Admin is created only once; later boots must never reset the
        // password or overwrite changes made in the admin panel.
        if (env('ADMIN_EMAIL') && env('ADMIN_PASSWORD')
            && ! User::where('email', env('ADMIN_EMAIL'))->exists()) {
            $admin = new User;
            $admin->forceFill([
                'name' => 'Jatin Rathod',
                'email' => env('ADMIN_EMAIL'),
                'password' => Hash::make((string) env('ADMIN_PASSWORD')),
                'email_verified_at' => now(),
                'is_admin' => true,
            ])->save();
        }
    }
}
