<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KepalaKeluarga;
use App\Http\Resources\KepalaKeluargaResource;
use App\Http\Requests\StoreKepalaKeluargaRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class KepalaKeluargaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $kepala = KepalaKeluarga::with('anggota')->get();

        return response()->json([
            'success' => true,
            'message' => 'Data ditampilkan',
            'data' => KepalaKeluargaResource::collection($kepala)
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreKepalaKeluargaRequest $request)
    {
        //
        $validated = $request->validated();

        $kepalaKeluarga = DB::transaction(function () use ($validated) {
            $kepala = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password'])
            ]);

            $kepalaKeluarga = $kepala->kepalakeluarga()->create([
                'no_kk' => $validated['password'],
                'nama_kepala' => $validated['name'],
                'alamat' => $validated['alamat'],
                'no_hp' => $validated['no_hp'],
                // 'user_id' => Auth::user()->id
            ]);

            return $kepalaKeluarga;
        });


        // 01MAMJEKR0B9DWCQ2KMP
        // 010053
        return response()->json([
            'success' => true,
            'message' => 'Data telah berhasil ditambahkan',
            'data' => new KepalaKeluargaResource($kepalaKeluarga)
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //

        $kepala = KepalaKeluarga::findOrFail($id);
        Gate::authorize('view', $kepala);
        $kepala->load('anggota');

        return response()->json([
            'success' => true,
            'message' => 'Data ditampilan',
            'data' => new KepalaKeluargaResource($kepala)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreKepalaKeluargaRequest $request, string $id)
    {
        //
        $kepala = KepalaKeluarga::findOrFail($id);
        Gate::authorize('update', $kepala);
        $validated = $request->validated();

        $kepala->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data Berhasil Diupdate',
            'data' => new KepalaKeluargaResource($kepala)
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $kepala = KepalaKeluarga::findOrFail($id);
        $kepala->delete();

        return response()->json([
            'success' => true,
            'message' => 'data berhasil dihapus',
            'data' => null
        ]);
    }
}
