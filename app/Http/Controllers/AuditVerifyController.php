<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;

class AuditVerifyController extends Controller
{
    public function __invoke(): RedirectResponse
    {
        $result = AuditLog::verifyChain();

        if ($result['ok']) {
            $message = "Integritas log terjaga: {$result['checked']} catatan terverifikasi, rantai hash utuh.";

            if ($result['legacy'] > 0) {
                $message .= " ({$result['legacy']} catatan lama dari sebelum fitur ini tidak ikut diperiksa.)";
            }

            return redirect()->route('admin.audit-log.index')->with('success', $message);
        }

        return redirect()->route('admin.audit-log.index')->with(
            'error',
            "Integritas log RUSAK pada catatan #{$result['broken_at']}. {$result['reason']}"
        );
    }
}