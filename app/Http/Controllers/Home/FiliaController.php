<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\Filia;
use Illuminate\Http\Request;

class FiliaController extends Controller
{
    private $filia;
    public function __construct(Filia $filia)
    {
        $this->filia = $filia;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'date' => 'required',
            'tel' => 'required',
            'cep' => 'required',
        ]);
        $this->filia->name = $request->name;
        $this->filia->date = $request->date;
        $this->filia->tel = $request->tel;
        $this->filia->cep = $request->cep;
        $this->filia->save();
        return redirect()->back()->with('msg', 'Dados para filia-se recebido com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
