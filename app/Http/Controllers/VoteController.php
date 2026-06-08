<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vote;
use App\Models\Candidate;

class VoteController extends Controller
{
    public function store(Request $request)
    {
        try {

            $userId = 1;

            // cek user sudah voting atau belum
            $cek = Vote::where('user_id', $userId)->first();

            if ($cek) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah voting'
                ]);
            }

            // simpan vote
            Vote::create([
                'user_id' => $userId,
                'candidate_id' => $request->candidate_id
            ]);

            // tambah jumlah suara kandidat
            $candidate = Candidate::find($request->candidate_id);

            if ($candidate) {
                $candidate->increment('jumlah_suara');
            }

            return response()->json([
                'success' => true,
                'message' => 'Voting berhasil'
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}