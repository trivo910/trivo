<?php

namespace App\Services\Leads;

use App\Jobs\SendLeadMail;
use App\Models\Lead;
use App\Models\MailLog;
use Illuminate\Support\Facades\DB;

class RecordSeoAuditLead
{
    public function handle(array $data, string $url, string $ip): Lead
    {
        return DB::transaction(function () use ($data, $url, $ip): Lead {
            $lead = Lead::query()->create([
                'name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'],
                'service' => 'Free SEO audit', 'message' => 'Website: '.$url,
                'source_url' => route('free-audit'), 'status' => 'new',
                'ip_hash' => hash_hmac('sha256', $ip, (string) config('app.key')),
            ]);
            foreach (['lead_notification', 'lead_thank_you'] as $purpose) {
                $log = MailLog::query()->create([
                    'lead_id' => $lead->id, 'purpose' => $purpose,
                    'recipient' => $purpose === 'lead_thank_you' ? $lead->email : null, 'status' => 'queued',
                ]);
                SendLeadMail::dispatch($log->id)->onConnection('database')->afterCommit();
            }

            return $lead;
        });
    }
}
