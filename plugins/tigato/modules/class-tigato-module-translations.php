<?php

if (!defined('ABSPATH')) {
    exit;
}

class Tigato_Module_Translations extends Tigato_Module {

    public function get_name() {
        return 'Traductions Rapides (Forumax / bbPress)';
    }

    public function get_description() {
        return 'Force la traduction de certains termes récalcitrants en français (ex: les dates "5 years, 5 months ago" et les paginations).';
    }

    public function get_slug() {
        return 'tigato-translations';
    }

    public function has_admin_page() {
        return false;
    }

    public function init() {
        // bbPress time since specific filters
        add_filter('bbp_core_time_since_ago_text', [$this, 'translate_ago_text']);
        add_filter('bbp_core_time_since_right_now_text', [$this, 'translate_right_now']);
        
        // General text translation via gettext
        add_filter('gettext', [$this, 'translate_general_strings'], 20, 3);
        add_filter('gettext_with_context', [$this, 'translate_strings_with_context'], 20, 4);
        add_filter('ngettext', [$this, 'translate_plural_strings'], 20, 5);
        
        // Forumax specific options filters
        add_filter('forumax_get_opt', [$this, 'translate_forumax_options'], 10, 2);
    }

    public function translate_ago_text($text) {
        return 'Il y a %s';
    }

    public function translate_right_now($text) {
        return 'à l\'instant';
    }

    /**
     * Traduction pour les chaînes sans contexte (gettext classique)
     */
    public function translate_general_strings($translated_text, $text, $domain) {
        if (!in_array($domain, ['bbpress', 'forumax', 'default'])) {
            return $translated_text;
        }

        $translations = [
            'sometime' => 'parfois',
            'Author' => 'Auteur',
            'Label' => 'Étiquette',
            'Sort' => 'Trier',
            'Filter by author' => 'Filtrer par auteur',
            'Filter by label' => 'Filtrer par étiquette',
            'Sort by' => 'Trier par',
            'Newest' => 'Plus récents',
            'Oldest' => 'Plus anciens',
            'Most commented' => 'Plus commentés',
            'Least commented' => 'Moins commentés',
            'Recently updated' => 'Dernière mise à jour',
            'Least recently updated' => 'Mis à jour le moins récemment',
            'Search users' => 'Rechercher des utilisateurs',
            'Search label' => 'Rechercher une étiquette',
            
            // Statuts de sujets (Certains thèmes ou plugins les affichent sans contexte)
            'Open'    => 'Ouvert',
            'Closed'  => 'Fermé',
            'Spam'    => 'Indésirable',
            'Trash'   => 'Corbeille',
            'Pending' => 'En attente',

            'open'    => 'Ouvert',
            'closed'  => 'Fermé',
            'spam'    => 'Indésirable',
            'trash'   => 'Corbeille',
            'pending' => 'En attente',

            // Descriptions des forums
            'This forum has %1$s, %2$s, and was last updated %3$s by %4$s.' => 'Ce forum a %1$s, %2$s, et a été mis à jour %3$s par %4$s.',
            'This forum has %1$s, and was last updated %2$s by %3$s.' => 'Ce forum a %1$s, et a été mis à jour %2$s par %3$s.',
            'This forum has %1$s and %2$s.' => 'Ce forum a %1$s et %2$s.',
            'This forum has %1$s.' => 'Ce forum a %1$s.',
            'This topic has %1$s, %2$s, and was last updated %3$s by %4$s.' => 'Ce sujet a %1$s, %2$s, et a été mis à jour %3$s par %4$s.',
            'No Topics' => 'Aucun sujet',
            'No topics found.' => 'Aucun sujet trouvé.',
            
            // Actions de modération et d'utilisateur sur les sujets
            'Subscribe' => 'S\'abonner',
            'Unsubscribe' => 'Se désabonner',
            'Replies' => 'Réponses', // Attention ici, ça peut être "1 Replies" en dur selon comment le thème est codé
            'Edit' => 'Modifier',
            'Merge' => 'Fusionner',
            'Close' => 'Fermer',
            'Stick (to front)' => 'Épingler (en haut)',
            'Stick' => 'Épingler',
            'Unstick' => 'Désépingler',
            'Unapprove' => 'Désapprouver',
            'Approve' => 'Approuver',
            'Reply' => 'Répondre',
            'Reply To' => 'Répondre à',
            'Marquer comme résolu' => 'Marquer comme résolu', // Parfois l'original est en anglais "Mark as resolved"
            'Mark as resolved' => 'Marquer comme résolu',
            'Mark as unsolved' => 'Marquer comme non résolu',
            
            // Forumax actions supplémentaires
            'I have the same question' => 'J\'ai la même question',
            'have the same question' => 'j\'ai la même question',
            'Have the same question' => 'J\'ai la même question',
            'Share this Topic' => 'Partager ce sujet',
            'Share this topic' => 'Partager ce sujet',
            'Favorite' => 'Favori',
            'Favorited' => 'Dans les favoris',
            
            // Uploads de fichiers
            'File exceeds allowed file size.' => 'Le fichier dépasse la taille maximale autorisée.',
            'exceeds allowed file size.' => 'dépasse la taille maximale autorisée.',
            'exceeds allowed file size' => 'dépasse la taille maximale autorisée',
            
            // Modal de partage Forumax
            'Copied!' => 'Copié !',
            'Or copy link' => 'Ou copier le lien',
            'Copy Link' => 'Copier le lien',
            'Clipboard Icon' => 'Icône presse-papiers'
        ];

        if (array_key_exists($text, $translations)) {
            return $translations[$text];
        }

        return $translated_text;
    }

