<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Services avec routes corrigées
        $services = [
            [
                'title' => 'Études & Conseil',
                'image' => 'img/Photo signée Ngozi Ejionueme sur Unsplash.jpg',
                'description' => 'Expertise en études techniques et conseils stratégiques pour vos projets.',
                'route' => 'services.etudes'
            ],
            [
                'title' => 'Génie Rural & BTP',
                'image' => 'img/service-2.jpg',
                'description' => 'Réalisation de projets d\'infrastructure et d\'aménagement rural.',
                'route' => 'services.genie'
            ],
            [
                'title' => 'Audits & Gestion',
                'image' => 'img/Boost Your Credit Score with These Simple Tips! 📈✨.jpg',
                'description' => 'Audits financiers, organisationnels et gestion de projets.',
                'route' => 'services.audits'
            ],
            [
                'title' => 'Formations & Communications',
                'image' => 'img/Make Your Own _ (1).jpg',
                'description' => 'Formations professionnelles adaptées à vos besoins.',
                'route' => 'services.formations'
            ],
            [
                'title' => 'Assistance Administrative & GRH',
                'image' => 'img/10 Creative Ways to Stay in Touch with Friends- No Matter How Busy Life Gets.jpg',
                'description' => 'Support en gestion des ressources humaines et administrative.',
                'route' => 'services.administratif'
            ],
            [
                'title' => 'Systèmes Informatiques',
                'image' => 'img/Internet Slow_ Here’s How to Troubleshoot Your Router.jpg',
                'description' => 'Solutions informatiques et réseaux télécom.',
                'route' => 'services.informatique'
            ]
        ];

        // Actualités
        $actualites = [
            [
                'id' => 1,
                'title' => 'Nouvelle Formation en Gestion de Projets',
                'image' => 'img/blog-1.jpg',
                'author' => 'SISTI Formation',
                'date' => '15 Mars 2024',
                'excerpt' => 'Découvrez notre nouvelle formation certifiante en gestion de projets.',
                'link' => route('formation') // Utilisation correcte de la route
            ],
            [
                'id' => 2,
                'title' => 'Projet d\'Irrigation au Bénin',
                'image' => 'img/blog-2.jpg',
                'author' => 'Équipe Génie Rural',
                'date' => '10 Mars 2024',
                'excerpt' => 'Mise en service d\'un projet d\'irrigation dans la région de l\'Atacora.',
                'link' => route('actualites')
            ],
            [
                'id' => 3,
                'title' => 'Séminaire sur les Nouvelles Technologies',
                'image' => 'img/blog-3.jpg',
                'author' => 'Département IT',
                'date' => '5 Mars 2024',
                'excerpt' => 'Séminaire gratuit sur les dernières innovations technologiques.',
                'link' => route('services.informatique')
            ]
        ];

        return view('home', compact('services', 'actualites'));
    }
}
