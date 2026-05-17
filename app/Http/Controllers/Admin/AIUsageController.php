<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AIAuditLog;
use App\Models\AIConversation;
use App\Models\AIUsageLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AIUsageController extends Controller
{
    public function index(): View
    {
        $hasTables = Schema::hasTable('ai_usage_logs') && Schema::hasTable('ai_conversations');

        $summary = [
            'total_conversations' => 0,
            'total_messages' => 0,
            'total_tokens' => 0,
            'estimated_cost' => 0.0,
            'average_latency_ms' => 0,
            'fallback_count' => 0,
        ];
        $providerBreakdown = collect();
        $recentUsage = collect();
        $recentAudits = collect();

        if ($hasTables) {
            $summary = [
                'total_conversations' => AIConversation::count(),
                'total_messages' => Schema::hasTable('ai_messages') ? DB::table('ai_messages')->count() : 0,
                'total_tokens' => (int) AIUsageLog::sum('total_tokens'),
                'estimated_cost' => (float) AIUsageLog::sum('estimated_cost'),
                'average_latency_ms' => (int) AIUsageLog::avg('latency_ms'),
                'fallback_count' => AIUsageLog::query()
                    ->whereJsonContains('metadata->fallback_used', true)
                    ->count(),
            ];

            $providerBreakdown = AIUsageLog::query()
                ->select('provider', DB::raw('COUNT(*) as calls'), DB::raw('SUM(total_tokens) as tokens'), DB::raw('SUM(estimated_cost) as cost'), DB::raw('AVG(latency_ms) as avg_latency'))
                ->groupBy('provider')
                ->orderByDesc('calls')
                ->get();

            $recentUsage = AIUsageLog::query()
                ->with('user:id,name,email')
                ->latest()
                ->limit(12)
                ->get();

            if (Schema::hasTable('ai_audit_logs')) {
                $recentAudits = AIAuditLog::query()
                    ->with('user:id,name,email')
                    ->latest()
                    ->limit(12)
                    ->get();
            }
        }

        return view('admin.ai-usage.index', compact('hasTables', 'summary', 'providerBreakdown', 'recentUsage', 'recentAudits'));
    }
}