    /**
     * Traduction pour les chaînes AVEC contexte (_x ou gettext_with_context)
     * Très utilisé par WordPress/bbPress pour les statuts et taxonomies
     */
    public function translate_strings_with_context($translated_text, $text, $context, $domain) {
        if (!in_array($domain, ['bbpress', 'forumax', 'default'])) {
            return $translated_text;
        }

        if ($text === 'Open') return 'Ouvert';
        if ($text === 'Closed') return 'Fermé';
        if ($text === 'Spam') return 'Indésirable';
        if ($text === 'Trash') return 'Corbeille';
        if ($text === 'Pending') return 'En attente';
        
        // Actions de modération
        if ($text === 'Edit') return 'Modifier';
        if ($text === 'Merge') return 'Fusionner';
        if ($text === 'Close') return 'Fermer';
        if ($text === 'Stick (to front)') return 'Épingler (en haut)';
        if ($text === 'Stick' || $text === 'Super stick (to front)') return 'Épingler';
        if ($text === 'Unstick') return 'Désépingler';
        if ($text === 'Unapprove') return 'Désapprouver';
        if ($text === 'Approve') return 'Approuver';
        if ($text === 'Reply') return 'Répondre';
        
        return $translated_text;
    }

    public function translate_plural_strings($translation, $single, $plural, $number, $domain) {
        if (!in_array($domain, ['bbpress', 'forumax', 'default'])) {
            return $translation;
        }

        // Traductions pour les dates bbPress (time_since)
        if ($single === '%s year') {
            return $number === 1 ? '%s an' : '%s ans';
        }
        if ($single === '%s month') {
            return '%s mois'; 
        }
        if ($single === '%s week') {
            return $number === 1 ? '%s semaine' : '%s semaines';
        }
        if ($single === '%s day') {
            return $number === 1 ? '%s jour' : '%s jours';
        }
        if ($single === '%s hour') {
            return $number === 1 ? '%s heure' : '%s heures';
        }
        if ($single === '%s minute') {
            return $number === 1 ? '%s minute' : '%s minutes';
        }
        if ($single === '%s second') {
            return $number === 1 ? '%s seconde' : '%s secondes';
        }

        // Traductions pour la pagination "Viewing X topics - Y through Z"
        if ($single === 'Viewing topic %2$s (of %4$s total)') { // Plural: 'Viewing %1$s topics - %2$s through %3$s (of %4$s total)'
            return $number === 1 ? 'Affichage du sujet %2$s (sur %4$s total)' : 'Affichage de %1$s sujets - de %2$s à %3$s (sur %4$s total)';
        }
        
        // Pour la version simple (sans la partie "through")
        if ($single === 'Viewing %1$s topic') {
            return $number === 1 ? 'Affichage de %1$s sujet' : 'Affichage de %1$s sujets';
        }

        // Pour les réponses (replies)
        if ($single === 'Viewing %2$s replies (of %4$s total)') {
            return $number === 1 ? 'Affichage de la réponse %2$s (sur %4$s total)' : 'Affichage de %1$s réponses - de %2$s à %3$s (sur %4$s total)';
        }
        if ($single === 'Viewing %1$s reply') {
            return $number === 1 ? 'Affichage de %1$s réponse' : 'Affichage de %1$s réponses';
        }
        if ($single === 'Viewing %1$s reply thread') {
            return $number === 1 ? 'Affichage de %1$s fil de réponse' : 'Affichage de %1$s fils de réponse';
        }

        // Pour les résultats de recherche
        if ($single === 'Viewing %2$s results (of %4$s total)') {
            return $number === 1 ? 'Affichage du résultat %2$s (sur %4$s total)' : 'Affichage de %1$s résultats - de %2$s à %3$s (sur %4$s total)';
        }
        if ($single === 'Viewing %1$s result') {
            return $number === 1 ? 'Affichage de %1$s résultat' : 'Affichage de %1$s résultats';
        }

        // Traductions pour "%1$s topic" / "%1$s reply" dans "This forum has %1$s, %2$s, and was last updated..."
        if ($single === '%1$s topic') {
            return $number === 1 ? '%1$s sujet' : '%1$s sujets';
        }
        if ($single === '%1$s reply') {
            return $number === 1 ? '%1$s réponse' : '%1$s réponses';
        }
        if ($single === '%1$s voice') {
            return $number === 1 ? '%1$s personne' : '%1$s personnes';
        }

        return $translation;
    }

    /**
     * Intercepte et modifie les valeurs retournées par la fonction forumax_get_opt
     * Principalement utile pour les libellés de boutons qui sont définis dans les options du plugin
     */
    public function translate_forumax_options($value, $option_key) {
        if ($option_key === 'share_btn_label') {
            if (strtolower(trim($value)) === 'share this topic') return 'Partager ce sujet';
        }
        if ($option_key === 'copy_link_text_success') {
            if ($value === 'Copied!') return 'Copié !';
        }
        if ($option_key === 'copy_link_label') {
            if ($value === 'Or copy link') return 'Ou copier le lien';
        }

        return $value;
    }
}

// Enregistrement du module
add_action('tigato_init_modules', function($tigato) {
    if (class_exists('bbPress') || class_exists('Forumax')) {
        $tigato->register_module('Tigato_Module_Translations');
    }
});
