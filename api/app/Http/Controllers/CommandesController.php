<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commande;
use App\Models\Client;

class CommandesController extends Controller
{
    function ajouterCommande(Request $request){
        $commande = new Commande();
        $commande->id_client = $request->input('idClient');
        $commande->id_produit = $request->input('idProduit');
        $commande->quantite = $request->input('quantite');
        $commande->date = now();
        $commande->save();
        return response()->json($commande);
    }

    function commandesClient($idClient){
        return response()->json(Commande::where('id_client', $idClient)->with('produit')->get());
    }

    function supprimerCommande($idCommande){
        return Commande::destroy($idCommande);
    }
}
