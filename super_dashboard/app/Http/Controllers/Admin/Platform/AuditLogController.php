<?php

namespace App\Http\Controllers\Admin\Platform;

use App\Http\Controllers\Admin\AdminController;
use App\Models\Agency;
use App\Models\AuditLog;
use App\Models\User;
use App\Support\Admin\TableQuery;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Audit Logs: a read-only trail of dashboard activity. Restricted admins only ever see
 * entries that belong to their own agencies (AuditLog::visibleTo).
 */
class AuditLogController extends AdminController
{
    private const int EXPORT_LIMIT = 20000;

    public function index(Request $request): Response
    {
        $this->authorizePermission('audit.view');

        $user = $request->user();

        $logs = TableQuery::for($this->filtered($request)->with(['user:id,name,email,deleted_at', 'agency:id,name,deleted_at']), $request)
            ->sortable(['created_at', 'action', 'description', 'ip_address'], default: '-created_at')
            ->paginate(25)
            ->through(fn (AuditLog $log) => [
                'id' => $log->id,
                'action' => $log->action,
                'group' => $log->group(),
                'description' => $log->description,
                'user' => $log->user ? ['id' => $log->user->id, 'name' => $log->user->name, 'email' => $log->user->email] : null,
                'agency' => $log->agency ? ['id' => $log->agency->id, 'name' => $log->agency->name] : null,
                'subject' => $log->subject_type ? class_basename($log->subject_type).' #'.$log->subject_id : null,
                'changes' => $this->changes($log->changes),
                'ip_address' => $log->ip_address,
                'user_agent' => $log->user_agent,
                'created_at' => $log->created_at?->toIso8601String(),
            ]);

        $visible = fn () => AuditLog::query()->visibleTo($user);

        return Inertia::render('Audit/Index', [
            'logs' => $logs,
            'filters' => TableQuery::filters($request, ['search', 'user', 'agency', 'group', 'from', 'to']),
            // Filter options are built from what this user can see, so they never reveal other agencies or staff.
            'users' => User::query()->withTrashed()->whereIn('id', $visible()->whereNotNull('user_id')->select('user_id'))->orderBy('name')->get(['id', 'name'])
                ->map(fn (User $u) => ['value' => $u->id, 'label' => $u->name]),
            'agencies' => Agency::query()->accessibleBy($user)->orderBy('name')->get(['id', 'name'])
                ->map(fn (Agency $a) => ['value' => $a->id, 'label' => $a->name]),
            'groups' => $visible()->toBase()->selectRaw("distinct split_part(action, '.', 1) as action_group")->orderBy('action_group')->pluck('action_group')
                ->map(fn (string $group) => ['value' => $group, 'label' => Str::of($group)->replace('_', ' ')->ucfirst()->toString()]),
            'exportLimit' => self::EXPORT_LIMIT,
        ]);
    }

    /** CSV of the filtered set. Cells are neutralised so a spreadsheet never executes them as formulas. */
    public function export(Request $request): StreamedResponse
    {
        $this->authorizePermission('audit.view');

        $query = $this->filtered($request)->with(['user:id,name,email,deleted_at', 'agency:id,name,deleted_at'])
            ->orderByDesc('created_at')->orderByDesc('id')->limit(self::EXPORT_LIMIT);

        $filename = 'audit-log-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function () use ($query): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel reads accents correctly

            fputcsv($out, ['When (UTC)', 'User', 'User e-mail', 'Agency', 'Action', 'Description', 'Changes', 'IP address'], ',', '"', '');

            foreach ($query->lazy(500) as $log) {
                fputcsv($out, array_map(self::safeCell(...), [
                    $log->created_at?->copy()->utc()->format('Y-m-d H:i:s'),
                    $log->user?->name ?? 'System',
                    $log->user?->email,
                    $log->agency?->name,
                    $log->action,
                    $log->description,
                    collect($this->changes($log->changes))->map(fn (array $c) => "{$c['field']}: ".self::text($c['from']).' → '.self::text($c['to']))->implode('; '),
                    $log->ip_address,
                ]), ',', '"', '');
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8', 'X-Content-Type-Options' => 'nosniff']);
    }

    /** The visible, filtered set shared by the table and the export. */
    private function filtered(Request $request): Builder
    {
        $user = $request->user();
        $agency = $request->query('agency');
        $actor = $request->query('user');
        $group = $request->query('group');

        return AuditLog::query()->visibleTo($user)
            ->search($request->query('search'))
            ->when(is_string($actor) && ctype_digit($actor), fn ($q) => $q->where('audit_logs.user_id', (int) $actor))
            ->when($actor === 'system', fn ($q) => $q->whereNull('audit_logs.user_id'))
            ->when(is_string($agency) && ctype_digit($agency), fn ($q) => $q->where('audit_logs.agency_id', (int) $agency))
            ->when(is_string($group) && preg_match('/^[a-z0-9_]{1,40}$/', $group), fn ($q) => $q->inGroup($group))
            ->when(self::date($request->query('from')), fn ($q, $from) => $q->where('audit_logs.created_at', '>=', $from->startOfDay()))
            ->when(self::date($request->query('to')), fn ($q, $to) => $q->where('audit_logs.created_at', '<=', $to->endOfDay()));
    }

    private static function date(mixed $value): ?CarbonImmutable
    {
        if (! is_string($value) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        try {
            return CarbonImmutable::createFromFormat('!Y-m-d', $value) ?: null;
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Stored changes as a list of {field, from, to}. Entries written without a from/to pair are shown as a single new value.
     *
     * @return list<array{field: string, from: mixed, to: mixed}>
     */
    private function changes(?array $changes): array
    {
        $rows = [];

        foreach ($changes ?? [] as $field => $change) {
            $pair = is_array($change) && (array_key_exists('from', $change) || array_key_exists('to', $change));

            $rows[] = [
                'field' => (string) $field,
                'from' => $pair ? ($change['from'] ?? null) : null,
                'to' => $pair ? ($change['to'] ?? null) : $change,
            ];
        }

        return $rows;
    }

    private static function text(mixed $value): string
    {
        return match (true) {
            $value === null => '—',
            is_bool($value) => $value ? 'yes' : 'no',
            is_scalar($value) => (string) $value,
            default => (string) json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        };
    }

    /** Spreadsheet formula injection guard: a leading = + - @ (or tab / CR) is prefixed with an apostrophe. */
    public static function safeCell(mixed $value): string
    {
        $text = (string) ($value ?? '');

        return $text !== '' && preg_match('/^(\s*[=+\-@]|[\t\r])/', $text) ? "'".$text : $text;
    }
}
