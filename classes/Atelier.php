<?php
/*
 * Classe métier Atelier.
 *
 * Règle de gestion encapsulée : le nombre d'inscrits d'un atelier reste
 * toujours compris entre 0 et la capacité de l'atelier.
 */
class Atelier
{
    private $id;
    private $titre;
    private $animateur;
    private $capacite;
    private $inscrits;

    public function __construct($id, $titre, $animateur, $capacite, $inscrits = 0)
    {
        $this->id        = $id;
        $this->titre     = $titre;
        $this->animateur = $animateur;
        $this->capacite  = $capacite;
        $this->inscrits  = $inscrits;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getTitre()
    {
        return $this->titre;
    }

    public function getAnimateur()
    {
        return $this->animateur;
    }

    public function getCapacite()
    {
        return $this->capacite;
    }

    public function getInscrits()
    {
        return $this->inscrits;
    }

    public function getPlacesRestantes()
    {
        return $this->capacite - $this->inscrits;
    }

    public function estComplet()
    {
        return $this->inscrits >= $this->capacite;
    }

    public function inscrire()
    {
        if ($this->estComplet()) {
            return false;
        }
        $this->inscrits++;
        return true;
    }

    public function desinscrire()
    {
        if ($this->inscrits <= 0) {
            return false;
        }
        $this->inscrits--;
        return true;
    }
}
