<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\VisitorLog;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class PortfolioController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $alreadyRecorded = VisitorLog::query()
            ->where('session_id', $request->session()->getId())
            ->whereDate('visited_at', today())
            ->exists();

        if (! $alreadyRecorded) {
            // Analytics must never take the homepage down: truncate to the
            // column lengths (a long Referer used to 500 the page) and
            // swallow any logging failure.
            try {
                VisitorLog::create([
                    'session_id' => mb_substr($request->session()->getId(), 0, 191),
                    'ip_hash' => $this->hashIp($request->ip()),
                    'path' => mb_substr('/'.$request->path(), 0, 191),
                    'referrer' => $request->header('referer')
                        ? mb_substr((string) $request->header('referer'), 0, 191)
                        : null,
                    'user_agent' => $request->userAgent()
                        ? mb_substr((string) $request->userAgent(), 0, 1000)
                        : null,
                    'visited_at' => now(),
                ]);
            } catch (Throwable) {
                // Ignore: page render continues without the visitor log.
            }
        }

        return Inertia::render('portfolio/index', [
            'projects' => Project::published()
                ->orderByDesc('featured')
                ->orderBy('sort_order')
                ->get(),
            'skills' => Skill::visible()
                ->orderBy('sort_order')
                ->get(),
            'profile' => Setting::public()
                ->pluck('value', 'key'),
        ]);
    }

    private function hashIp(?string $ip): ?string
    {
        return $ip ? hash_hmac('sha256', $ip, (string) config('app.key')) : null;
    }
}
