# Journal des versions de LemonOups

Ce fichier alimente l'onglet « Fichier ChangeLog » de la fiche du module dans
Dolibarr (Configuration → Modules → picto information).

## 2.1.0 (décembre 2026)

**Le montant de la facture ne change plus.** L'avoir est imputé en déduction
du reste à payer, comme le fait Dolibarr avec « Crédits disponibles » sur une
facture validée. Les versions précédentes ajoutaient une ligne de remise dans
la facture, dont le total passait à zéro.

**L'opération s'arrête si l'avoir ne correspond pas exactement à la facture**,
par exemple quand un autre module recalcule les prix des lignes à leur
création. Rien n'est enregistré et un message l'explique. Auparavant, l'avoir
pouvait être émis avec un montant différent et la facture rester à moitié
soldée.

**Les mises à jour s'annoncent depuis hellolemon.fr.** La page de configuration
et la liste des modules de Dolibarr signalent une nouvelle version, avec un lien
vers la page de téléchargement.

**Le bouton fonctionne aussi quand Dolibarr est réglé pour renouveler son jeton
de sécurité à chaque page** : l'opération était refusée avec une erreur de
jeton.

Le nom et la description du module s'affichent traduits dans la liste des
modules.

## 2.0.0 (mai 2026)

Nouveau numéro de module, 210006, dans la plage réservée à Lemon.

## 0.3.0 (avril 2026)

Premières versions : le bouton « Émettre un avoir et solder » sur la fiche
d'une facture client validée sans aucun paiement. Un clic crée l'avoir avec les
mêmes lignes, le valide, le convertit en crédit et l'impute sur la facture, qui
passe en « Payée ». Si une étape échoue, rien n'est enregistré.
