# app/services/

Vide pour l'instant. Réservé aux actions qui touchent PLUSIEURS tables à la fois et
doivent réussir ou échouer ensemble (une transaction SQL).

- **On y met** : des classes `XxxService` utilisées uniquement quand un contrôleur a
  besoin d'appeler plusieurs modèles dans une même opération tout-ou-rien (ex. : créer un
  lieu ET ses photos ET ses étiquettes en une fois).
- **On n'y met jamais** : une action qui ne touche qu'une seule table — dans ce cas, le
  contrôleur appelle directement le modèle, pas besoin de service.

Pas d'exemple pour l'instant : la FAQ ne touche qu'une table, elle n'a donc pas besoin de
service. Demande au lead avant de créer le premier service.
