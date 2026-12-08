<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Commande;
use App\Models\Client;

class CommandesController extends Controller
{
    function ajouterCommande(Request $request){
        $idClient = request->idClient;
        $idProduit = request->idProduit;
        $commande = new Commande();
        $commande->idClient = $idClient;
        $commande->idProduit = $idProduit;
        $commande->quantite = request->quantite;
        $commande->date = now();
        $commande->save();
        return response()->json($commande);
    }

    function commandesClient($idClient){
        return response()->json(Commande::where('idClient', $idClient)->with('produit')->get());
    }

    function supprimerCommande($idCommande){
        return Commande::destroy($idCommande);
    }
}
