<?php

namespace App\Service;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\String\Slugger\SluggerInterface;

class FileUploader
{
    public function __construct(
        
        #[Autowire('%kernel.project_dir%/public/uploads')]
        private string $dossierUploads,
        
        private SluggerInterface $slugger
    ) {
    }

   
    public function upload(UploadedFile $fichier, string $dossier): string
    {
        $nomOriginal = pathinfo($fichier->getClientOriginalName(), PATHINFO_FILENAME);
        $nomPropre = $this->slugger->slug($nomOriginal)->lower();

        $nouveauNom = $nomPropre . '-' . uniqid() . '.' . $fichier->guessExtension();

        $fichier->move($this->dossierUploads . '/' . $dossier, $nouveauNom);

        return $nouveauNom;
    }

    
    public function supprimer(?string $nomFichier, string $dossier): void
    {
        if (!$nomFichier) {
            return;
        }

        $chemin = $this->dossierUploads . '/' . $dossier . '/' . $nomFichier;

        if (file_exists($chemin)) {
            unlink($chemin);
        }
    }
}