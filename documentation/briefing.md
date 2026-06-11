# TEST CASE: Automatische personeelsplanning #

Een uitzendbureau in de uitvaartbranche heeft gevraagd om een automatische personeelsplanning te ontwikkelen.
Dit bedrijf biedt *dragers* aan voor uitvaarten. Deze test case is gebaseerd op een abstracte benadering van
de praktijksituatie.

## Doelstelling ##

1. Een zo volledig mogelijke invulling van de diensten, waarbij rekening gehouden wordt met de criteria.
2. Een efficiënt proces, waardoor de wachttijd en load op de (uiteindelijke) database beperkt kan worden.

## Criteria ##

Bij het inplannen van medewerkers (dragers) moet rekening gehouden worden met de volgende criteria.

1. Op ieder dienst kunnen alleen medewerkers ingezet worden die beschikbaarheid hebben opgegeven voor de
   betreffende dag en tijd van de dienst (beschikbaarheid moet minimaal net zo ruim zijn als de dienst).
2. Iedere dienst moet minimaal 1 medewerker hebben met een rijbewijs (B).
3. Bij schouderen (bearers_shoulder: true) zijn minimaal 6 personen vereist (3 rijen van 2) en dient rekening
   gehouden te worden met de lengte (height) van de drager. Het verschil in lengte binnen iedere rij tussen
   links en rechts is max 3cm. Het verschil tussen iedere opvolgende rij is max 5cm (tussen de langste en
   kortste personen).
4. In sommige gevallen worden dragers van een specifiek geslacht gevraagd (gender_preference). Hier dient
   rekening mee gehouden te worden. Bij ontbreken van dit criterium kan het genegeerd worden.
5. De gemiddelde ervaring (experience) moet minimaal 50 zijn binnen de ploeg dragers. Het heeft de voorkeur
   om iemand met erg weinig ervaring te combineren met iemand met veel ervaring (meer dan 200).
6. Medewerkers kunnen alleen ingezet worden op de vestiging (location_id) waar ze beschikbaarheid hebben
   opgegeven. In de dienst komt dit location_id veld ook terug.
7. Alleen medewerkers die beschikbaarheid hebben opgegeven voor de betreffende dag en tijd van de dienst
   (beschikbaarheid moet minimaal net zo ruim zijn als de dienst) kunnen ingezet worden voor de dienst.

## Opmerkingen ##

1. Beargumenteer zoveel mogelijk de overwegingen die je hebt gemaakt en neem ons mee in je proces.
2. Het is goed mogelijk dat de planning met de meegeleverde data sets niet volgens alle criteria rond gemaakt
   kan worden. Belangrijk is om in dat geval zo veel mogelijk diensten wel te kunnen vervullen.

## Resultaat ##

De focus van deze opdracht is het oplossend vermogen van een dergelijk vraagstuk toetsen en onze aandacht gaat
dan ook voornamelijk uit naar het algoritme en de keuzes die daar in gemaakt zijn.

De output zou een overzicht van de diensten moeten zijn met per dienst de geselecteerde werknemers en hun
profielkenmerken, zoals deze te vinden zijn in de dataset.

## Data sets ##

employees.json
> overzicht van medewerkers met profielgegevens.

employee_availability.json
> de beschikbaarheidsdata van de medewerkers. employee_id kan gekoppeld worden aan de id in employees.json.

tickets.json
> de diensten die ingepland moeten worden met de criteria van de dienst.
