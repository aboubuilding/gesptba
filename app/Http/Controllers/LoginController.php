<?php

namespace App\Http\Controllers;

use App\Models\Projet;
use App\Types\TypeStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\Utilisateur;
use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\ProjetRepositoryInterface; // <-- corrigé

class LoginController extends Controller
{
    protected ProjetRepositoryInterface $projetRepository;

    public function __construct(ProjetRepositoryInterface $projetRepository)
    {
        $this->projetRepository = $projetRepository;
    }

    // Affiche le formulaire de connexion
    public function showLoginForm()
    {
        $projets = Projet::where('etat', TypeStatus::ACTIF)->get();
        return view('login.page', compact('projets'));
    }

    // Affiche le formulaire d'inscription
    public function showRegisterForm()
    {
        return view('login.page_register');
    }

    // Traitement de l'inscription / connexion
    public function register(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'mot_passe' => 'required|string',
        ]);

        $utilisateur = Utilisateur::where('login', $credentials['login'])
            ->orWhere('email', $credentials['login'])
            ->where('etat', 1)
            ->first();

        if (!$utilisateur || !Hash::check($credentials['mot_passe'], $utilisateur->mot_passe)) {
            return back()->withErrors(['login' => 'Identifiants invalides.'])->withInput();
        }

        // Stockage manuel en session
        Session::put('LoginUser', [
            'id'   => $utilisateur->id,
            'nom'  => $utilisateur->nom,
            'role' => $utilisateur->role,
        ]);

        return redirect()->intended('dashboard')->with('success', 'Connexion réussie.');
    }

    // Déconnexion
    public function logout()
    {
        Session::flush();
        return redirect()->route('admin_login')->with('success', 'Déconnexion réussie.');
    }


}
