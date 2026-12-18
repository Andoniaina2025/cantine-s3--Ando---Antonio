# NOTES du binôme

## Le binôme

|            | Nom et prénom                   | Numéro d'étudiant | Identifiant GitHub ou GitLab |
| ---------- | ------------------------------- | ----------------- | ---------------------------- |
| Étudiant A | ANDRIAINJATOVO                  | ETU5026           | Andoniaina2025               |
| Étudiant B | RAFANOMEZANTSOA Antonio Cyprien | ETU4966           | NoSYSTE-m                    |

Adresse du dépôt public : https://github.com/Andoniaina2025/cantine-s3--Ando---Antonio

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

(Écrivez ici les choix du binôme : où se trouve chaque règle, pourquoi, les difficultés.)

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur peuvent être contournés par n'importe qui, et ici les champs sont en texte libre. Le serveur ne doit pas faire confiance à ce qu'il reçoit : c'est notre code PHP qui contrôle chaque saisie.

2. Elle est appliquée dans la requête de R4, avec `statut = 'confirmee'` dans le WHERE. Si on l'oubliait, Mme Hanta verrait des jours « complets » alors que des places sont libres, et des demandes seraient refusées à tort.

3. Avec un ordre fixe, une même saisie donne toujours le même message, et on ne calcule pas avec des données déjà fausses. Exemple : du 2026-03-03 au 2026-03-08 (date du jour 2026-03-02) viole R2 (6 jours) et R3 (début trop proche) ; seul R2 s'affiche, car il est contrôlé avant R3.

### Niveau 2

1.  
2. 
3. 


