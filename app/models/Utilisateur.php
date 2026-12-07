<?php

declare(strict_types=1);

namespace app\models;

use flight\database\PdoWrapper;

class Utilisateur
{
    public function __construct(private PdoWrapper $db)
    {
    }

    public function findByEmail(string $email): ?array
    {
        $row = $this->db->fetchRow('SELECT * FROM utilisateur WHERE email = ?', [$email]);

        return count($row) > 0 ? $row->getData() : null;
    }

    public function emailExists(string $email): bool
    {
        return $this->findByEmail($email) !== null;
    }

    public function create(string $nom, string $prenom, string $email, string $motDePasse): int
    {
        $this->db->runQuery(
            'INSERT INTO utilisateur (nom, prenom, email, mot_de_passe) VALUES (?, ?, ?, ?)',
            [$nom, $prenom, $email, password_hash($motDePasse, PASSWORD_DEFAULT)]
        );

        return (int) $this->db->lastInsertId();
    }

    public function updatePasswordHash(int $id, string $hash): void
    {
        $this->db->runQuery('UPDATE utilisateur SET mot_de_passe = ? WHERE id_utilisateur = ?', [$hash, $id]);
    }
}
