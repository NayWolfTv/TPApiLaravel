// Ce qui sert à plusieurs pages de la boutique

// L'adresse de l'API : le seul endroit à changer si elle déménage
export const API = "http://localhost:8000/api";
export function prixTTC(produit){return (produit.prix * (1 + produit.tva / 100)).toFixed(2);}

export function lireIdClient() {
  return Number(localStorage.getItem("idClient") ?? 1);
}

export function enregistrerIdClient(id) {
  localStorage.setItem("idClient", id);
}