ARCHITECTURE GLOBALE (MVC + Services)
         Navigateur
             │
             ▼
         HTTP Request
             │
             ▼
         Controller
             │
      ┌──────┴────────┐
      ▼               ▼
 Service (Handler)   Form
      │               │
      ▼               ▼
 Factory          Validation + CSRF
      │               │
      ▼               ▼
 DTO Objects       $form->getData()
      │
      ▼
 Twig Template
      │
      ▼
 HTTP Response


TP 001 — Routing + Twig + MVC

    URL → Route → Controller → Twig → HTML
        Exemple :
    /catalog/introduction-a-la-programmation
            │
            ▼
    CatalogController::show()
            │
            ▼
    DefaultCourseHandler
            │
            ▼
    Course DTO
            │
            ▼
    catalog/show.html.twig


TP 002 — Service + Factory

    Avant (mauvais)
        Controller
         ├── findAll()
         ├── findSimilarCourses()
         └── loadCourse()
    Après (propre)
        Controller
            │
            ▼
        DefaultCourseHandler
            │
            ▼
        DefaultCourseFactory
            │
            ▼
        Course DTO

Diagramme réel :

    CatalogController
            │
            ▼ (Dependency Injection)
    DefaultCourseHandler
            │
            ▼ (Injection)
    DefaultCourseFactory
            │
            ▼
        Course
        Author
        Category


TP 003 — Form Lifecycle

        User submits form
                │
                ▼
        SubscribeController
                │
                ▼
        $form = createForm()
                │
                ▼
        $form->handleRequest()
                │
                ▼
        isSubmitted() ?
                │
                ▼
        isValid() ?
                │
                ▼
        $form->getData()
                │
                ▼
            Response

FORM GLOBAL AVEC render(controller())

    layout.html.twig
            │
            ▼
    render(controller(SubscribeController::showForm))
            │
            ▼
    FormView injected in every page


-> SOLID respecté

Principe	                            |    Où ?
----------------------------------------|------------------------------
S (Single Responsibility)	            | Handler
O (Open/Closed)	                        | Interface
L (Liskov Substitution Principle)       | Interface
I (Interface Segregation Principle)     | SimilarCourseProviderInterface
D (Dependency Inversion Principle)	    | Injection de dépendance

--------------------------------------------------------------------------------------------------------------------------------------------------------------
--------------------GPT RESUME ------------------

📘 TP 001 — Twig + Routing + MVC
🎯 Objectif

Créer un site e-learning statique avec :

Layout principal

Catalogue

Page détail

Routing dynamique

🧱 1️⃣ Architecture MVC
Élément	Rôle
Controller	Gère la requête
Template (Twig)	Affiche les données
Service / DTO	Logique métier / données
🧭 2️⃣ Routing avec Attributes
#[Route('/catalog', name: 'app_catalog_')]


👉 Préfixe toutes les routes du controller.

#[Route('/{slug}', name: 'view')]


Route finale :

app_catalog_view

🔗 3️⃣ Génération d’URL
Fonction	Résultat
path()	URL relative
url()	URL absolue
{{ path('app_catalog_view', { slug: slug }) }}

🔁 4️⃣ render(controller())

Permet d’appeler un controller depuis Twig :

{{ render(controller('App\\Controller\\CatalogController::similarCourses')) }}


⚠️ Cela déclenche une sous-requête interne.

🎨 5️⃣ Twig

{{ }} = afficher

{% %} = logique

{% extends %} = héritage

{% include %} = partiel

🧠 Ce que tu dois retenir TP 001

Héritage Twig

Routing dynamique

Slug

404 avec createNotFoundException()

render(controller())

📘 TP 002 — Services + Autowiring + Factory
🎯 Objectif

Séparer la logique métier du contrôleur.

🧠 1️⃣ Service = Objet métier

Avant :

Controller faisait tout


Après :

Controller → Handler → Factory

🔥 2️⃣ Autowiring

Dans services.yaml :

_defaults:
    autowire: true


Symfony injecte automatiquement :

public function __construct(DefaultCourseHandler $handler)

📦 3️⃣ Handler

Responsable de :

fetchAllCourses()

getCourseBySlug()

findSimilarCourses()

Respecte le principe :

S → Single Responsibility

🏭 4️⃣ Factory Pattern

Créer les objets Course via :

$factory->create($data)


Permet de centraliser la création des objets.

🔌 5️⃣ Interface
interface SimilarCourseProviderInterface


Pourquoi ?

Parce que la logique de similarité peut changer.

Interface = comportement
Abstract class = structure commune

🧠 Ce que tu dois retenir TP 002

Injection de dépendances

Service Container

Autowiring

Factory pattern

Interface vs Abstract

Respect SOLID

📘 TP 003 — Formulaires Symfony
🎯 Objectif

Utiliser le composant Form proprement.

🧾 1️⃣ Form Type
class SubscribeType extends AbstractType


Méthodes importantes :

buildForm()

configureOptions()

getBlockPrefix()

🔐 2️⃣ CSRF Protection

Activée par défaut.

Token généré automatiquement :

'_token_' => ...

🧠 3️⃣ Cycle d’un Form
$form = $this->createForm(...)
$form->handleRequest($request)

if ($form->isSubmitted() && $form->isValid())

🎨 4️⃣ Twig Form
{{ form_start(form) }}
{{ form_widget(form.email) }}
{{ form_end(form) }}

🔄 5️⃣ render(controller()) pour global form

Permet d’afficher le form dans layout :

{{ render(controller('SubscribeController::showForm')) }}

📥 6️⃣ getData() vs getPayload()
Méthode	Utilisation
getPayload()	Données HTTP brutes
getData()	Données validées
🧠 7️⃣ getBlockPrefix()

Permet de supprimer :

subscribe[email]


pour obtenir :

email

🧠 Ce que tu dois retenir TP 003

createForm()

handleRequest()

isSubmitted()

isValid()

CSRF

Form rendering

Action personnalisée

Global form via render(controller())

