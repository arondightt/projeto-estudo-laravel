<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;

use function Psy\debug;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::all();
        return view('client.index', compact('clients'));
    }

    // public function create()
    // {
    //     return view('client.create');
    // }

    public function show($id)
    {
        $client = Client::findOrFail($id);
        return response()->json($client);
    }

    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);
        $client->update($request->all());
        return response()->json($client);
    }

    // public function destroy($id)
    // {
    //     $client = Client::findOrFail($id);
    //     $client->delete();
    //     return response()->json(null, 204);
    // }

    public function store(Request $request)
    {
        $client = Client::create($request->all());
        return response()->json($client, 201);
    }

}
