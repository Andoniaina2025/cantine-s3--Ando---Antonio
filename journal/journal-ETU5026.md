# Journal de travail : ETU5026

> **Exemple fictif**, rempli pour montrer le niveau attendu. Les noms, les numéros et les hash sont inventés.

- **Nom et prénom** : ANDRIANJATOVO Tolojanahary Andoniaina
- **Numéro d'étudiant** : ETU5026
- **Rôle dans le binôme** : A
- **Dépôt** :  https://github.com/Andoniaina2025/-Tsara-Sakafo-20261812
- **Binôme** : RAFANOMEZANTSOA Antonio Cyprien (ETU4966)

## Journal des tâches

| Date             | Tâche                                 | Hash du commit | Jeux d'essai vérifiés (numéros)                              | Relecture croisée (qui a relu, remarque)                  |
| ---------------- | ------------------------------------- | -------------- | ------------------------------------------------------------ | --------------------------------------------------------- |
| 2026-12-18 13:30 | Dépôt public créé                     | f735cbd60      | Page affichée                                                | Antonio a cloné et on a regardé ce qu'il y a dans la page |
| 2026-12-18 14:25 | R2                                    | 97f12b3        | Page affichée, teste non réussi                              | J'ai vérifié                                              |
| 2026-12-18 14:25 | R3                                    | 388b1f9        | Page affichée, teste non réussi                              | J'ai vérifié                                              |
| 2026-12-18 14:45 | Insert pour tester si R2 et R3 marche | b25d0f6        | Page affichée, teste réussi mais non enregistré dans la base | Moi et Antonio, nous avons vérifié ensemble               |
| 2026-12-18 15:27 | Modifiaction codes dans index.php     | 78b7cd5        | Page affichée, teste réussi mais enregistré dans la base     | J'ai vérifié                                              |
| 2026-12-18 15:59 | Proposition code pour la règle R4     | f57d2e6        | Pas d'éssai,  j'ai juste donné une proposition               | Antonio et Ando                                           |
| 2026-12-18 15:59 | Note niveau1                          | 1b7e5de        | J'ai fait tous les essai avant de commiter                   | Antonio et Ando                                           |







## Difficultés rencontrées

* **Sujet mal compris.** Je n'avais pas bien compris l'énoncé et j'ai codé à ma façon, ce qui était faux (par exemple pour R2, je pensais que la durée se calculait avec la simple différence entre les deux dates, alors que le premier et le dernier jour sont compris : du 2026-04-27 au 2026-05-01, l'écart est de 4 mais la durée est de 5 jours).

* **Date inexistante.** `DateTime::createFromFormat` accepte `2026-02-30` et la transforme en 2 mars. Solution : reformater la date obtenue avec `format('Y-m-d')` et la comparer au texte saisi.

* **Date du jour**. Le code ne doit pas lire l'horloge du serveur, sinon les jeux d'essai du 2 mars donnent des résultats faux. Solution : lire le champ `date_jour` du formulaire pour R3 et pour `date_reservation`.

* **Disponibilité (R4).** Les réservations annulées ne doivent pas compter. Solution : mettre `statut = 'confirmee'` dans la requête `SUM(couverts)` et contrôler chaque jour de la période, pas seulement le premier.


## Apprentissages

Les cas limites : 5 jours accepté et 6 refusé, début à exactement 2 jours après la date du jour, 110 + 10 = 120 couverts accepté et 121 refusé, trouvent des erreurs qu'un cas « normal » ne montre jamais. J'ai aussi compris que les champs de dates sont en texte libre, donc le serveur doit les contrôler lui-même, et que l'ordre des règles évite de calculer avec des données déjà fausses : on ne peut pas calculer la durée ou le délai avec une date qui n'existe pas.

Quand je ne comprends pas quelque chose, il faut demander à mon binôme, car c'est un travail en binôme et pas individuel.