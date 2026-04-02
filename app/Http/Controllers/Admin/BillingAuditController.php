<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BillingAuditLog;
use App\Models\FeatureUsage;
use App\Models\User;
use Illuminate\Http\Request;

class BillingAuditController extends Controller
{
    private const ALLOWED_ACTIONS = [
        'plan_upgrade', 'plan_downgrade', 'admin_override', 'refund',
    ];

    private const ALLOWED_FEATURES = [
        'plagiarism_check', 'plagiarism_removal', 'ai_detection', 'ai_humanizer',
        'text_summary', 'sentiment_analysis', 'text_statistics', 'url_shortener',
        'qr_generator', 'add_document', 'create_form', 'text_to_speech',
        'speech_to_text', 'image_converter', 'doc_converter', 'video_to_audio', 'analytics',
    ];

    /**
     * Show billing audit logs
     */
    public function index(Request $request)
    {
        $request->validate([
            'user_id'   => 'nullable|integer|exists:users,id',
            'action'    => 'nullable|string|in:' . implode(',', self::ALLOWED_ACTIONS),
            'date_from' => 'nullable|date_format:Y-m-d',
            'date_to'   => 'nullable|date_format:Y-m-d|after_or_equal:date_from',
        ]);

        $query = BillingAuditLog::query();

        if ($request->filled('user_id')) {
            $query->where('user_id', (int) $request->user_id);
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->with(['user', 'admin'])
            ->orderBy('created_at', 'desc')
            ->paginate(50)
            ->withQueryString();

        $users = User::orderBy('name')->get(['id', 'name', 'email']);

        return view('admin.billing-audit', compact('logs', 'users'));
    }

    /**
     * Show audit log details
     */
    public function show(BillingAuditLog $log)
    {
        return view('admin.billing-audit-show', compact('log'));
    }

    /**
     * Show feature usage report
     */
    public function featureUsage(Request $request)
    {
        $request->validate([
            'user_id'     => 'nullable|integer|exists:users,id',
            'feature_key' => 'nullable|string|in:' . implode(',', self::ALLOWED_FEATURES),
            'date_from'   => 'nullable|date_format:Y-m-d',
            'date_to'     => 'nullable|date_format:Y-m-d|after_or_equal:date_from',
        ]);

        $query = FeatureUsage::query();

        if ($request->filled('user_id')) {
            $query->where('user_id', (int) $request->user_id);
        }

        if ($request->filled('feature_key')) {
            $query->where('feature_key', $request->feature_key);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('usage_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('usage_date', '<=', $request->date_to);
        }

        $usage = $query->with('user')
            ->orderBy('usage_date', 'desc')
            ->paginate(50)
            ->withQueryString();

        $users = User::orderBy('name')->get(['id', 'name', 'email']);

        return view('admin.feature-usage', compact('usage', 'users'));
    }

    /**
     * Export billing audit logs as CSV
     */
    public function exportAudit(Request $request)
    {
        $request->validate([
            'user_id'   => 'nullable|integer|exists:users,id',
            'date_from' => 'nullable|date_format:Y-m-d',
            'date_to'   => 'nullable|date_format:Y-m-d|after_or_equal:date_from',
        ]);

        $query = BillingAuditLog::query();

        if ($request->filled('user_id')) {
            $query->where('user_id', (int) $request->user_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->with(['user', 'admin'])->get();

        $csv = "Date,User,Admin,Action,Old Plan,New Plan,Old Price,New Price,Payment Status,Reference,Reason\n";

        foreach ($logs as $log) {
            $csv .= sprintf(
                '"%s","%s","%s","%s","%s","%s",%s,%s,"%s","%s","%s"' . "\n",
                $log->created_at->format('Y-m-d H:i:s'),
                $this->csvSafe($log->user->email  ?? 'N/A'),
                $this->csvSafe($log->admin->email ?? 'N/A'),
                $this->csvSafe($log->action),
                $this->csvSafe($log->old_plan     ?? 'N/A'),
                $this->csvSafe($log->new_plan),
                (float) ($log->old_price ?? 0),
                (float) $log->new_price,
                $this->csvSafe($log->payment_status    ?? 'N/A'),
                $this->csvSafe($log->payment_reference ?? 'N/A'),
                $this->csvSafe($log->reason            ?? '')
            );
        }

        return response($csv, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="billing-audit-' . now()->format('Y-m-d') . '.csv"',
        ]);
    }

    /**
     * Sanitize a value for safe CSV output.
     * - Escapes embedded double-quotes (RFC 4180)
     * - Prefixes formula-injection characters with a tab to neutralise them in Excel/Sheets
     */
    private function csvSafe(string $value): string
    {
        // Neutralise CSV formula injection (=, +, -, @, tab, carriage-return at start)
        if (preg_match('/^[=+\-@\t\r]/', $value)) {
            $value = "\t" . $value;
        }

        // Escape embedded double-quotes per RFC 4180
        return str_replace('"', '""', $value);
    }
}
