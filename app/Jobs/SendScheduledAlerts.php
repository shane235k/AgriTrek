<?php

namespace App\Jobs;

use App\Models\Land;
use App\Models\BeneficiaryScheme;
use App\Models\User;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendScheduledAlerts implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected NotificationService $notifService;

    public function handle(NotificationService $notifService): void
    {
        $this->notifService = $notifService;

        $this->checkSchemeDeadlines();
        $this->checkNdviAlerts();
        $this->checkDocumentExpiry();
        $this->checkNewSchemeMatches();
    }

    // Alert: scheme closing within 7 days
    private function checkSchemeDeadlines(): void
    {
        $schemes = BeneficiaryScheme::where('is_active', true)
            ->whereBetween('last_date', [
                Carbon::now(),
                Carbon::now()->addDays(7),
            ])->with('farmers')->get();

        foreach ($schemes as $scheme) {
            $daysLeft = (int) Carbon::now()->diffInDays($scheme->last_date);
            foreach ($scheme->farmers as $farmer) {
                $user = User::where('email', $farmer->email)->first();
                if (!$user) {
                    continue;
                }
                $this->notifService->send(
                    $user->id,
                    'deadline',
                    '⏳ Scheme Deadline Approaching',
                    "{$scheme->scheme_name} closes in {$daysLeft} days. Ensure all documents are submitted.",
                    ['url' => "/admin/schemes/{$scheme->id}",
                     'related_type' => 'scheme',
                     'related_id'   => $scheme->id]
                );
            }
        }
    }

    // Alert: NDVI score dropped below 0.3
    private function checkNdviAlerts(): void
    {
        $lands = Land::where('ndvi_score', '<', 0.3)
            ->where('ndvi_alerted', false)
            ->with('farmer')->get();

        foreach ($lands as $land) {
            $user = $land->farmer
                ? User::where('email', $land->farmer->email)->first()
                : null;
            if (!$user) continue;
            $this->notifService->send(
                $user->id,
                'ndvi',
                '📊 Low Crop Health Detected',
                "Land parcel {$land->parcel_id} has an NDVI score of {$land->ndvi_score} — immediate attention required.",
                ['url' => "/lands/{$land->id}",
                 'related_type' => 'land',
                 'related_id'   => $land->id]
            );
            $land->update(['ndvi_alerted' => true]);
        }
    }

    // Alert: land document expiring in 30 days
    private function checkDocumentExpiry(): void
    {
        $lands = Land::whereNotNull('document_expiry')
            ->whereBetween('document_expiry', [
                Carbon::now(),
                Carbon::now()->addDays(30)
            ])->with('farmer')->get();

        foreach ($lands as $land) {
            $user = $land->farmer
                ? User::where('email', $land->farmer->email)->first()
                : null;
            if (!$user) {
                continue;
            }
            $this->notifService->send(
                $user->id,
                'system',
                '📋 Land Document Expiring Soon',
                "Document for parcel {$land->parcel_id} expires on {$land->document_expiry}.",
                ['url' => "/lands/{$land->id}"]
            );
        }
    }

    // Alert: new eligible scheme found
    private function checkNewSchemeMatches(): void
    {
        $schemes = BeneficiaryScheme::where('is_active', true)
            ->where('created_at', '>=', Carbon::now()->subDay())->get();

        $farmers = \App\Models\Farmer::with('lands')->get();

        foreach ($farmers as $farmer) {
            $user = User::where('email', $farmer->email)->first();
            if (!$user) {
                continue;
            }
            $area = $farmer->lands->sum('area_in_acres');
            foreach ($schemes as $scheme) {
                $this->notifService->send(
                    $user->id,
                    'scheme',
                    '🌿 New Scheme Available',
                    "You may be eligible for {$scheme->scheme_name} — benefit up to ₹" . number_format($scheme->subsidy_amount ?? $scheme->amount ?? 0) . ".",
                    ['url' => "/admin/schemes/{$scheme->id}",
                     'related_type' => 'scheme',
                     'related_id'   => $scheme->id]
                );
            }
        }
    }
}
