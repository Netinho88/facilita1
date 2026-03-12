<?php

namespace App\Http\Controllers\Admin\FacilitaVida;

use App\Http\Controllers\Controller;
use App\Models\FacilitaVida\AdminActionLog;
use App\Models\FacilitaVida\Hospital;
use App\Models\FacilitaVida\HospitalActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAuditController extends Controller
{
    public function index(Request $request): View
    {
        $query = AdminActionLog::query()->with('admin:id,name,email')->latest();

        if ($request->filled('data_inicio')) {
            $query->whereDate('created_at', '>=', $request->string('data_inicio')->toString());
        }
        if ($request->filled('data_fim')) {
            $query->whereDate('created_at', '<=', $request->string('data_fim')->toString());
        }
        if ($request->filled('tipo_acao')) {
            $query->where('acao', $request->string('tipo_acao')->toString());
        }
        if ($request->filled('hospital_id')) {
            $hospitalId = (int) $request->input('hospital_id');
            $query->where(function ($q) use ($hospitalId) {
                $q->where(function ($q2) use ($hospitalId) {
                    $q2->where('entidade', 'hospital')->where('entidade_id', $hospitalId);
                })->orWhereRaw("JSON_EXTRACT(meta, '$.hospital_id') = ?", [$hospitalId]);
            });
        }

        $hospitalLogs = HospitalActivityLog::query()
            ->with(['hospital:id,nome_oficial,provincia', 'relatedUser:id,name,email'])
            ->latest();

        if ($request->filled('data_inicio')) {
            $hospitalLogs->whereDate('created_at', '>=', $request->string('data_inicio')->toString());
        }
        if ($request->filled('data_fim')) {
            $hospitalLogs->whereDate('created_at', '<=', $request->string('data_fim')->toString());
        }
        if ($request->filled('tipo_acao')) {
            $hospitalLogs->where('acao', 'like', '%'.$request->string('tipo_acao')->toString().'%');
        }
        if ($request->filled('hospital_id')) {
            $hospitalLogs->where('hospital_id', (int) $request->input('hospital_id'));
        }

        return view('admin.facilita-vida.audit', [
            'logs' => $query->paginate(30)->withQueryString(),
            'hospitalLogs' => $hospitalLogs->limit(200)->get(),
            'hospitals' => Hospital::query()->orderBy('nome_oficial')->get(['id', 'nome_oficial', 'provincia']),
        ]);
    }
}
