<?php
declare(strict_types=1);

function get_services_data(): array {
    return json_decode(<<<'JSON'
[
  {
    "pest_id": "punaises-de-lit",
    "slugs": {
      "fr": "sos-punaise-de-lit",
      "en": "sos-bed-bugs"
    },
    "name": {
      "fr": "Punaise de lit",
      "en": "Bed bugs"
    },
    "intro": {
      "fr": "Les traces sur le matelas, les coutures et le sommier permettent de guider une inspection. Indiquez les pièces concernées et la date des premières observations.",
      "en": "Marks on mattresses, seams and bed frames help guide an inspection. Tell us which rooms are affected and when you first noticed signs."
    },
    "method": {
      "fr": "Le diagnostic détermine les refuges à traiter, la préparation du linge et la nécessité de visites de contrôle. Le devis précise la méthode retenue et le suivi proposé.",
      "en": "The assessment identifies hiding places, laundry preparation and any follow-up visits. Your quote sets out the selected treatment and monitoring plan."
    }
  },
  {
    "pest_id": "cafards-blattes",
    "slugs": {
      "fr": "sos-cafard",
      "en": "sos-cockroaches"
    },
    "name": {
      "fr": "Cafard et blatte",
      "en": "Cockroaches"
    },
    "intro": {
      "fr": "Cuisine, arrière des appareils et points d’eau sont les zones à décrire lors de votre demande. Précisez si le local est un logement ou un commerce alimentaire.",
      "en": "Describe activity in kitchens, behind appliances and near water sources. Specify whether the premises are residential or a food business."
    },
    "method": {
      "fr": "L’inspection recherche les refuges et les sources de nourriture. Un traitement ciblé, des mesures d’hygiène et un suivi sont définis selon les lieux.",
      "en": "Inspection looks for hiding places and food sources. Targeted treatment, hygiene measures and monitoring are tailored to the premises."
    },
    "aliases": [
      "/sos-blatte"
    ]
  },
  {
    "pest_id": "souris-rats",
    "slugs": {
      "fr": "sos-rat",
      "en": "sos-rats"
    },
    "name": {
      "fr": "Rat",
      "en": "Rats"
    },
    "intro": {
      "fr": "Des traces de passage, des déjections ou des dégâts dans les réserves peuvent orienter le diagnostic. Signalez les caves, locaux à déchets et accès extérieurs concernés.",
      "en": "Tracks, droppings or damage in storage areas help guide the assessment. Mention affected basements, waste areas and outdoor access points."
    },
    "method": {
      "fr": "La dératisation associe une recherche des accès, des dispositifs adaptés aux lieux et des recommandations de protection des réserves. Les contrôles sont précisés au devis.",
      "en": "Rat control combines access-point inspection, devices suited to the site and recommendations for protecting stored goods. Monitoring is specified in the quote."
    }
  },
  {
    "pest_id": "souris-rats",
    "slugs": {
      "fr": "sos-souris",
      "en": "sos-mice"
    },
    "name": {
      "fr": "Souris",
      "en": "Mice"
    },
    "intro": {
      "fr": "Les bruits dans les cloisons et les emballages rongés aident à localiser l’activité. Précisez les pièces et les placards concernés.",
      "en": "Noises in walls and gnawed packaging help locate activity. Identify the affected rooms and cupboards."
    },
    "method": {
      "fr": "L’intervention recherche les petits passages autour des conduites et plinthes. Le technicien adapte le piégeage et les mesures de fermeture des accès au logement.",
      "en": "The visit checks small openings around pipes and skirting boards. Trapping and entry-point proofing are adapted to the property."
    }
  },
  {
    "pest_id": "fourmis",
    "slugs": {
      "fr": "sos-fourmi",
      "en": "sos-ants"
    },
    "name": {
      "fr": "Fourmi",
      "en": "Ants"
    },
    "intro": {
      "fr": "Observez le trajet des fourmis et les points d’entrée sans disperser la colonie. Indiquez si l’activité concerne la cuisine, la terrasse ou des éléments en bois.",
      "en": "Observe ant trails and entry points without scattering the colony. Tell us whether activity affects kitchens, patios or wooden structures."
    },
    "method": {
      "fr": "L’identification et la localisation des trajets guident le choix du traitement. Le plan prévoit aussi la réduction des sources alimentaires et le contrôle de l’activité.",
      "en": "Identification and trail mapping guide treatment selection. The plan also addresses food sources and activity monitoring."
    }
  },
  {
    "pest_id": "guepes-frelons",
    "slugs": {
      "fr": "sos-guepe",
      "en": "sos-wasps"
    },
    "name": {
      "fr": "Guêpe",
      "en": "Wasps"
    },
    "intro": {
      "fr": "Un va-et-vient sous une toiture ou près d’un volet peut signaler un nid. Décrivez son emplacement à distance, sans tenter de le décrocher.",
      "en": "Repeated activity beneath a roof or near shutters may indicate a nest. Describe its position from a distance without trying to remove it."
    },
    "method": {
      "fr": "L’accès, la hauteur et la proximité des occupants déterminent les moyens nécessaires. La méthode et les précautions autour de la zone sont expliquées avant intervention.",
      "en": "Access, height and proximity to occupants determine the equipment needed. The method and precautions around the area are explained before work begins."
    }
  },
  {
    "pest_id": "guepes-frelons",
    "slugs": {
      "fr": "sos-frelon",
      "en": "sos-hornets"
    },
    "name": {
      "fr": "Frelon",
      "en": "Hornets"
    },
    "intro": {
      "fr": "Précisez où se situe le nid et si des passages fréquentés sont proches. Une photo prise à distance peut aider à préparer l’évaluation.",
      "en": "Tell us where the nest is located and whether busy walkways are nearby. A photograph taken from a distance can help prepare the assessment."
    },
    "method": {
      "fr": "Le technicien confirme le type de nid et ses conditions d’accès. L’intervention est organisée en fonction de la hauteur, du support et de l’environnement immédiat.",
      "en": "The technician checks the nest type and access conditions. Work is planned around its height, supporting structure and immediate surroundings."
    }
  },
  {
    "pest_id": "guepes-frelons",
    "slugs": {
      "fr": "sos-frelon-asiatique",
      "en": "sos-asian-hornets"
    },
    "name": {
      "fr": "Frelon asiatique",
      "en": "Asian hornets"
    },
    "intro": {
      "fr": "Un nid en hauteur nécessite une évaluation des accès avant toute intervention. Ne vous approchez pas pour confirmer l’espèce ; transmettez les observations disponibles.",
      "en": "A high nest requires an access assessment before work. Do not approach it to confirm the species; share the observations already available."
    },
    "method": {
      "fr": "L’identification précède le choix du matériel et de la méthode. La faisabilité et les conditions d’intervention sont confirmées après examen de l’emplacement.",
      "en": "Identification comes before equipment and method selection. Feasibility and working conditions are confirmed after reviewing the location."
    }
  },
  {
    "pest_id": "puces",
    "slugs": {
      "fr": "sos-puce",
      "en": "sos-fleas"
    },
    "name": {
      "fr": "Puce",
      "en": "Fleas"
    },
    "intro": {
      "fr": "Indiquez les pièces touchées, les tapis et les couchages d’animaux présents. Ces informations aident à préparer le traitement de l’environnement.",
      "en": "List affected rooms, carpets and pet bedding. This information helps plan treatment of the indoor environment."
    },
    "method": {
      "fr": "La préparation des textiles et le traitement des zones de refuge sont coordonnés. La prise en charge des animaux doit être discutée avec votre vétérinaire.",
      "en": "Textile preparation and treatment of hiding places are coordinated. Pet treatment should be discussed with your veterinarian."
    }
  },
  {
    "pest_id": "mouches-moucherons",
    "slugs": {
      "fr": "sos-mouche",
      "en": "sos-flies"
    },
    "name": {
      "fr": "Mouche et moucheron",
      "en": "Flies and midges"
    },
    "intro": {
      "fr": "Décrivez les zones où les insectes se regroupent : évier, poubelles, réserves ou fenêtres. La recherche de la source est essentielle.",
      "en": "Describe where insects gather: sinks, bins, storage areas or windows. Finding the source is essential."
    },
    "method": {
      "fr": "L’intervention recherche les foyers de développement et les problèmes d’entretien associés. Le traitement est accompagné de mesures pour limiter les récidives.",
      "en": "The visit looks for breeding sources and related maintenance issues. Treatment is accompanied by measures to reduce recurrence."
    }
  },
  {
    "pest_id": "mites",
    "slugs": {
      "fr": "sos-mite",
      "en": "sos-moths"
    },
    "name": {
      "fr": "Mite",
      "en": "Moths"
    },
    "intro": {
      "fr": "Précisez si les dégâts concernent les aliments ou les textiles. Conservez les informations sur les placards touchés pour orienter l’inspection.",
      "en": "Specify whether damage affects food or textiles. Note affected cupboards to guide the inspection."
    },
    "method": {
      "fr": "Les mites alimentaires et vestimentaires demandent des approches différentes. Le tri des stocks, le nettoyage des refuges et le suivi sont adaptés au diagnostic.",
      "en": "Pantry and clothes moths need different approaches. Stock inspection, cleaning of hiding places and monitoring are tailored to the findings."
    }
  },
  {
    "pest_id": "araignees",
    "slugs": {
      "fr": "sos-araignee",
      "en": "sos-spiders"
    },
    "name": {
      "fr": "Araignée",
      "en": "Spiders"
    },
    "intro": {
      "fr": "Signalez les pièces où les toiles réapparaissent et les ouvertures proches. Une présence ponctuelle ne nécessite pas systématiquement un traitement.",
      "en": "Tell us where webs return and which openings are nearby. Occasional sightings do not always require treatment."
    },
    "method": {
      "fr": "L’évaluation examine les accès et les conditions favorisant leur présence. Le technicien propose des mesures d’entretien et de prévention adaptées aux lieux.",
      "en": "The assessment examines access points and conditions attracting spiders. The technician recommends maintenance and prevention measures suited to the property."
    }
  },
  {
    "pest_id": "moustiques",
    "slugs": {
      "fr": "sos-moustique",
      "en": "sos-mosquitoes"
    },
    "name": {
      "fr": "Moustique",
      "en": "Mosquitoes"
    },
    "intro": {
      "fr": "Décrivez les espaces extérieurs concernés et les points d’eau stagnante accessibles. L’inspection du jardin aide à cibler les sources locales.",
      "en": "Describe affected outdoor spaces and accessible standing water. A garden inspection helps identify local sources."
    },
    "method": {
      "fr": "La priorité est de repérer les gîtes larvaires et les possibilités de suppression de l’eau stagnante. Les options complémentaires sont évaluées selon le terrain.",
      "en": "The priority is identifying breeding sites and opportunities to remove standing water. Additional options are assessed for the specific site."
    }
  }
]
JSON, true, 512, JSON_THROW_ON_ERROR);
}
