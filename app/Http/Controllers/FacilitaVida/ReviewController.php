<?php

namespace App\Http\Controllers\FacilitaVida;

use App\Http\Controllers\Controller;
use App\Models\FacilitaVida\Appointment;
use App\Models\FacilitaVida\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Appointment $appointment)
    {
        abort_unless($appointment->user_id === $request->user()->id, 403);
        abort_unless($appointment->status === 'concluido', 422, 'Avaliacao disponivel apenas apos consulta concluida.');

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comentario' => ['nullable', 'string', 'max:2000'],
        ]);

        Review::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'hospital_id' => $appointment->hospital_id,
                'specialist_id' => $appointment->specialist_id,
            ],
            $validated
        );

        return back()->with('status', 'Avaliacao enviada com sucesso.');
    }
}
